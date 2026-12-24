<?php
/**
 * Setup Micro Escape Surabaya: wp eval-file /setup/setup.php
 * Menghapus konten lama, lalu membuat bahasa, 15 spot, halaman ID/EN, form, menu, dan index chatbot.
 * Aman dijalankan ulang.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// WP-CLI berjalan tanpa user login: matikan filter kses supaya iframe Maps dan tombol tidak dibuang.
kses_remove_filters();

require __DIR__ . '/blocks.php';
$content = require __DIR__ . '/content.php';

// ---------- Theme, plugin, opsi dasar ----------
switch_theme( 'micro-escape' );
activate_plugin( 'escape-rag-chatbot/escape-rag-chatbot.php' );
PRC_Index::install();
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'blogname', 'Micro Escape' );
update_option( 'blogdescription', 'Surabaya' );
update_option( 'timezone_string', 'Asia/Jakarta' );
update_option( 'date_format', 'j F Y' );
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );

$astra = (array) get_option( 'astra-settings', array() );
$astra['site-sidebar-layout']             = 'no-sidebar';
$astra['single-page-sidebar-layout']      = 'no-sidebar';
$astra['single-post-sidebar-layout']      = 'no-sidebar';
$astra['archive-post-sidebar-layout']     = 'no-sidebar';
$astra['site-content-layout']             = 'plain-container';
$astra['ast-site-content-layout']         = 'full-width-container';
$astra['site-content-style']              = 'unboxed';
$astra['display-site-tagline-responsive'] = array( 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 );
$astra['theme-color']                     = '#0b5d4b';
$astra['link-color']                      = '#0b5d4b';
$astra['text-color']                      = '#141414';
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
$pll                  = get_option( 'polylang' );
$pll['default_lang']  = 'id';
$pll['force_lang']    = 1;
$pll['hide_default']  = 1;
$pll['rewrite']       = 1;
$pll['redirect_lang'] = 0;
$pll['browser']       = 0;
$pll['media_support'] = 0; // foto spot dipakai bersama oleh versi ID & EN
update_option( 'polylang', $pll );
$model->clean_languages_cache();

// ---------- Bersihkan konten lama ----------
foreach ( get_posts( array( 'post_type' => array( 'post', 'page', 'wpcf7_contact_form', 'flamingo_inbound', 'flamingo_contact' ), 'post_status' => 'any', 'numberposts' => -1, 'lang' => '' ) ) as $p ) {
	wp_delete_post( $p->ID, true );
}
foreach ( get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'lang' => '' ) ) as $t ) {
	if ( (int) $t->term_id !== (int) get_option( 'default_category' ) ) {
		wp_delete_term( $t->term_id, 'category' );
	}
}
foreach ( wp_get_nav_menus() as $menu ) {
	wp_delete_nav_menu( $menu->term_id );
}

// ---------- Form Kirim Spot (Contact Form 7 + Flamingo) ----------
$forms = array();
foreach ( $content['forms'] as $lang => $f ) {
	$cf       = WPCF7_ContactForm::get_template( array( 'title' => $f['title'] ) );
	$mail     = $cf->prop( 'mail' );
	$mail['subject'] = $f['subject'];
	$mail['body']    = $f['mail_body'];
	$cf->set_properties( array(
		'form'                => $f['form'],
		'mail'                => $mail,
		'messages'            => array_merge( $cf->prop( 'messages' ), $f['messages'] ),
		// Usulan tersimpan di Flamingo (wp-admin → Flamingo → Inbound Messages).
		// Hapus baris ini setelah SMTP di hosting diatur supaya email juga terkirim.
		'additional_settings' => 'skip_mail: on',
	) );
	$forms[ $lang ] = $cf->save();
}

// ---------- Kategori ----------
$cats = array();
foreach ( $content['categories'] as $lang => $name ) {
	$term = wp_insert_term( $name, 'category', array( 'slug' => 'spot-' . $lang ) );
	$cats[ $lang ] = is_wp_error( $term ) ? (int) $term->get_error_data( 'term_exists' ) : $term['term_id'];
	pll_set_term_language( $cats[ $lang ], $lang );
}
pll_save_term_translations( $cats );

// ---------- 15 spot (post) ----------
$spot_ids = array(); // $spot_ids[key][lang]
foreach ( $content['spots'] as $key => $by_lang ) {
	foreach ( $by_lang as $lang => $s ) {
		$pid = wp_insert_post( array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_title'     => $s['title'],
			'post_name'      => $s['slug'],
			'post_content'   => $s['content'],
			'post_excerpt'   => $s['excerpt'],
			'post_category'  => array( $cats[ $lang ] ),
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'meta_input'     => $s['meta'],
		) );
		pll_set_post_language( $pid, $lang );
		$spot_ids[ $key ][ $lang ] = $pid;
	}
	pll_save_post_translations( $spot_ids[ $key ] );
}

// ---------- Foto spot (dari folder Drive kelompok, di-resize ke setup/photos) ----------
// Foto pertama di tiap daftar jadi foto utama (featured image) kartu & halaman spot.
// Attachment yang sudah pernah diimpor dipakai ulang supaya setup ulang tidak menggandakan media.
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$photo_order = array(
	'the-library'  => array( 1, 2, 3 ),
	'libreria'     => array( 1, 2 ),
	'calibre'      => array( 1, 2 ),
	'kawan-seduh'  => array( 1, 2 ),
	'blue-doors'   => array( 2, 1, 3 ),
	'bungkul'      => array( 2, 1, 3 ),
	'harmoni'      => array( 1, 2, 3 ),
	'mangrove'     => array( 2, 1, 3 ),
	'perpustakaan' => array( 3, 1, 2 ),
	'uranus'       => array( 1, 2 ),
	'cantolan'     => array( 1, 2, 3 ),
	'secondorder'  => array( 1, 2 ),
	'museum'       => array( 1, 3, 2 ),
	'orasis'       => array( 2, 3, 1 ),
	'uycc'         => array( 2, 1, 3 ),
);
$photo_count = 0;
foreach ( $photo_order as $key => $nums ) {
	if ( empty( $spot_ids[ $key ] ) ) {
		continue;
	}
	$title   = get_the_title( $spot_ids[ $key ]['id'] );
	$gallery = array();
	foreach ( $nums as $i => $n ) {
		$file = $key . '-' . $n . '.jpg';
		$src  = __DIR__ . '/photos/' . $file;
		if ( ! file_exists( $src ) ) {
			continue;
		}
		$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'lang' => '', 'meta_key' => '_me_photo', 'meta_value' => $file ) );
		if ( $found ) {
			$att = (int) $found[0];
		} else {
			$tmp = wp_tempnam( $file );
			copy( $src, $tmp );
			$att = media_handle_sideload( array( 'name' => 'micro-escape-' . $file, 'tmp_name' => $tmp ), 0, $title . ' – foto ' . ( $i + 1 ) );
			if ( is_wp_error( $att ) ) {
				WP_CLI::warning( $file . ': ' . $att->get_error_message() );
				continue;
			}
			update_post_meta( $att, '_me_photo', $file );
		}
		update_post_meta( $att, '_wp_attachment_image_alt', $title );
		$gallery[] = $att;
		$photo_count++;
	}
	if ( $gallery ) {
		foreach ( $spot_ids[ $key ] as $pid ) {
			set_post_thumbnail( $pid, $gallery[0] );
			update_post_meta( $pid, 'me_gallery', $gallery );
		}
	}
}

// ---------- Halaman ----------
$ids = array(); // $ids[key][lang]
foreach ( $content['pages'] as $key => $by_lang ) {
	foreach ( $by_lang as $lang => $page ) {
		$id = wp_insert_post( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $page['title'],
			'post_name'      => $page['slug'],
			'post_content'   => str_replace( '{{FORM}}', '[contact-form-7 id="' . $forms[ $lang ] . '"]', $page['content'] ),
			'menu_order'     => $page['order'],
			'comment_status' => 'closed',
		) );
		pll_set_post_language( $id, $lang );
		if ( ! empty( $page['landing'] ) ) {
			update_post_meta( $id, '_me_landing', 1 );
		}
		$ids[ $key ][ $lang ] = $id;
	}
	pll_save_post_translations( $ids[ $key ] );
}
update_option( 'me_page_ids', $ids );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home']['id'] );
update_option( 'page_for_posts', 0 );
flush_rewrite_rules();

// ---------- Ganti placeholder {{URL:..}}, {{SPOT:..}}, {{NAME:..}} dengan link sebenarnya ----------
$all = array();
foreach ( array( $ids, $spot_ids ) as $group ) {
	foreach ( $group as $by_lang ) {
		foreach ( $by_lang as $lang => $pid ) {
			$all[ $pid ] = $lang;
		}
	}
}
foreach ( $all as $pid => $lang ) {
	$post = get_post( $pid );
	$new  = preg_replace_callback( '/\{\{(URL|SPOT|NAME):([a-z0-9-]+)\}\}/', function ( $m ) use ( $lang, $ids, $spot_ids ) {
		if ( 'URL' === $m[1] && isset( $ids[ $m[2] ][ $lang ] ) ) {
			return get_permalink( $ids[ $m[2] ][ $lang ] );
		}
		if ( 'SPOT' === $m[1] && isset( $spot_ids[ $m[2] ][ $lang ] ) ) {
			return get_permalink( $spot_ids[ $m[2] ][ $lang ] );
		}
		if ( 'NAME' === $m[1] && isset( $spot_ids[ $m[2] ][ $lang ] ) ) {
			return get_the_title( $spot_ids[ $m[2] ][ $lang ] );
		}
		WP_CLI::warning( 'Placeholder tidak dikenal: ' . $m[0] );
		return '#';
	}, $post->post_content );
	if ( $new !== $post->post_content ) {
		wp_update_post( array( 'ID' => $pid, 'post_content' => $new ) );
	}
}

// ---------- Menu per bahasa + tombol bahasa ----------
$menu_ids = array();
foreach ( $content['menu'] as $lang => $keys ) {
	$menu_id = wp_create_nav_menu( 'Menu Utama (' . strtoupper( $lang ) . ')' );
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
set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu_ids['id'], 'mobile_menu' => $menu_ids['id'] ) );
$nav  = array( 'micro-escape' => array( 'primary' => $menu_ids, 'mobile_menu' => $menu_ids ) );
$opts = PLL()->options;
if ( is_object( $opts ) && method_exists( $opts, 'set' ) ) {
	$opts->set( 'nav_menus', $nav );
	if ( method_exists( $opts, 'save' ) ) {
		$opts->save();
	}
} else {
	$pll              = get_option( 'polylang' );
	$pll['nav_menus'] = $nav;
	update_option( 'polylang', $pll );
}

// ---------- Chatbot ----------
update_option( 'prc_bot_name', 'Teman Kabur' );
update_option( 'prc_bot_name_en', 'Escape Buddy' );
update_option( 'prc_system_prompt', '' );
update_option( 'prc_top_k', 5 );
update_option( 'prc_extra_kb', $content['kb'] );
$n = PRC_Index::reindex_all();

$model->clean_languages_cache();
flush_rewrite_rules();
WP_CLI::success( sprintf( 'Selesai. %d spot, %d halaman, %d foto spot, %d potongan knowledge base.', count( $spot_ids ) * 2, count( $ids ) * 2, $photo_count, $n ) );
