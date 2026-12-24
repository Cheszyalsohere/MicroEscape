<?php
/**
 * Micro Escape Surabaya — child theme Astra.
 * Gaya "sticker bomb": hijau tua, krem, kuning; judul Bagel Fat One, teks Bricolage Grotesque.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function me_lang() {
	return function_exists( 'pll_current_language' ) && 'en' === pll_current_language() ? 'en' : 'id';
}

/** Teks dua bahasa: me_t( 'Indonesia', 'English' ). */
function me_t( $id, $en ) {
	return 'en' === me_lang() ? $en : $id;
}

/** URL halaman berdasarkan kunci (home, spots, mood, ideas, about, submit) dalam bahasa aktif. */
function me_page_url( $key ) {
	$ids = (array) get_option( 'me_page_ids', array() );
	$id  = isset( $ids[ $key ][ me_lang() ] ) ? $ids[ $key ][ me_lang() ] : 0;
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/** Lima mood utama (dari rancangan fitur Mood Guide). */
function me_moods() {
	return array(
		'overwhelmed' => array(
			'label'   => 'Overwhelmed',
			'sticker' => 'phone',
			'color'   => '#c9b8ff',
			'desc'    => me_t( 'Butuh tenang. Ruang minim distraksi: kafe buku yang sepi, perpustakaan, sudut kota yang adem.', 'Need calm. Low-distraction spaces: quiet book cafés, the city library, peaceful corners.' ),
			'ask'     => me_t( 'Aku lagi overwhelmed, butuh tempat tenang', 'I feel overwhelmed and need a quiet place' ),
		),
		'bored'       => array(
			'label'   => 'Bored',
			'sticker' => 'vinyl',
			'color'   => '#ffd23f',
			'desc'    => me_t( 'Butuh yang seru. Toko buku, thrifting, toko vintage, atau window shopping.', 'Need something fun. Bookstores, thrift and vintage shops, or window shopping.' ),
			'ask'     => me_t( 'Aku lagi bosan, ada ide seru?', 'I\'m bored, any fun ideas?' ),
		),
		'lonely'      => array(
			'label'   => 'Lonely / Me Time',
			'sticker' => 'journal',
			'color'   => '#ff8fb3',
			'desc'    => me_t( 'Waktu buat diri sendiri. Reading date, journaling, solo café date, piknik kecil.', 'Time for yourself. Reading dates, journaling, solo café dates, small picnics.' ),
			'ask'     => me_t( 'Pengin me time sendirian, enaknya ke mana?', 'I want some me time alone, where should I go?' ),
		),
		'creative'    => array(
			'label'   => 'Creative',
			'sticker' => 'palette',
			'color'   => '#ff7a3d',
			'desc'    => me_t( 'Pengin berkarya. Sketchwalk, street photography, galeri seni, museum, workshop.', 'Feeling creative. Sketchwalks, street photography, art galleries, museums, workshops.' ),
			'ask'     => me_t( 'Lagi pengin kreatif, cocoknya ke mana?', 'I feel creative, where should I go?' ),
		),
		'fresh'       => array(
			'label'   => 'Need Fresh Air',
			'sticker' => 'leaf',
			'color'   => '#7be0a4',
			'desc'    => me_t( 'Butuh udara segar. Taman dan ruang terbuka untuk jalan pagi atau sore.', 'Need fresh air. Parks and open spaces for a morning or afternoon walk.' ),
			'ask'     => me_t( 'Butuh udara segar, ada taman yang enak?', 'I need fresh air, any nice parks?' ),
		),
	);
}

function me_areas() {
	return array(
		'barat'   => me_t( 'Barat', 'West' ),
		'timur'   => me_t( 'Timur', 'East' ),
		'pusat'   => me_t( 'Pusat', 'Central' ),
		'selatan' => me_t( 'Selatan', 'South' ),
		'utara'   => me_t( 'Utara', 'North' ),
	);
}

/** Semua spot (post dengan meta me_mood) dalam bahasa aktif. */
function me_spots() {
	return get_posts( array(
		'post_type'      => 'post',
		'posts_per_page' => -1,
		'meta_key'       => 'me_order',
		'orderby'        => 'meta_value_num',
		'order'          => 'ASC',
		'lang'           => me_lang(),
	) );
}

function me_spot_meta( $id ) {
	$moods = array_filter( explode( ',', (string) get_post_meta( $id, 'me_mood', true ) ) );
	$all   = me_moods();
	$first = $moods ? reset( $moods ) : 'fresh';
	return array(
		'moods'   => $moods,
		'color'   => isset( $all[ $first ] ) ? $all[ $first ]['color'] : '#ffd23f',
		'area'    => (string) get_post_meta( $id, 'me_area', true ),
		'cost'    => (int) get_post_meta( $id, 'me_cost', true ),
		'price'   => (string) get_post_meta( $id, 'me_price', true ),
		'type'    => (string) get_post_meta( $id, 'me_type', true ),
		'sticker' => (string) get_post_meta( $id, 'me_sticker', true ),
		'maps'    => (string) get_post_meta( $id, 'me_maps', true ),
		'gallery' => array_values( array_filter( array_map( 'intval', (array) get_post_meta( $id, 'me_gallery', true ) ) ) ),
	);
}

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'me-fonts', 'https://fonts.googleapis.com/css2?family=Bagel+Fat+One&family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap', array(), null );
	wp_enqueue_style( 'astra-parent', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'astra' )->get( 'Version' ) );
	wp_enqueue_style( 'micro-escape', get_stylesheet_uri(), array( 'astra-parent', 'me-fonts' ), (string) filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'me-stickers', $uri . '/assets/stickers.js', array(), (string) filemtime( $dir . '/assets/stickers.js' ), true );
	wp_enqueue_script( 'me-site', $uri . '/assets/site.js', array(), (string) filemtime( $dir . '/assets/site.js' ), true );
}, 20 );

