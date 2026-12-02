<?php
defined( 'ABSPATH' ) || exit;

function cbo_nav_menu_item_title( $title, $item, $args, $depth ) {
	if ( empty( $args->theme_location ) || $args->theme_location !== 'main-nav' ) return $title;

	if ( $depth === 1 ) {
		$parent_classes = (array) get_post_meta( (int) $item->menu_item_parent, '_menu_item_classes', true );
		if ( in_array( 'megamenu', $parent_classes, true ) ) {
			return '<span class="menu-group">' . $title . '</span>';
		}
	}

	if ( ! empty( $item->description ) ) {
		return '<span class="menu-title">' . $title . '</span><span class="menu-desc">' . esc_html( $item->description ) . '</span>';
	}

	return $title;
}
add_filter( 'nav_menu_item_title', 'cbo_nav_menu_item_title', 10, 4 );