<?php
// Daftar model chat di provider yang sedang dipakai chatbot (OpenRouter: hanya model Llama).
// Jalankan: docker compose run --rm cli eval-file /setup/list-models.php
$cfg     = PRC_LLM::config();
$headers = '' !== $cfg['key'] ? array( 'Authorization' => 'Bearer ' . $cfg['key'] ) : array();
$r       = wp_remote_get( $cfg['models'], array( 'timeout' => 20, 'headers' => $headers ) );
$d       = json_decode( wp_remote_retrieve_body( $r ), true );
if ( empty( $d['data'] ) ) {
	echo wp_remote_retrieve_response_code( $r ), ' ', substr( wp_remote_retrieve_body( $r ), 0, 200 ), "\n";
	return;
}
echo 'Provider: ', $cfg['label'], ' (model aktif: ', $cfg['model'], ")\n";
foreach ( $d['data'] as $m ) {
	if ( 'openrouter' === $cfg['slug'] && false === stripos( $m['id'], 'llama' ) ) {
		continue;
	}
	$price = isset( $m['pricing']['prompt'] ) ? sprintf( '  $%.2f/$%.2f per 1M token', $m['pricing']['prompt'] * 1e6, $m['pricing']['completion'] * 1e6 ) : '';
	echo $m['id'], $price, "\n";
}