// Beranda tiap bahasa memakai layout full-width tanpa judul.
add_filter( 'body_class', function ( $classes ) {
	if ( is_front_page() || ( is_page() && get_post_meta( get_the_ID(), '_me_landing', true ) ) ) {
		$classes[] = 'me-landing';
	}
	if ( is_single() && get_post_meta( get_the_ID(), 'me_mood', true ) ) {
		$classes[] = 'me-spot-single';
	}
	return $classes;
} );

/* ---------------------------------------------------------------
 * [me_moods] — kartu 5 mood: lihat spot yang cocok, atau tanya chatbot.
 * ------------------------------------------------------------- */
add_shortcode( 'me_moods', function () {
	$counts = array();
	foreach ( me_spots() as $p ) {
		foreach ( me_spot_meta( $p->ID )['moods'] as $m ) {
			$counts[ $m ] = isset( $counts[ $m ] ) ? $counts[ $m ] + 1 : 1;
		}
	}
	$spots = me_page_url( 'spots' );
	$out   = '<ul class="me-moods">';
	foreach ( me_moods() as $slug => $m ) {
		$n    = isset( $counts[ $slug ] ) ? $counts[ $slug ] : 0;
		$out .= sprintf(
			'<li class="me-mood" style="--me-c:%1$s"><span class="me-mood-sticker" data-sticker="%2$s"></span><h3>%3$s</h3><p>%4$s</p><div class="me-mood-actions"><a class="me-btn me-btn--small" href="%5$s">%6$s</a><button type="button" class="me-link-btn" data-open-chat="%7$s">%8$s</button></div></li>',
			esc_attr( $m['color'] ),
			esc_attr( $m['sticker'] ),
			esc_html( $m['label'] ),
			esc_html( $m['desc'] ),
			esc_url( add_query_arg( 'mood', $slug, $spots ) ),
			esc_html( sprintf( me_t( 'Lihat %d spot', 'See %d spots' ), $n ) ),
			esc_attr( $m['ask'] ),
			esc_html( me_t( 'Tanya Teman Kabur →', 'Ask Escape Buddy →' ) )
		);
	}
	return $out . '</ul>';
} );

/* ---------------------------------------------------------------
 * [me_spots] — grid semua spot dengan filter mood × budget × area.
 * ------------------------------------------------------------- */
