<?php
// Uji retrieval BM25 tanpa memanggil LLM: wp eval-file /setup/test-retrieval.php
$queries = array(
	array( 'akreditasi prodi apa?', 'id' ),
	array( 'bagaimana cara daftar kuliah?', 'id' ),
	array( 'lulusannya bisa kerja apa?', 'id' ),
	array( 'where is the campus located?', 'en' ),
	array( 'how many credits do I need?', 'en' ),
);
foreach ( $queries as $q ) {
	WP_CLI::log( '> ' . $q[0] );
	foreach ( PRC_Index::search( $q[0], $q[1], 3 ) as $r ) {
		WP_CLI::log( sprintf( '   %.2f  [%s] %s', $r['score'], $r['lang'] ?: 'kb', $r['title'] ) );
	}
}
