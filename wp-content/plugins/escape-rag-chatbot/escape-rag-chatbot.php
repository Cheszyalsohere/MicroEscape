<?php
/**
 * Plugin Name: Micro Escape Chatbot
 * Description: Chatbot RAG "Teman Kabur" untuk portal Micro Escape Surabaya. Konten spot, mood guide, dan ide aktivitas dipecah menjadi potongan (chunk), dicari dengan BM25, lalu dikirim sebagai konteks ke model bahasa melalui Groq (atau OpenRouter) untuk rekomendasi sesuai mood, budget, dan area pengguna.
 * Version:     1.0.0
 * Text Domain: escape-rag-chatbot
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PRC_VERSION', '1.0.0' );
define( 'PRC_DIR', plugin_dir_path( __FILE__ ) );
define( 'PRC_URL', plugin_dir_url( __FILE__ ) );

require_once PRC_DIR . 'includes/class-prc-index.php';
require_once PRC_DIR . 'includes/class-prc-llm.php';
require_once PRC_DIR . 'includes/class-prc-admin.php';
require_once PRC_DIR . 'includes/class-prc-rest.php';

register_activation_hook( __FILE__, array( 'PRC_Index', 'install' ) );

add_action( 'plugins_loaded', function () {
	PRC_Index::maybe_upgrade();
	PRC_Admin::init();
	PRC_Rest::init();
	PRC_Index::hooks();
} );

/**
 * Bahasa halaman yang sedang dibuka: 'id' atau 'en'.
 */
function prc_current_lang() {
	if ( function_exists( 'pll_current_language' ) && pll_current_language() ) {
		return pll_current_language();
	}
	return 0 === strpos( get_locale(), 'en' ) ? 'en' : 'id';
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! get_option( 'prc_enabled', 1 ) ) {
		return;
	}
	wp_enqueue_style( 'prc-widget', PRC_URL . 'assets/chatbot.css', array(), PRC_VERSION );
	wp_enqueue_script( 'prc-widget', PRC_URL . 'assets/chatbot.js', array(), PRC_VERSION, true );

	$lang = prc_current_lang();
	$en   = 'en' === $lang;
	wp_localize_script( 'prc-widget', 'PRC', array(
		'endpoint' => esc_url_raw( rest_url( 'escape-rag/v1/chat' ) ),
		'nonce'    => wp_create_nonce( 'wp_rest' ),
		'lang'     => $lang,
		'i18n'     => array(
			'title'       => $en ? get_option( 'prc_bot_name_en', 'Escape Buddy' ) : get_option( 'prc_bot_name', 'Teman Kabur' ),
			'subtitle'    => $en ? 'Tell me your mood, I\'ll find a spot' : 'Ceritain mood-mu, aku cariin spot',
			'greeting'    => $en
				? 'Hi! I\'m Escape Buddy. How are you feeling today? Pick a mood below or tell me your mood, budget, and which part of Surabaya you\'re in, and I\'ll suggest a 2–4 hour escape.'
				: 'Halo! Aku Teman Kabur. Lagi ngerasa gimana hari ini? Pilih mood di bawah, atau ceritain mood, budget, dan kamu lagi di daerah Surabaya mana. Nanti aku cariin pelarian 2–4 jam yang pas.',
			'placeholder' => $en ? 'e.g. bored, budget 50k, East Surabaya' : 'misal: lagi bosan, budget 50rb, Surabaya Timur',
			'send'        => $en ? 'Send' : 'Kirim',
			'sources'     => $en ? 'Spots' : 'Spot',
			'error'       => $en ? 'Sorry, something went wrong. Please try again.' : 'Maaf, terjadi kesalahan. Coba lagi ya.',
			'open'        => $en ? 'Open Escape Buddy chat' : 'Buka chat Teman Kabur',
			'close'       => $en ? 'Close' : 'Tutup',
			'suggestions' => $en
				? array( 'I feel overwhelmed', 'I\'m bored', 'I want some me time', 'I feel creative', 'I need fresh air' )
				: array( 'Aku lagi overwhelmed', 'Aku lagi bosan', 'Pengin me time sendirian', 'Lagi pengin kreatif', 'Butuh udara segar' ),
		),
	) );
} );
