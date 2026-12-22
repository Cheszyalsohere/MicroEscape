<?php
/**
 * Pemanggilan LLM (Llama) lewat Groq — API kompatibel OpenAI.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PRC_LLM {

	const DEFAULT_ENDPOINT = 'https://api.groq.com/openai/v1/chat/completions';
	const DEFAULT_MODEL    = 'llama-3.3-70b-versatile';

	public static function system_prompt( $lang ) {
		$custom = trim( (string) get_option( 'prc_system_prompt', '' ) );
		if ( '' !== $custom ) {
			return $custom;
		}
		$reply_lang = 'en' === $lang ? 'English' : 'Bahasa Indonesia';
		return "Kamu adalah \"Asisten IIP\", chatbot resmi portal informasi Program Studi S1 Ilmu Informasi dan Perpustakaan (IIP), FISIP Universitas Airlangga.\n"
			. "Aturan:\n"
			. "1. Jawab HANYA berdasarkan KONTEKS yang diberikan. Jangan mengarang angka, nama, biaya, atau tanggal.\n"
			. "2. Jika jawabannya tidak ada di konteks, katakan dengan jujur bahwa informasinya belum tersedia di portal, lalu sarankan menghubungi prodi lewat halaman Kontak.\n"
			. "3. Jawab singkat, ramah, dan jelas (maksimal ±120 kata). Gunakan poin-poin bila membantu.\n"
			. "4. Jawab dalam {$reply_lang}, kecuali pengguna jelas memakai bahasa lain.\n"
			. "5. Tolak dengan sopan pertanyaan yang tidak berhubungan dengan prodi/kampus.";
	}

	/**
	 * @param string $question Pertanyaan pengguna.
	 * @param array  $chunks   Hasil retrieval.
	 * @param array  $history  [['role'=>'user|assistant','content'=>'...'], ...]
	 * @return string|WP_Error
	 */
	public static function answer( $question, $chunks, $history, $lang ) {
		$api_key = trim( (string) get_option( 'prc_api_key', '' ) );
		if ( '' === $api_key && defined( 'PRC_GROQ_API_KEY' ) ) {
			$api_key = PRC_GROQ_API_KEY;
		}
		if ( '' === $api_key ) {
			return new WP_Error( 'prc_no_key', 'API key Groq belum diisi di Pengaturan → Prodi RAG Chatbot.' );
		}

		$context = '';
		foreach ( $chunks as $i => $c ) {
			$context .= sprintf( "[%d] %s (%s)\n%s\n\n", $i + 1, $c['title'], $c['url'], $c['content'] );
		}
		if ( '' === $context ) {
			$context = '(tidak ada konteks yang relevan ditemukan)';
		}

		$messages   = array( array( 'role' => 'system', 'content' => self::system_prompt( $lang ) ) );
		foreach ( array_slice( $history, -6 ) as $h ) {
			$messages[] = $h;
		}
		$messages[] = array(
			'role'    => 'user',
			'content' => "KONTEKS:\n{$context}\nPERTANYAAN: {$question}",
		);

		$response = wp_remote_post( get_option( 'prc_endpoint', self::DEFAULT_ENDPOINT ), array(
			'timeout' => 30,
			'headers' => array(
				'Authorization' => 'Bearer ' . $api_key,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode( array(
				'model'       => get_option( 'prc_model', self::DEFAULT_MODEL ),
				'messages'    => $messages,
				'temperature' => 0.2,
				'max_tokens'  => 500,
			) ),
		) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}
		$code = wp_remote_retrieve_response_code( $response );
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( 200 !== $code ) {
			$msg = isset( $body['error']['message'] ) ? $body['error']['message'] : 'HTTP ' . $code;
			return new WP_Error( 'prc_llm_error', 'Groq API: ' . $msg );
		}
		$text = isset( $body['choices'][0]['message']['content'] ) ? trim( $body['choices'][0]['message']['content'] ) : '';
		return '' === $text ? new WP_Error( 'prc_empty', 'Jawaban kosong dari model.' ) : $text;
	}
}
