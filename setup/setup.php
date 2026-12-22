<?php
/**
 * Setup konten portal (jalankan sekali): wp eval-file /setup/setup.php
 * Membuat bahasa, halaman ID/EN, berita, form, menu, dan index chatbot.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require __DIR__ . '/blocks.php';
$content = require __DIR__ . '/content.php';

// ---------- Theme, plugin, permalink ----------
switch_theme( 'portal-prodi' );
activate_plugin( 'prodi-rag-chatbot/prodi-rag-chatbot.php' );
PRC_Index::install();
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'blogname', 'IIP UNAIR' );
update_option( 'blogdescription', 'Ilmu Informasi dan Perpustakaan · FISIP Universitas Airlangga' );
update_option( 'timezone_string', 'Asia/Jakarta' );
update_option( 'date_format', 'j F Y' );

// Astra: tanpa sidebar, konten penuh, footer sederhana.
$astra = (array) get_option( 'astra-settings', array() );
$astra['site-sidebar-layout']            = 'no-sidebar';
$astra['single-page-sidebar-layout']     = 'no-sidebar';
$astra['single-post-sidebar-layout']     = 'no-sidebar';
$astra['archive-post-sidebar-layout']    = 'no-sidebar';
$astra['site-content-layout']            = 'plain-container';
$astra['ast-site-content-layout']        = 'full-width-container';
$astra['site-content-style']             = 'unboxed';
$astra['display-site-tagline-responsive'] = array( 'desktop' => 1, 'tablet' => 1, 'mobile' => 0 );
$astra['theme-color']                    = '#0b2a5b';
$astra['link-color']                     = '#123b7a';
$astra['text-color']                     = '#14213d';
update_option( 'astra-settings', $astra );

// ---------- Bahasa (Polylang) ----------
$model = PLL()->model;
$langs = array(
	array( 'name' => 'Indonesia', 'slug' => 'id', 'locale' => 'id_ID', 'rtl' => false, 'term_group' => 0, 'flag' => 'id' ),
	array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => false, 'term_group' => 1, 'flag' => 'us' ),
);
foreach ( $langs as $l ) {
	if ( ! $model->get_language( $l['slug'] ) ) {
		$res = isset( $model->languages ) ? $model->languages->add( $l ) : $model->add_language( $l );
		if ( is_wp_error( $res ) ) {
			WP_CLI::error( 'Gagal menambah bahasa ' . $l['slug'] . ': ' . $res->get_error_message() );
		}
	}
}
$pll                 = get_option( 'polylang' );
$pll['default_lang'] = 'id';
$pll['force_lang']   = 1;  // bahasa dari direktori URL: /en/...
$pll['hide_default'] = 1;  // bahasa Indonesia tanpa prefix
$pll['rewrite']      = 1;
$pll['redirect_lang'] = 0;
$pll['browser']      = 0;  // jangan auto-redirect berdasar bahasa browser
update_option( 'polylang', $pll );
$model->clean_languages_cache();
// Pastikan konten lama (Hello World dsb) masuk bahasa default.
$model->set_language_in_mass();

// Hapus konten contoh bawaan.
foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'any', 'numberposts' => -1, 'lang' => '' ) ) as $p ) {
	wp_delete_post( $p->ID, true );
}

// ---------- Form kontak (Contact Form 7 + Flamingo) ----------
$forms = array();
foreach ( $content['forms'] as $lang => $f ) {
	$cf = WPCF7_ContactForm::get_template( array( 'title' => $f['title'] ) );
	$messages = $cf->prop( 'messages' );
	$messages = array_merge( $messages, $f['messages'] );
	$mail     = $cf->prop( 'mail' );
	$mail['subject'] = '[IIP UNAIR] [your-subject]';
	$mail['body']    = $f['mail_body'];
	$cf->set_properties( array(
		'form'                => $f['form'],
		'mail'                => $mail,
		'messages'            => $messages,
		// Pesan tersimpan di Flamingo (wp-admin → Flamingo → Inbound Messages).
		// Hapus baris ini setelah SMTP di hosting diatur supaya email juga terkirim.
		'additional_settings' => "skip_mail: on",
	) );
	$forms[ $lang ] = $cf->save();
}

// ---------- Halaman ----------
$ids = array(); // $ids[key][lang]
foreach ( $content['pages'] as $key => $by_lang ) {
	foreach ( $by_lang as $lang => $page ) {
		$body = str_replace( '{{FORM}}', '[contact-form-7 id="' . $forms[ $lang ] . '"]', $page['content'] );
		$id   = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $page['title'],
			'post_name'    => $page['slug'],
			'post_content' => $body,
			'menu_order'   => $page['order'],
		) );
		pll_set_post_language( $id, $lang );
		if ( ! empty( $page['landing'] ) ) {
			update_post_meta( $id, '_pp_landing', 1 );
		}
		$ids[ $key ][ $lang ] = $id;
	}
	pll_save_post_translations( $ids[ $key ] );
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home']['id'] );
update_option( 'page_for_posts', $ids['news']['id'] );

// ---------- Kategori & berita ----------
$cats = array();
foreach ( $content['categories'] as $lang => $name ) {
	$term = wp_insert_term( $name, 'category', array( 'slug' => sanitize_title( $name ) ) );
	$cats[ $lang ] = is_wp_error( $term ) ? (int) $term->get_error_data( 'term_exists' ) : $term['term_id'];
	pll_set_term_language( $cats[ $lang ], $lang );
}
pll_save_term_translations( $cats );

foreach ( $content['posts'] as $i => $by_lang ) {
	$pair = array();
	foreach ( $by_lang as $lang => $post ) {
		$pid = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $post['title'],
			'post_name'     => $post['slug'],
			'post_content'  => $post['content'],
			'post_excerpt'  => $post['excerpt'],
			'post_date'     => $post['date'],
			'post_category' => array( $cats[ $lang ] ),
		) );
		pll_set_post_language( $pid, $lang );
		$pair[ $lang ] = $pid;
	}
	pll_save_post_translations( $pair );
}

// ---------- Menu per bahasa + language switcher ----------
$menu_ids = array();
foreach ( $content['menu'] as $lang => $keys ) {
	$name = 'Menu Utama (' . strtoupper( $lang ) . ')';
	if ( $old = wp_get_nav_menu_object( $name ) ) {
		wp_delete_nav_menu( $old->term_id );
	}
	$menu_id = wp_create_nav_menu( $name );
	foreach ( $keys as $pos => $key ) {
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-object-id' => $ids[ $key ][ $lang ],
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => $pos + 1,
		) );
	}
	$switch = wp_update_nav_menu_item( $menu_id, 0, array(
		'menu-item-title'    => 'Languages',
		'menu-item-url'      => '#pll_switcher',
		'menu-item-type'     => 'custom',
		'menu-item-status'   => 'publish',
		'menu-item-position' => 99,
	) );
	update_post_meta( $switch, '_pll_menu_item', array(
		'hide_if_no_translation' => 0,
		'hide_current'           => 0,
		'force_home'             => 0,
		'show_flags'             => 0,
		'show_names'             => 1,
		'dropdown'               => 0,
	) );
	$menu_ids[ $lang ] = $menu_id;
}
$pll = get_option( 'polylang' );
$pll['nav_menus']['portal-prodi']['primary'] = $menu_ids;
update_option( 'polylang', $pll );
set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu_ids['id'] ) );

// ---------- Chatbot ----------
update_option( 'prc_bot_name', 'Asisten IIP' );
update_option( 'prc_extra_kb', $content['kb'] );
$n = PRC_Index::reindex_all();

flush_rewrite_rules();
WP_CLI::success( sprintf( 'Selesai. %d halaman, %d post, %d potongan knowledge base.', count( $ids ) * 2, count( $content['posts'] ) * 2, $n ) );
