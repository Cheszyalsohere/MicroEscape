<?php
/**
 * Portal Prodi IIP — child theme Astra.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'portal-prodi-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'astra-parent', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'astra' )->get( 'Version' ) );
	wp_enqueue_style( 'portal-prodi', get_stylesheet_uri(), array( 'astra-parent', 'portal-prodi-fonts' ), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
}, 20 );

// Halaman landing (beranda tiap bahasa) memakai layout full-width tanpa judul.
add_filter( 'body_class', function ( $classes ) {
	if ( is_front_page() || ( is_page() && get_post_meta( get_the_ID(), '_pp_landing', true ) ) ) {
		$classes[] = 'pp-landing';
	}
	return $classes;
} );

/**
 * [pp_video] — embed video YouTube. URL diatur lewat Pengaturan → Umum → "URL Video Profil (YouTube)".
 */
add_shortcode( 'pp_video', function ( $atts ) {
	$atts = shortcode_atts( array( 'url' => get_option( 'pp_youtube_url', '' ) ), $atts );
	if ( ! preg_match( '~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $atts['url'], $m ) ) {
		return current_user_can( 'manage_options' )
			? '<p class="pp-note">Admin: isi "URL Video Profil (YouTube)" di Pengaturan → Umum.</p>'
			: '';
	}
	return sprintf(
		'<figure class="wp-block-embed is-type-video is-provider-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper"><iframe src="https://www.youtube-nocookie.com/embed/%s" title="%s" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy" style="width:100%%;aspect-ratio:16/9;border:0"></iframe></div></figure>',
		esc_attr( $m[1] ),
		esc_attr__( 'Video profil program studi', 'portal-prodi' )
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'general', 'pp_youtube_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
	add_settings_field( 'pp_youtube_url', 'URL Video Profil (YouTube)', function () {
		printf( '<input type="url" name="pp_youtube_url" class="regular-text" value="%s" placeholder="https://www.youtube.com/watch?v=...">', esc_attr( get_option( 'pp_youtube_url', '' ) ) );
	}, 'general' );
} );

// Copyright footer dua bahasa.
add_filter( 'astra_get_option_footer-copyright-editor', function () {
	$en = function_exists( 'pll_current_language' ) && 'en' === pll_current_language();
	return $en
		? '© ' . gmdate( 'Y' ) . ' Library and Information Science Study Program · FISIP Universitas Airlangga · Student project portal'
		: '© ' . gmdate( 'Y' ) . ' Program Studi Ilmu Informasi dan Perpustakaan · FISIP Universitas Airlangga · Portal proyek mahasiswa';
} );
