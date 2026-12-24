<?php
// Daftar model yang tersedia di akun Groq (key diambil dari pengaturan plugin, tidak ditampilkan).
$r = wp_remote_get( 'https://api.groq.com/openai/v1/models', array(
	'timeout' => 20,
	'headers' => array( 'Authorization' => 'Bearer ' . get_option( 'prc_api_key' ) ),
) );
$d = json_decode( wp_remote_retrieve_body( $r ), true );
if ( empty( $d['data'] ) ) {
	echo wp_remote_retrieve_response_code( $r ), ' ', substr( wp_remote_retrieve_body( $r ), 0, 200 ), "\n";
	return;
}
foreach ( $d['data'] as $m ) {
	echo $m['id'], '  ctx=', isset( $m['context_window'] ) ? $m['context_window'] : '?', "\n";
}
