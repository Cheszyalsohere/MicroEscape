<?php
// Bersihkan cache bahasa Polylang & rewrite rules (jalankan setelah ganti permalink/URL).
PLL()->model->clean_languages_cache();
delete_transient( 'pll_languages_list' );
flush_rewrite_rules();
foreach ( PLL()->model->get_languages_list() as $l ) {
	WP_CLI::log( $l->slug . ' => ' . $l->get_home_url() );
}
