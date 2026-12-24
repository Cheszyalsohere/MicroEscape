<?php
// Uji retrieval BM25 chatbot: wp eval-file /setup/test-retrieval.php
$tests = array(
	array( 'Aku lagi overwhelmed, butuh tempat tenang', 'id' ),
	array( 'lagi bosen nih budget 50rb', 'id' ),
	array( 'pengin me time sendirian di surabaya timur', 'id' ),
	array( 'spot gratis buat sore hari', 'id' ),
	array( 'museum tutup hari apa', 'id' ),
	array( 'I need fresh air, any nice parks?', 'en' ),
	array( 'I feel creative, cheap places in central Surabaya', 'en' ),
);
foreach ( $tests as $t ) {
	WP_CLI::log( '> ' . $t[0] );
	foreach ( PRC_Index::search( $t[0], $t[1], 4 ) as $r ) {
		WP_CLI::log( sprintf( '   %.2f  [%s] %s', $r['score'], $r['lang'] ?: 'kb', $r['title'] ) );
	}
}
