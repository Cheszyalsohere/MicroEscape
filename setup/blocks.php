<?php
/**
 * Helper kecil untuk menulis markup blok Gutenberg yang valid.
 */

function b_attrs( $attrs ) {
	return $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
}

function b_p( $html, $class = '' ) {
	$a = $class ? array( 'className' => $class ) : array();
	$c = $class ? ' class="' . $class . '"' : '';
	return "<!-- wp:paragraph" . b_attrs( $a ) . " -->\n<p{$c}>{$html}</p>\n<!-- /wp:paragraph -->\n";
}

function b_h( $text, $level = 2, $class = '' ) {
	$a = array();
	if ( 2 !== $level ) {
		$a['level'] = $level;
	}
	if ( $class ) {
		$a['className'] = $class;
	}
	$cls = trim( 'wp-block-heading ' . $class );
	return "<!-- wp:heading" . b_attrs( $a ) . " -->\n<h{$level} class=\"{$cls}\">{$text}</h{$level}>\n<!-- /wp:heading -->\n";
}

function b_group( $class, $inner ) {
	return "<!-- wp:group" . b_attrs( array( 'className' => $class ) ) . " -->\n<div class=\"wp-block-group {$class}\">\n{$inner}</div>\n<!-- /wp:group -->\n";
}

function b_columns( $class, $cols, $col_class = '' ) {
	$out = '';
	foreach ( $cols as $inner ) {
		$a    = $col_class ? array( 'className' => $col_class ) : array();
		$cls  = trim( 'wp-block-column ' . $col_class );
		$out .= "<!-- wp:column" . b_attrs( $a ) . " -->\n<div class=\"{$cls}\">\n{$inner}</div>\n<!-- /wp:column -->\n";
	}
	$a   = $class ? array( 'className' => $class ) : array();
	$cls = trim( 'wp-block-columns ' . $class );
	return "<!-- wp:columns" . b_attrs( $a ) . " -->\n<div class=\"{$cls}\">\n{$out}</div>\n<!-- /wp:columns -->\n";
}

function b_buttons( $buttons ) {
	$out = '';
	foreach ( $buttons as $btn ) {
		list( $text, $url, $outline ) = array_pad( $btn, 3, false );
		$a    = $outline ? array( 'className' => 'is-style-outline' ) : array();
		$cls  = $outline ? 'wp-block-button is-style-outline' : 'wp-block-button';
		$out .= "<!-- wp:button" . b_attrs( $a ) . " -->\n<div class=\"{$cls}\"><a class=\"wp-block-button__link wp-element-button\" href=\"{$url}\">{$text}</a></div>\n<!-- /wp:button -->\n";
	}
	return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">\n{$out}</div>\n<!-- /wp:buttons -->\n";
}

function b_list( $items, $class = '', $ordered = false ) {
	$li = '';
	foreach ( $items as $item ) {
		$li .= "<!-- wp:list-item -->\n<li>{$item}</li>\n<!-- /wp:list-item -->\n";
	}
	$a = array();
	if ( $ordered ) {
		$a['ordered'] = true;
	}
	if ( $class ) {
		$a['className'] = $class;
	}
	$tag = $ordered ? 'ol' : 'ul';
	$cls = trim( 'wp-block-list ' . $class );
	return "<!-- wp:list" . b_attrs( $a ) . " -->\n<{$tag} class=\"{$cls}\">{$li}</{$tag}>\n<!-- /wp:list -->\n";
}

function b_table( $head, $rows ) {
	$h = '<thead><tr><th>' . implode( '</th><th>', $head ) . '</th></tr></thead>';
	$b = '<tbody>';
	foreach ( $rows as $r ) {
		$b .= '<tr><td>' . implode( '</td><td>', $r ) . '</td></tr>';
	}
	$b .= '</tbody>';
	return "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table>{$h}{$b}</table></figure>\n<!-- /wp:table -->\n";
}

function b_html( $html ) {
	return "<!-- wp:html -->\n{$html}\n<!-- /wp:html -->\n";
}

function b_shortcode( $sc ) {
	return "<!-- wp:shortcode -->\n{$sc}\n<!-- /wp:shortcode -->\n";
}

function b_latest_posts() {
	return "<!-- wp:latest-posts {\"postsToShow\":3,\"displayPostContent\":true,\"excerptLength\":22,\"displayPostDate\":true} /-->\n";
}

function b_card( $icon, $title, $text ) {
	return b_p( $icon, 'pp-icon' ) . b_h( $title, 3 ) . b_p( $text );
}

/** Group full-width dengan anchor opsional (untuk link #mood dsb.). */
function b_section( $class, $inner, $anchor = '' ) {
	$a = array( 'className' => $class );
	if ( $anchor ) {
		$a['anchor'] = $anchor;
	}
	$id = $anchor ? ' id="' . $anchor . '"' : '';
	return "<!-- wp:group" . b_attrs( $a ) . " -->\n<div{$id} class=\"wp-block-group {$class}\">\n{$inner}</div>\n<!-- /wp:group -->\n";
}

/** Heading dengan anchor. */
function b_h_anchor( $text, $anchor, $level = 2 ) {
	$a = array( 'anchor' => $anchor );
	if ( 2 !== $level ) {
		$a['level'] = $level;
	}
	return "<!-- wp:heading" . b_attrs( $a ) . " -->\n<h{$level} class=\"wp-block-heading\" id=\"{$anchor}\">{$text}</h{$level}>\n<!-- /wp:heading -->\n";
}
