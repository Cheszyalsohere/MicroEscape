<?php
/**
 * Indexing & retrieval: memecah konten menjadi chunk lalu mencari dengan BM25.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PRC_Index {

	const DB_VERSION = '1';
	const CHUNK_WORDS = 160;   // panjang tiap potongan (kata)
	const OVERLAP     = 40;    // tumpang-tindih antar potongan

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'prc_chunks';
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta( "CREATE TABLE {$table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			post_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			source VARCHAR(20) NOT NULL DEFAULT 'post',
			lang VARCHAR(10) NOT NULL DEFAULT '',
			title TEXT NOT NULL,
			url TEXT NOT NULL,
			content LONGTEXT NOT NULL,
			terms LONGTEXT NOT NULL,
			length INT UNSIGNED NOT NULL DEFAULT 0,
			PRIMARY KEY  (id),
			KEY post_id (post_id)
		) {$charset};" );
		update_option( 'prc_db_version', self::DB_VERSION );
	}

	public static function maybe_upgrade() {
		if ( get_option( 'prc_db_version' ) !== self::DB_VERSION ) {
			self::install();
		}
	}

	public static function hooks() {
		add_action( 'save_post', array( __CLASS__, 'on_save' ), 20, 2 );
		add_action( 'before_delete_post', array( __CLASS__, 'delete_post_chunks' ) );
		add_action( 'trashed_post', array( __CLASS__, 'delete_post_chunks' ) );
	}

	public static function on_save( $post_id, $post ) {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		if ( ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
			return;
		}
		self::delete_post_chunks( $post_id );
		if ( 'publish' === $post->post_status && empty( $post->post_password ) ) {
			self::index_post( $post );
		}
	}

	public static function delete_post_chunks( $post_id ) {
		global $wpdb;
		$wpdb->delete( self::table(), array( 'post_id' => (int) $post_id ), array( '%d' ) );
	}

	/** Index ulang semua halaman/post + knowledge base tambahan. Return jumlah chunk. */
	public static function reindex_all() {
		global $wpdb;
		$wpdb->query( 'TRUNCATE TABLE ' . self::table() ); // phpcs:ignore

		$posts = get_posts( array(
			'post_type'        => array( 'page', 'post' ),
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'has_password'     => false,
			'lang'             => '', // Polylang: semua bahasa
			'suppress_filters' => false,
		) );
		foreach ( $posts as $post ) {
			self::index_post( $post );
		}

		$extra = (string) get_option( 'prc_extra_kb', '' );
		if ( '' !== trim( $extra ) ) {
			self::store_chunks( 0, 'kb', '', __( 'Knowledge base tambahan', 'escape-rag-chatbot' ), home_url( '/' ), $extra );
		}

		return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . self::table() ); // phpcs:ignore
	}

	public static function index_post( $post ) {
		$lang = function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $post->ID ) : '';
		$text = self::clean_text( $post->post_content );
		if ( '' === $text ) {
			return;
		}
		self::store_chunks( $post->ID, $post->post_type, $lang, html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ), get_permalink( $post ), $text );
	}

	/** Ubah HTML/blok Gutenberg menjadi teks biasa. */
	public static function clean_text( $html ) {
		$html = strip_shortcodes( $html );
		$html = preg_replace( '/<!--.*?-->/s', ' ', $html );
		$html = preg_replace( '#<(script|style|iframe)[^>]*>.*?</\1>#si', ' ', $html );
		// Jaga batas baris pada elemen blok agar kalimat tidak menempel.
		$html = preg_replace( '#</(p|h[1-6]|li|tr|div|td|th)>#i', "$0\n", $html );
		$text = wp_strip_all_tags( $html );
		$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
		$text = preg_replace( "/[ \t]+/", ' ', $text );
		$text = preg_replace( "/\n\s*\n+/", "\n", $text );
		return trim( $text );
	}

	/** Pecah teks menjadi potongan ~CHUNK_WORDS kata dengan overlap, lalu simpan. */
	public static function store_chunks( $post_id, $source, $lang, $title, $url, $text ) {
		global $wpdb;
		$words = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
		$step  = self::CHUNK_WORDS - self::OVERLAP;
		$total = count( $words );

		for ( $start = 0; $start < $total; $start += $step ) {
			$slice   = array_slice( $words, $start, self::CHUNK_WORDS );
			$content = implode( ' ', $slice );
			// Judul ikut di-tokenisasi supaya pencarian per topik halaman lebih akurat.
			$tokens  = self::tokenize( $title . ' ' . $title . ' ' . $content );
			$wpdb->insert( self::table(), array(
				'post_id' => (int) $post_id,
				'source'  => $source,
				'lang'    => $lang,
				'title'   => $title,
				'url'     => $url,
				'content' => $content,
				'terms'   => wp_json_encode( array_count_values( $tokens ) ),
				'length'  => count( $tokens ),
			) );
			if ( $start + self::CHUNK_WORDS >= $total ) {
				break;
			}
		}
	}

	/** Tokenisasi sederhana: huruf kecil, buang tanda baca & stopword, stemming ringan. */
	public static function tokenize( $text ) {
		$text  = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
		$parts = preg_split( '/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
		$stop  = self::stopwords();
		$out   = array();
		foreach ( $parts as $p ) {
			if ( isset( $stop[ $p ] ) || ( mb_strlen( $p ) < 2 && ! ctype_digit( $p ) ) ) {
				continue;
			}
			$out[] = self::stem( $p );
		}
		return $out;
	}

	/** Stemming sangat ringan untuk ID & EN (cukup untuk pencarian kata kunci). */
	private static function stem( $w ) {
		if ( mb_strlen( $w ) <= 4 ) {
			return $w;
		}
		foreach ( array( 'nya', 'kan', 'lah', 'kah', 'an', 'ing', 'ies', 'es', 's' ) as $suf ) {
			$len = strlen( $suf );
			if ( mb_strlen( $w ) - $len >= 4 && substr( $w, -$len ) === $suf ) {
				$w = substr( $w, 0, -$len );
				break;
			}
		}
		// Awalan bahasa Indonesia: pendaftaran → daftar, berkarier → karier, terakreditasi → akreditasi.
		foreach ( array( 'peng', 'meng', 'pen', 'pem', 'per', 'ber', 'ter', 'mem', 'men' ) as $pre ) {
			$len = strlen( $pre );
			if ( mb_strlen( $w ) - $len >= 4 && 0 === strpos( $w, $pre ) ) {
				return substr( $w, $len );
			}
		}
		return $w;
	}

	private static function stopwords() {
		static $set = null;
		if ( null === $set ) {
			$list = 'yang dan di ke dari untuk dengan pada ini itu atau juga adalah akan ada dalam oleh sebagai bisa dapat tidak saya kamu aku kami kita mereka apa apakah bagaimana berapa kapan dimana mana siapa mengapa kenapa ya tolong mohon dong sih nya the a an and or of to in on for with is are was were be been by as at it this that what how which who when where why do does can could would should i you we they my your our me about from into';
			$set  = array_flip( explode( ' ', $list ) );
		}
		return $set;
	}

	/**
	 * Perluasan kueri (query expansion): kata mood/kebutuhan sehari-hari dipetakan ke kata yang
	 * dipakai di konten spot, misalnya "capek" → tenang/overwhelmed, "murah" → gratis/hemat.
	 */
	private static function synonyms( $term ) {
		static $map = null;
		if ( null === $map ) {
			$raw = array(
				'overwhelmed' => 'tenang sepi distraksi',
				'capek'       => 'tenang overwhelmed',
				'lelah'       => 'tenang overwhelmed',
				'stres'       => 'tenang overwhelmed',
				'stress'      => 'tenang overwhelmed quiet',
				'pusing'      => 'tenang overwhelmed',
				'tenang'      => 'overwhelmed sepi',
				'quiet'       => 'calm overwhelmed',
				'calm'        => 'quiet overwhelmed',
				'tired'       => 'quiet overwhelmed',
				'bosan'       => 'bored seru thrift buku',
				'bosen'       => 'bored seru thrift buku',
				'gabut'       => 'bored seru thrift',
				'bored'       => 'bosan fun thrift',
				'boring'      => 'bored fun',
				'sendiri'     => 'lonely solo time',
				'sendirian'   => 'lonely solo time',
				'kesepian'    => 'lonely solo sendiri',
				'lonely'      => 'solo time sendiri',
				'alone'       => 'solo lonely time',
				'solo'        => 'lonely time',
				'kreatif'     => 'creative seni sketsa museum',
				'creative'    => 'kreatif art sketch museum',
				'gambar'      => 'sketsa sketchwalk seni',
				'sketsa'      => 'sketchwalk creative',
				'alam'        => 'taman fresh mangrove',
				'segar'       => 'fresh taman alam',
				'fresh'       => 'taman park nature',
				'nature'      => 'park fresh mangrove',
				'outdoor'     => 'taman park fresh',
				'murah'       => 'gratis hemat',
				'hemat'       => 'gratis murah',
				'cheap'       => 'free budget',
				'free'        => 'gratis',
				'gratis'      => 'free hemat',
				'kopi'        => 'coffee kafe',
				'ngopi'       => 'coffee kopi kafe',
				'cafe'        => 'coffee kafe',
				'kafe'        => 'coffee cafe',
				'baca'        => 'buku reading perpustakaan',
				'read'        => 'book reading library',
				'buku'        => 'book reading',
				'foto'        => 'fotografi photography',
				'photo'       => 'photography',
				'belanja'     => 'thrift shopping',
				'baju'        => 'thrift vintage',
				'clothes'     => 'thrift vintage',
				'sejarah'     => 'museum history',
				'history'     => 'museum sejarah',
				'hujan'       => 'indoor',
				'rain'        => 'indoor',
				'jalan'       => 'walk jogging',
				'olahraga'    => 'jogging',
				'pacar'       => 'date',
				'teman'       => 'date',
			);
			$map = array();
			foreach ( $raw as $k => $v ) {
				$key = self::tokenize( $k );
				if ( $key ) {
					$map[ $key[0] ] = self::tokenize( $v );
				}
			}
		}
		return isset( $map[ $term ] ) ? $map[ $term ] : array();
	}

	/**
	 * Cari chunk paling relevan dengan BM25.
	 *
	 * @return array[] chunk + 'score', urut dari skor tertinggi.
	 */
	public static function search( $query, $lang = '', $k = 4 ) {
		global $wpdb;
		$q_terms = self::tokenize( $query );
		// Perluasan sinonim sederhana (query expansion) untuk kata yang sering ditanyakan.
		foreach ( $q_terms as $t ) {
			$q_terms = array_merge( $q_terms, self::synonyms( $t ) );
		}
		$q_terms = array_values( array_unique( $q_terms ) );
		if ( empty( $q_terms ) ) {
			return array();
		}

		$rows = $wpdb->get_results( 'SELECT id, post_id, source, lang, title, url, content, terms, length FROM ' . self::table(), ARRAY_A ); // phpcs:ignore
		$n    = count( $rows );
		if ( 0 === $n ) {
			return array();
		}

		$avgdl = 0;
		$df    = array_fill_keys( $q_terms, 0 );
		foreach ( $rows as &$row ) {
			$row['tf'] = json_decode( $row['terms'], true ) ?: array();
			$avgdl    += (int) $row['length'];
			foreach ( $q_terms as $t ) {
				if ( isset( $row['tf'][ $t ] ) ) {
					$df[ $t ]++;
				}
			}
		}
		unset( $row );
		$avgdl = max( 1, $avgdl / $n );

		$k1 = 1.5;
		$b  = 0.75;
		$scored = array();
		foreach ( $rows as $row ) {
			$score = 0.0;
			foreach ( $q_terms as $t ) {
				if ( empty( $row['tf'][ $t ] ) ) {
					continue;
				}
				$tf    = $row['tf'][ $t ];
				$idf   = log( 1 + ( $n - $df[ $t ] + 0.5 ) / ( $df[ $t ] + 0.5 ) );
				$score += $idf * ( $tf * ( $k1 + 1 ) ) / ( $tf + $k1 * ( 1 - $b + $b * $row['length'] / $avgdl ) );
			}
			if ( $score <= 0 ) {
				continue;
			}
			// Utamakan konten berbahasa sama dengan pengguna.
			if ( $lang && $row['lang'] === $lang ) {
				$score *= 1.25;
			}
			unset( $row['tf'], $row['terms'] );
			$row['score'] = round( $score, 4 );
			$scored[]     = $row;
		}

		usort( $scored, function ( $a, $b ) {
			return $b['score'] <=> $a['score'];
		} );
		return array_slice( $scored, 0, max( 1, (int) $k ) );
	}

	public static function count() {
		global $wpdb;
		return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . self::table() ); // phpcs:ignore
	}
}
