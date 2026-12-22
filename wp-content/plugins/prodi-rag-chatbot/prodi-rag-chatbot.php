<?php
/**
 * Plugin Name: Prodi RAG Chatbot
 * Description: Chatbot Retrieval-Augmented Generation (RAG). Konten halaman & post WordPress dipecah menjadi potongan (chunk), dicari dengan BM25, lalu dikirim sebagai konteks ke model Llama melalui Groq API.
 * Version:     1.0.0
 * Text Domain: prodi-rag-chatbot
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
		'endpoint' => esc_url_raw( rest_url( 'prodi-rag/v1/chat' ) ),
		'nonce'    => wp_create_nonce( 'wp_rest' ),
		'lang'     => $lang,
		'i18n'     => array(
			'title'       => get_option( 'prc_bot_name', 'Asisten IIP' ),
			'subtitle'    => $en ? 'Ask about the study program' : 'Tanya seputar prodi',
			'greeting'    => $en
				? 'Hi! I can answer questions about the Library and Information Science program at FISIP UNAIR — admissions, curriculum, careers, and more.'
				: 'Halo! Aku bisa menjawab pertanyaan seputar Prodi Ilmu Informasi dan Perpustakaan FISIP UNAIR — pendaftaran, kurikulum, prospek karier, dan lainnya.',
			'placeholder' => $en ? 'Type your question…' : 'Ketik pertanyaanmu…',
			'send'        => $en ? 'Send' : 'Kirim',
			'sources'     => $en ? 'Sources' : 'Sumber',
			'error'       => $en ? 'Sorry, something went wrong. Please try again.' : 'Maaf, terjadi kesalahan. Coba lagi ya.',
			'open'        => $en ? 'Open chat assistant' : 'Buka asisten chat',
			'close'       => $en ? 'Close' : 'Tutup',
			'suggestions' => $en
				? array( 'What is the accreditation?', 'How do I apply?', 'What careers can graduates pursue?' )
				: array( 'Akreditasi prodi apa?', 'Bagaimana cara daftar?', 'Lulusannya bisa kerja apa?' ),
		),
	) );
} );