add_shortcode( 'me_spots', function () {
	$chip = function ( $filter, $value, $label ) {
		return sprintf( '<button type="button" class="me-chip" data-filter="%s" data-value="%s" aria-pressed="false">%s</button>', esc_attr( $filter ), esc_attr( $value ), esc_html( $label ) );
	};
	$all = me_t( 'Semua', 'All' );

	$rows = array(
		array( 'mood', me_t( 'Mood', 'Mood' ), array( 'all' => $all ) + wp_list_pluck( me_moods(), 'label' ) ),
		array( 'cost', me_t( 'Budget', 'Budget' ), array(
			'all' => $all,
			'0'   => me_t( 'Gratis', 'Free' ),
			'50'  => '≤ Rp50rb',
			'100' => '≤ Rp100rb',
		) ),
		array( 'area', me_t( 'Area', 'Area' ), array( 'all' => $all ) + me_areas() ),
	);

	$out = '<div class="me-filter" data-me-filter>';
	foreach ( $rows as $row ) {
		list( $key, $label, $opts ) = $row;
		$out .= '<div class="me-filter-row" role="group" aria-label="' . esc_attr( $label ) . '"><span class="me-filter-label">' . esc_html( $label ) . '</span>';
		foreach ( $opts as $v => $l ) {
			$out .= $chip( $key, (string) $v, $l );
		}
		$out .= '</div>';
	}
	$out .= '<p class="me-filter-count" aria-live="polite" data-template="' . esc_attr( me_t( '%d spot cocok', '%d matching spots' ) ) . '"></p></div>';

	$areas = me_areas();
	$out  .= '<ul class="me-spot-grid">';
	foreach ( me_spots() as $p ) {
		$m    = me_spot_meta( $p->ID );
		$out .= sprintf(
			'<li class="me-spot-card" data-mood="%1$s" data-cost="%2$d" data-area="%3$s" style="--me-c:%4$s"><a href="%5$s"><span class="me-spot-art%12$s">%13$s<span data-sticker="%6$s"></span></span><span class="me-spot-body"><span class="me-spot-type">%7$s</span><strong>%8$s</strong><span class="me-spot-excerpt">%9$s</span><span class="me-spot-meta"><span class="me-spot-area">%10$s</span><span class="me-spot-price">%11$s</span></span></span></a></li>',
			esc_attr( implode( ' ', $m['moods'] ) ),
			$m['cost'],
			esc_attr( $m['area'] ),
			esc_attr( $m['color'] ),
			esc_url( get_permalink( $p ) ),
			esc_attr( $m['sticker'] ),
			esc_html( $m['type'] ),
			esc_html( get_the_title( $p ) ),
			esc_html( $p->post_excerpt ),
			esc_html( isset( $areas[ $m['area'] ] ) ? $areas[ $m['area'] ] : $m['area'] ),
			esc_html( $m['price'] ),
			has_post_thumbnail( $p ) ? ' has-photo' : '',
			get_the_post_thumbnail( $p, 'medium_large', array( 'class' => 'me-spot-photo', 'loading' => 'lazy', 'alt' => '' ) )
		);
	}
	$out .= '</ul><p class="me-empty" hidden>' . esc_html( me_t( 'Belum ada spot yang cocok dengan kombinasi ini. Coba longgarkan filternya, atau tanya Teman Kabur.', 'No spot matches this combination yet. Try loosening the filters, or ask Escape Buddy.' ) ) . '</p>';
	return $out;
} );

/* ---------------------------------------------------------------
 * [me_map] — daftar spot + embed Google Maps yang berpindah saat diklik.
 * ------------------------------------------------------------- */
add_shortcode( 'me_map', function () {
	$spots = me_spots();
	if ( ! $spots ) {
		return '';
	}
	$areas = me_areas();
	$first = me_spot_meta( $spots[0]->ID );
	$list  = '';
	foreach ( $spots as $i => $p ) {
		$m     = me_spot_meta( $p->ID );
		$title = sprintf( me_t( 'Peta lokasi %s', 'Map of %s' ), get_the_title( $p ) );
		$list .= sprintf(
			'<li><button type="button" data-q="%1$s" data-name="%2$s" data-title="%3$s" aria-pressed="%4$s" style="--me-c:%5$s"><span class="me-map-num">%6$02d</span><span><strong>%2$s</strong><small>%7$s · %8$s</small></span></button></li>',
			esc_attr( $m['maps'] ),
			esc_attr( get_the_title( $p ) ),
			esc_attr( $title ),
			0 === $i ? 'true' : 'false',
			esc_attr( $m['color'] ),
			$i + 1,
			esc_html( $m['type'] ),
			esc_html( isset( $areas[ $m['area'] ] ) ? $areas[ $m['area'] ] : $m['area'] )
		);
	}
	$q = rawurlencode( $first['maps'] );
	return sprintf(
		'<div class="me-map" data-me-map><ol class="me-map-list">%1$s</ol><figure class="me-map-frame"><iframe src="https://maps.google.com/maps?q=%2$s&amp;z=16&amp;output=embed" title="%3$s" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe><figcaption><span class="me-map-label">%4$s</span><a class="me-map-open" href="https://www.google.com/maps/search/?api=1&amp;query=%2$s" target="_blank" rel="noopener">%5$s ↗</a></figcaption></figure></div>',
		$list,
		esc_attr( $q ),
		esc_attr( sprintf( me_t( 'Peta lokasi %s', 'Map of %s' ), get_the_title( $spots[0] ) ) ),
		esc_html( get_the_title( $spots[0] ) ),
		esc_html( me_t( 'Buka di Google Maps', 'Open in Google Maps' ) )
	);
} );

/* ---------------------------------------------------------------
 * [me_video] — embed YouTube. URL: Pengaturan → Umum → "URL Video YouTube".
 * ------------------------------------------------------------- */
