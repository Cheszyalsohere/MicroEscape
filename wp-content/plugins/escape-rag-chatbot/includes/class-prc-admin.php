<?php
/**
 * Halaman pengaturan: Pengaturan → Micro Escape Chatbot.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PRC_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_post_prc_reindex', array( __CLASS__, 'handle_reindex' ) );
		add_action( 'admin_post_prc_test', array( __CLASS__, 'handle_test' ) );
	}

	public static function menu() {
		add_options_page( 'Micro Escape Chatbot', 'Micro Escape Chatbot', 'manage_options', 'escape-rag-chatbot', array( __CLASS__, 'page' ) );
	}

	public static function register() {
		$text = array( 'sanitize_callback' => 'sanitize_text_field' );
		register_setting( 'prc', 'prc_enabled', array( 'sanitize_callback' => 'absint', 'default' => 1 ) );
		register_setting( 'prc', 'prc_provider', $text );
		register_setting( 'prc', 'prc_api_key', $text );
		register_setting( 'prc', 'prc_openrouter_key', $text );
		register_setting( 'prc', 'prc_model_openrouter', $text );
		register_setting( 'prc', 'prc_model_groq', $text );
		register_setting( 'prc', 'prc_bot_name', $text );
		register_setting( 'prc', 'prc_top_k', array( 'sanitize_callback' => 'absint', 'default' => 4 ) );
		register_setting( 'prc', 'prc_rate_limit', array( 'sanitize_callback' => 'absint', 'default' => 20 ) );
		register_setting( 'prc', 'prc_system_prompt', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
		register_setting( 'prc', 'prc_extra_kb', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
	}

	public static function handle_reindex() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'prc_reindex' );
		$n = PRC_Index::reindex_all();
		wp_safe_redirect( add_query_arg( array( 'page' => 'escape-rag-chatbot', 'prc_indexed' => $n ), admin_url( 'options-general.php' ) ) );
		exit;
	}

	public static function handle_test() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'prc_test' );
		$q       = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';
		$results = PRC_Index::search( $q, '', (int) get_option( 'prc_top_k', 4 ) );
		set_transient( 'prc_test_' . get_current_user_id(), array( 'q' => $q, 'results' => $results ), 300 );
		wp_safe_redirect( add_query_arg( array( 'page' => 'escape-rag-chatbot', 'prc_tested' => 1 ), admin_url( 'options-general.php' ) ) );
		exit;
	}

	public static function page() {
		$cfg       = PRC_LLM::config();
		$providers = PRC_LLM::providers();
		?>
		<div class="wrap">
			<h1>Micro Escape Chatbot</h1>
			<p>Chatbot ini memakai teknik <strong>RAG (Retrieval-Augmented Generation)</strong>:
				(1) semua halaman &amp; post dipecah jadi potongan teks, (2) saat ada pertanyaan, potongan paling relevan dicari dengan algoritma <strong>BM25</strong>,
				(3) potongan itu dikirim sebagai konteks ke model <strong>Llama</strong> lewat <strong>OpenRouter</strong> (atau Groq), sehingga jawaban berdasar isi website.</p>
			<p>Sedang dipakai: <strong><?php echo esc_html( $cfg['label'] ); ?></strong> · model <code><?php echo esc_html( $cfg['model'] ); ?></code> · API key <?php echo '' !== $cfg['key'] ? '✅ sudah diisi' : '⚠️ belum diisi'; ?></p>

			<?php if ( isset( $_GET['prc_indexed'] ) ) : ?>
				<div class="notice notice-success"><p>Index selesai: <?php echo (int) $_GET['prc_indexed']; ?> potongan teks tersimpan.</p></div>
			<?php endif; ?>

			<h2>1. Knowledge base</h2>
			<p>Jumlah potongan di index: <strong><?php echo (int) PRC_Index::count(); ?></strong>. Halaman/post otomatis ter-index ulang saat disimpan.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="prc_reindex">
				<?php wp_nonce_field( 'prc_reindex' ); ?>
				<?php submit_button( 'Index ulang semua konten', 'secondary', 'submit', false ); ?>
			</form>

			<h2>2. Uji retrieval (tanpa LLM)</h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="prc_test">
				<?php wp_nonce_field( 'prc_test' ); ?>
				<input type="text" name="q" class="regular-text" placeholder="contoh: lagi overwhelmed budget 50 ribu">
				<?php submit_button( 'Cari', 'secondary', 'submit', false ); ?>
			</form>
			<?php
			$test = isset( $_GET['prc_tested'] ) ? get_transient( 'prc_test_' . get_current_user_id() ) : false;
			if ( $test ) :
				?>
				<table class="widefat striped" style="margin-top:10px;max-width:960px">
					<thead><tr><th>Skor BM25</th><th>Halaman</th><th>Bahasa</th><th>Cuplikan</th></tr></thead>
					<tbody>
					<?php if ( empty( $test['results'] ) ) : ?>
						<tr><td colspan="4">Tidak ada hasil untuk "<?php echo esc_html( $test['q'] ); ?>".</td></tr>
					<?php endif; ?>
					<?php foreach ( $test['results'] as $r ) : ?>
						<tr>
							<td><?php echo esc_html( $r['score'] ); ?></td>
							<td><a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank"><?php echo esc_html( $r['title'] ); ?></a></td>
							<td><?php echo esc_html( $r['lang'] ? $r['lang'] : '-' ); ?></td>
							<td><?php echo esc_html( wp_trim_words( $r['content'], 30 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>

			<h2>3. Pengaturan</h2>
			<form method="post" action="options.php">
				<?php settings_fields( 'prc' ); ?>
				<table class="form-table">
					<tr><th>Aktifkan widget</th><td><label><input type="checkbox" name="prc_enabled" value="1" <?php checked( get_option( 'prc_enabled', 1 ) ); ?>> Tampilkan chatbot di website</label></td></tr>
					<tr><th>Provider LLM</th><td>
						<select name="prc_provider">
							<?php foreach ( $providers as $slug => $p ) : ?>
								<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $cfg['slug'], $slug ); ?>><?php echo esc_html( $p['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description">OpenRouter menyediakan model Llama (berbayar per pemakaian, sangat murah). Groq gratis tapi sudah tidak punya model Llama untuk chat.</p>
					</td></tr>
					<?php foreach ( $providers as $slug => $p ) : ?>
						<tr><th><?php echo esc_html( $p['label'] ); ?> API key</th><td>
							<input type="password" name="<?php echo esc_attr( $p['key'] ); ?>" class="regular-text" value="<?php echo esc_attr( get_option( $p['key'], '' ) ); ?>" autocomplete="off">
							<p class="description"><?php echo '' !== get_option( $p['key'], '' ) ? '✅ Sudah diisi.' : '⚠️ Belum diisi.'; ?> Buat di <a href="<?php echo esc_url( $p['key_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( preg_replace( '#^https://#', '', $p['key_url'] ) ); ?></a>.</p>
						</td></tr>
						<tr><th>Model <?php echo esc_html( $p['label'] ); ?></th><td>
							<input type="text" name="prc_model_<?php echo esc_attr( $slug ); ?>" class="regular-text" value="<?php echo esc_attr( get_option( 'prc_model_' . $slug, '' ) ); ?>" placeholder="<?php echo esc_attr( $p['model'] ); ?>">
							<p class="description">Kosongkan untuk memakai <code><?php echo esc_html( $p['model'] ); ?></code>. Daftar model: <code>docker compose run --rm cli eval-file /setup/list-models.php</code>.</p>
						</td></tr>
					<?php endforeach; ?>
					<tr><th>Nama bot</th><td><input type="text" name="prc_bot_name" class="regular-text" value="<?php echo esc_attr( get_option( 'prc_bot_name', 'Teman Kabur' ) ); ?>"></td></tr>
					<tr><th>Jumlah potongan konteks (top-k)</th><td><input type="number" min="1" max="10" name="prc_top_k" value="<?php echo (int) get_option( 'prc_top_k', 4 ); ?>"></td></tr>
					<tr><th>Batas pertanyaan / IP / 10 menit</th><td><input type="number" min="1" name="prc_rate_limit" value="<?php echo (int) get_option( 'prc_rate_limit', 20 ); ?>"></td></tr>
					<tr><th>System prompt (opsional)</th><td><textarea name="prc_system_prompt" rows="6" class="large-text" placeholder="Kosongkan untuk memakai prompt bawaan."><?php echo esc_textarea( get_option( 'prc_system_prompt', '' ) ); ?></textarea></td></tr>
					<tr><th>Knowledge base tambahan</th><td><textarea name="prc_extra_kb" rows="10" class="large-text" placeholder="FAQ / info tambahan yang tidak ada di halaman website."><?php echo esc_textarea( get_option( 'prc_extra_kb', '' ) ); ?></textarea>
						<p class="description">Setelah mengubah ini, klik "Index ulang semua konten".</p></td></tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
