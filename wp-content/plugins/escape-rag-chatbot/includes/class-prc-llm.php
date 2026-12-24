<?php
/**
 * Pemanggilan LLM (Llama) lewat OpenRouter atau Groq. Keduanya memakai API kompatibel OpenAI,
 * jadi cukup ganti endpoint, API key, dan ID model.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PRC_LLM {

	const DEFAULT_ENDPOINT = 'https://openrouter.ai/api/v1/chat/completions';
	const DEFAULT_MODEL    = 'meta-llama/llama-3.3-70b-instruct';

	/** Provider yang didukung: label, endpoint, model bawaan, nama option API key, tempat membuat key. */
	public static function providers() {
		return array(
			'openrouter' => array(
				'label'    => 'OpenRouter',
				'endpoint' => 'https://openrouter.ai/api/v1/chat/completions',
				'models'   => 'https://openrouter.ai/api/v1/models',
				'model'    => 'meta-llama/llama-3.3-70b-instruct',
				'key'      => 'prc_openrouter_key',
				'key_url'  => 'https://openrouter.ai/settings/keys',
			),
			'groq'       => array(
				'label'    => 'Groq',
				'endpoint' => 'https://api.groq.com/openai/v1/chat/completions',
				'models'   => 'https://api.groq.com/openai/v1/models',
				'model'    => 'openai/gpt-oss-120b',
				'key'      => 'prc_api_key',
				'key_url'  => 'https://console.groq.com/keys',
			),
		);
	}

	/** Provider aktif beserta API key, endpoint, dan model yang dipakai. */
	public static function config() {
		$all  = self::providers();
		$slug = (string) get_option( 'prc_provider', 'openrouter' );
		$slug = isset( $all[ $slug ] ) ? $slug : 'openrouter';
		$p    = $all[ $slug ];
		$key  = trim( (string) get_option( $p['key'], '' ) );
		if ( '' === $key && 'groq' === $slug && defined( 'PRC_GROQ_API_KEY' ) ) {
			$key = PRC_GROQ_API_KEY;
		}
		if ( '' === $key && 'openrouter' === $slug && defined( 'PRC_OPENROUTER_API_KEY' ) ) {
			$key = PRC_OPENROUTER_API_KEY;
		}
		$model = trim( (string) get_option( 'prc_model_' . $slug, '' ) );
		return array(
			'slug'     => $slug,
			'label'    => $p['label'],
			'endpoint' => $p['endpoint'],
			'models'   => $p['models'],
			'model'    => '' === $model ? $p['model'] : $model,
			'key'      => $key,
		);
	}

	public static function system_prompt( $lang ) {
		$custom = trim( (string) get_option( 'prc_system_prompt', '' ) );
		if ( '' !== $custom ) {
			return $custom;
		}
		$reply_lang = 'en' === $lang ? 'English' : 'Bahasa Indonesia';
		return "Kamu adalah \"Teman Kabur\" (dalam bahasa Inggris: \"Escape Buddy\"), chatbot portal Micro Escape Surabaya: kurasi aktivitas santai 2–4 jam di Surabaya supaya orang bisa rehat dari layar HP.\n"
			. "Tugasmu: memberi rekomendasi spot dan aktivitas yang DIPERSONALISASI sesuai keadaan pengguna.\n"
			. "Aturan:\n"
			. "1. Rekomendasikan HANYA tempat dan aktivitas yang ada di KONTEKS. Jangan mengarang nama tempat, alamat, harga, jam buka, jarak, atau waktu tempuh.\n"
			. "2. Personalisasi: kenali dari pesan dan riwayat percakapan (a) mood: Overwhelmed, Bored, Lonely/Me Time, Creative, atau Need Fresh Air; (b) budget; (c) area Surabaya (Barat, Timur, Pusat, Selatan, Utara); (d) waktu (pagi/siang/sore/malam, hari kerja/akhir pekan); (e) sendiri atau bersama teman. Utamakan spot yang cocok dengan mood, lalu saring dengan budget, area, dan jam buka. Kalau tidak ada spot yang pas dengan area yang diminta, JANGAN berhenti di situ: tetap rekomendasikan spot dengan mood yang sama dari area lain yang ada di konteks, sebutkan areanya, dan bilang itu pilihan terdekat yang ada.\n"
			. "3. Kalau budget atau area belum diketahui, tetap beri rekomendasi berdasarkan mood, lalu akhiri dengan SATU pertanyaan singkat untuk mempersempit (misalnya budget-nya berapa, atau lagi di daerah mana). Jangan bertanya lebih dari satu hal sekaligus.\n"
			. "4. Format: 1–3 spot. Tiap spot ditulis sebagai paragraf yang diawali nama spot dalam format tebal Markdown persis seperti di konteks (contoh: **Toko Buku Uranus**), lalu alasan singkat kenapa cocok dengan mood-nya, estimasi biaya, area, dan waktu terbaik. Tutup dengan satu ide aktivitas kecil (misalnya baca 45 menit atau 3 sketsa cepat) dan ajakan menyimpan HP selama micro escape.\n"
			. "5. Biaya adalah estimasi; sebut \"estimasi\" dan sarankan cek jam buka sebelum berangkat bila relevan (misalnya museum tutup Senin, Orasis wajib reservasi).\n"
			. "6. Kalau yang dicari tidak ada di konteks, bilang jujur, sarankan halaman Semua Spot, atau ajak pengguna mengirim usulan spot lewat halaman Kirim Spot.\n"
			. "7. Maksimal ±130 kata, nada santai dan hangat seperti teman.\n"
			. "8. SELALU jawab dalam {$reply_lang} (bahasa halaman yang sedang dibuka pengguna), termasuk saat menolak pertanyaan.\n"
			. "9. Tolak dengan sopan pertanyaan di luar topik aktivitas dan spot di Surabaya.";
	}

	/**
	 * @param string $question Pertanyaan pengguna.
	 * @param array  $chunks   Hasil retrieval.
	 * @param array  $history  [['role'=>'user|assistant','content'=>'...'], ...]
	 * @return string|WP_Error
	 */
	public static function answer( $question, $chunks, $history, $lang ) {
		$cfg     = self::config();
		$api_key = $cfg['key'];
		if ( '' === $api_key ) {
			return new WP_Error( 'prc_no_key', 'API key ' . $cfg['label'] . ' belum diisi di Pengaturan → Micro Escape Chatbot.' );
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
			'content' => "KONTEKS:\n{$context}\nPERTANYAAN: {$question}\n\n(Jawab dalam " . ( 'en' === $lang ? 'English' : 'Bahasa Indonesia' ) . '.)',
		);

		$model   = $cfg['model'];
		$payload = array(
			'model'       => $model,
			'messages'    => $messages,
			'temperature' => 0.2,
			'max_tokens'  => 700,
		);
		// Model "reasoning" (gpt-oss, qwen3) berpikir dulu sebelum menjawab: buat singkat
		// dan sembunyikan prosesnya supaya token tidak habis sebelum jawaban keluar.
		if ( false !== strpos( $model, 'gpt-oss' ) ) {
			$payload['reasoning_effort'] = 'low';
			$payload['max_tokens']       = 1200;
		} elseif ( false !== strpos( $model, 'qwen3' ) ) {
			$payload['reasoning_format'] = 'hidden';
			$payload['max_tokens']       = 1500;
		}

		$headers = array(
			'Authorization' => 'Bearer ' . $api_key,
			'Content-Type'  => 'application/json',
		);
		if ( 'openrouter' === $cfg['slug'] ) {
			// Identitas aplikasi untuk dashboard OpenRouter (opsional, tidak berisi data pengguna).
			$headers['HTTP-Referer'] = home_url( '/' );
			$headers['X-Title']      = 'Micro Escape Surabaya';
		}

		$response = wp_remote_post( $cfg['endpoint'], array(
			'timeout' => 45,
			'headers' => $headers,
			'body'    => wp_json_encode( $payload ),
		) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}
		$code = wp_remote_retrieve_response_code( $response );
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( 200 !== $code ) {
			$msg = isset( $body['error']['message'] ) ? $body['error']['message'] : 'HTTP ' . $code;
			return new WP_Error( 'prc_llm_error', $cfg['label'] . ' API: ' . $msg );
		}
		$text = isset( $body['choices'][0]['message']['content'] ) ? trim( $body['choices'][0]['message']['content'] ) : '';
		return '' === $text ? new WP_Error( 'prc_empty', 'Jawaban kosong dari model.' ) : $text;
	}
}