add_shortcode( 'me_video', function () {
	$url = get_option( 'me_youtube_url', '' );
	if ( ! preg_match( '~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return current_user_can( 'manage_options' )
			? '<p class="me-note">Admin: isi "URL Video YouTube" di Pengaturan → Umum agar video tampil di sini.</p>'
			: '';
	}
	return sprintf(
		'<h2>%s</h2><figure class="me-video"><iframe src="https://www.youtube-nocookie.com/embed/%s" title="%s" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe></figure>',
		esc_html( me_t( 'Video', 'Video' ) ),
		esc_attr( $m[1] ),
		esc_attr( me_t( 'Video Micro Escape Surabaya', 'Micro Escape Surabaya video' ) )
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'general', 'me_youtube_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
	add_settings_field( 'me_youtube_url', 'URL Video YouTube', function () {
		printf( '<input type="url" name="me_youtube_url" class="regular-text" value="%s" placeholder="https://www.youtube.com/watch?v=...">', esc_attr( get_option( 'me_youtube_url', '' ) ) );
	}, 'general' );
} );

/* ---------------------------------------------------------------
 * Halaman spot: kepala berwarna + stiker, dan tombol tanya chatbot.
 * ------------------------------------------------------------- */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$id = get_the_ID();
	if ( ! get_post_meta( $id, 'me_mood', true ) ) {
		return $content;
	}
	$m     = me_spot_meta( $id );
	$moods = me_moods();
	$areas = me_areas();
	$chips = '';
	foreach ( $m['moods'] as $slug ) {
		if ( isset( $moods[ $slug ] ) ) {
			$chips .= sprintf( '<a class="me-chip is-static" style="--me-c:%s" href="%s">%s</a>', esc_attr( $moods[ $slug ]['color'] ), esc_url( add_query_arg( 'mood', $slug, me_page_url( 'spots' ) ) ), esc_html( $moods[ $slug ]['label'] ) );
		}
	}
	$head = sprintf(
		'<div class="me-spot-head" style="--me-c:%1$s"><span class="me-spot-head-art" data-sticker="%2$s"></span><div><p class="me-spot-type">%3$s · %4$s · %5$s</p><div class="me-chip-row">%6$s</div></div></div>',
		esc_attr( $m['color'] ),
		esc_attr( $m['sticker'] ),
		esc_html( $m['type'] ),
		esc_html( isset( $areas[ $m['area'] ] ) ? $areas[ $m['area'] ] : $m['area'] ),
		esc_html( $m['price'] ),
		$chips
	);
	$ask  = sprintf( me_t( 'Ceritain lebih lanjut soal %s dong, cocok buat aku nggak?', 'Tell me more about %s, is it a good fit for me?' ), get_the_title() );
	$foot = sprintf(
		'<div class="me-spot-foot"><button type="button" class="me-btn me-btn--sun" data-open-chat="%1$s">%2$s</button><a class="me-btn" href="%3$s">%4$s</a></div>',
		esc_attr( $ask ),
		esc_html( me_t( 'Tanya Teman Kabur soal spot ini', 'Ask Escape Buddy about this spot' ) ),
		esc_url( me_page_url( 'spots' ) ),
		esc_html( me_t( '← Semua spot', '← All spots' ) )
	);
	$gallery = '';
	if ( $m['gallery'] ) {
		$items = '';
		foreach ( $m['gallery'] as $i => $att ) {
			$items .= sprintf(
				'<figure class="me-gallery-item"><a href="%1$s" target="_blank" rel="noopener">%2$s</a></figure>',
				esc_url( wp_get_attachment_image_url( $att, 'full' ) ),
				wp_get_attachment_image( $att, $i ? 'medium_large' : 'large', false, array(
					'loading' => $i ? 'lazy' : 'eager',
					'alt'     => sprintf( me_t( '%1$s, foto %2$d', '%1$s, photo %2$d' ), get_the_title( $id ), $i + 1 ),
				) )
			);
		}
		$gallery = sprintf(
			'<div class="me-gallery me-gallery--%1$d">%2$s</div><p class="me-photo-credit">%3$s</p>',
			min( 3, count( $m['gallery'] ) ),
			$items,
			esc_html( me_t( 'Foto: dokumentasi tim Micro Escape. Klik foto untuk melihat ukuran penuh.', 'Photos: Micro Escape team documentation. Click a photo to view full size.' ) )
		);
	}
	return $head . $gallery . $content . $foot;
}, 20 );

// Footer dua bahasa.
add_filter( 'astra_get_option_footer-copyright-editor', function () {
	return me_t(
		'© ' . gmdate( 'Y' ) . ' Micro Escape Surabaya · Harga dan jam buka bersifat estimasi, mohon konfirmasi sebelum berkunjung.',
		'© ' . gmdate( 'Y' ) . ' Micro Escape Surabaya · Prices and opening hours are estimates, please confirm before visiting.'
	);
} );

// Astra menampilkan featured image sendiri di atas post; di halaman spot kita pakai galeri.
add_filter( 'astra_featured_image_enabled', function ( $enabled ) {
	return is_singular( 'post' ) ? false : $enabled;
} );
