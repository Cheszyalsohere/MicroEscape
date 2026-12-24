<?php
/**
 * REST endpoint: POST /wp-json/escape-rag/v1/chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PRC_Rest {

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function routes() {
		register_rest_route( 'escape-rag/v1', '/chat', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'chat' ),
			'permission_callback' => '__return_true', // publik; dibatasi rate-limit di bawah
			'args'                => array(
				'message' => array( 'type' => 'string', 'required' => true ),
				'lang'    => array( 'type' => 'string', 'default' => 'id' ),
				'history' => array( 'type' => 'array', 'default' => array() ),
			),
		) );
	}

	private static function rate_limited() {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
		$key = 'prc_rl_' . md5( $ip );
		$hit = (int) get_transient( $key );
		if ( $hit >= (int) get_option( 'prc_rate_limit', 20 ) ) {
			return true;
		}
		set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );
		return false;
	}

	public static function chat( WP_REST_Request $req ) {
		$message = trim( sanitize_textarea_field( (string) $req['message'] ) );
		$lang    = 'en' === $req['lang'] ? 'en' : 'id';

		if ( '' === $message || mb_strlen( $message ) > 500 ) {
			return new WP_Error( 'prc_bad_input', 'Pesan kosong atau terlalu panjang (maks 500 karakter).', array( 'status' => 400 ) );
		}
		if ( self::rate_limited() ) {
			return new WP_Error( 'prc_rate', 'Terlalu banyak pertanyaan. Coba lagi beberapa menit lagi.', array( 'status' => 429 ) );
		}

		// Riwayat dari klien hanya dipakai sebagai konteks percakapan, dibersihkan & dibatasi.
		$history = array();
		foreach ( array_slice( (array) $req['history'], -6 ) as $h ) {
			if ( isset( $h['role'], $h['content'] ) && in_array( $h['role'], array( 'user', 'assistant' ), true ) ) {
				$history[] = array(
					'role'    => $h['role'],
					'content' => mb_substr( sanitize_textarea_field( (string) $h['content'] ), 0, 800 ),
				);
			}
		}

		// Retrieval: gabungkan pertanyaan terakhir sebelumnya agar pertanyaan lanjutan ("biayanya?") tetap nyambung.
		// Dua pesan pengguna sebelumnya ikut dipakai supaya preferensi yang sudah disebut
		// (mood, budget, area) tetap terbawa saat pengguna hanya menjawab "50 ribu" atau "Surabaya Timur".
		$query = $message;
		$found = 0;
		for ( $i = count( $history ) - 1; $i >= 0 && $found < 2; $i-- ) {
			if ( 'user' === $history[ $i ]['role'] ) {
				$query .= ' ' . $history[ $i ]['content'];
				$found++;
			}
		}
		$chunks = PRC_Index::search( $query, $lang, (int) get_option( 'prc_top_k', 4 ) );

		$answer = PRC_LLM::answer( $message, $chunks, $history, $lang );
		if ( is_wp_error( $answer ) ) {
			return new WP_Error( $answer->get_error_code(), $answer->get_error_message(), array( 'status' => 502 ) );
		}

		// Link sumber: hanya halaman yang benar-benar disebut di jawaban (spot yang direkomendasikan).
		$sources = array();
		foreach ( $chunks as $c ) {
			if ( 'kb' === $c['source'] ) {
				continue;
			}
			if ( false !== mb_stripos( $answer, $c['title'] ) ) {
				$sources[ $c['url'] ] = array( 'title' => $c['title'], 'url' => $c['url'] );
			}
		}

		return rest_ensure_response( array(
			'answer'  => $answer,
			'sources' => array_values( $sources ),
		) );
	}
}
