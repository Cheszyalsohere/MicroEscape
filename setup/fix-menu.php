<?php
// Pasang menu utama per bahasa di Polylang (lokasi "primary" theme portal-prodi).
$menus = array();
foreach ( array( 'id' => 'Menu Utama (ID)', 'en' => 'Menu Utama (EN)' ) as $lang => $name ) {
	$menus[ $lang ] = (int) wp_get_nav_menu_object( $name )->term_id;
}
$nav = array( 'portal-prodi' => array( 'primary' => $menus ) );

$opts = PLL()->options;
if ( is_object( $opts ) && method_exists( $opts, 'set' ) ) {
	$opts->set( 'nav_menus', $nav );   // Polylang 3.7+ (options disimpan otomatis saat shutdown)
	if ( method_exists( $opts, 'save' ) ) {
		$opts->save();
	}
} else {
	$all              = get_option( 'polylang' );
	$all['nav_menus'] = $nav;
	update_option( 'polylang', $all );
}
WP_CLI::log( print_r( get_option( 'polylang' )['nav_menus'], true ) );
