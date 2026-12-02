<?php
defined( 'ABSPATH' ) || exit;

	function cbo_menu_item_has_class( $item_id, $class ) {
		$classes = (array) get_post_meta( $item_id, '_menu_item_classes', true );
		return in_array( $class, $classes, true );
	}

	function cbo_nav_menu_item_title( $title, $item, $args, $depth ) {
		if ( empty( $args->theme_location ) || $args->theme_location !== 'main-nav' ) return $title;

		// Élément avec la classe CSS "menu-faq"
		if ( in_array( 'menu-faq', (array) $item->classes, true ) ) {
			return '<i class="icon icon--faq" aria-hidden="true"></i>' . $title;
		}

		// Méga menu : niveau 1 = libellé de groupe, niveau 2 = profil (titre + description du lien)
		$parent_id   = (int) $item->menu_item_parent;
		$grand_id    = $parent_id ? (int) get_post_meta( $parent_id, '_menu_item_menu_item_parent', true ) : 0;
		$in_megamenu = ( $depth === 1 && cbo_menu_item_has_class( $parent_id, 'megamenu' ) )
			|| ( $depth === 2 && $grand_id && cbo_menu_item_has_class( $grand_id, 'megamenu' ) );

		if ( $in_megamenu && $depth === 1 ) {
			return '<span class="menu-group">' . $title . '</span>';
		}

		if ( ! empty( $item->description ) ) {
			return '<span class="menu-title">' . $title . '</span><span class="menu-desc">' . esc_html( $item->description ) . '</span>';
		}

		return $title;
	}
	add_filter( 'nav_menu_item_title', 'cbo_nav_menu_item_title', 10, 4 );

	function cbo_walker_nav_menu_start_el( $output, $item, $depth, $args ) {
		if ( empty( $args->theme_location ) || $args->theme_location !== 'main-nav' ) return $output;

		// Carte de droite du méga menu
		if ( $depth === 0 && in_array( 'megamenu', (array) $item->classes, true ) ) {
			ob_start();
			get_template_part( 'templates/parts/megamenupush/template' );
			$output .= ob_get_clean();
		}

		return $output;
	}
	add_filter( 'walker_nav_menu_start_el', 'cbo_walker_nav_menu_start_el', 10, 4 );
?>