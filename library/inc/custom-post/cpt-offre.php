<?php
defined( 'ABSPATH' ) || exit;
	function cbo_offre() {
		register_post_type( 'offre',
		array( 'labels' => array(
			'name' => __( 'Offres d\'emploi', 'bonestheme' ),
			'singular_name' => __( 'Offre d\'emploi', 'bonestheme' ),
			'all_items' => __( 'Toutes les offres', 'bonestheme' ),
			'add_new' => __( 'Ajouter', 'bonestheme' ),
			'add_new_item' => __( 'Ajouter une offre', 'bonestheme' ),
			'edit' => __( 'Modifier', 'bonestheme' ),
			'edit_item' => __( 'Modifier l\'offre', 'bonestheme' ),
			'new_item' => __( 'Nouvelle offre', 'bonestheme' ),
			'view_item' => __( 'Voir l\'offre', 'bonestheme' ),
			'search_items' => __( 'Rechercher', 'bonestheme' ),
			'not_found' =>  __( 'Aucune offre trouvée.', 'bonestheme' ),
			'not_found_in_trash' => __( 'Aucune offre dans la corbeille', 'bonestheme' ),
			'parent_item_colon' => ''
		),
		'public' => true,
		'publicly_queryable' => true,
		'exclude_from_search' => false,
		'show_ui' => true,
		'show_in_nav_menus' => false,
		'query_var' => true,
		'rewrite' => array( 'slug' => 'offres-emploi', 'with_front' => false ),
		'menu_position' => 5,
		'menu_icon' => 'dashicons-businessperson',
		'has_archive' => false,
		'capability_type' => 'post',
		'hierarchical' => false,
		'show_in_rest' => true,
		'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
	)); }
	add_action( 'init', 'cbo_offre' );

	add_filter( 'use_block_editor_for_post_type', function( $use, $post_type ) {
		return $post_type === 'offre' ? false : $use;
	}, 10, 2 );

	register_taxonomy( 'offre_category',
		array( 'offre' ),
		array( 'hierarchical' => true,
			'labels' => array(
				'name' => __( 'Catégorie', 'bonestheme' ),
				'singular_name' => __( 'Catégorie', 'bonestheme' ),
				'search_items' =>  __( 'Rechercher', 'bonestheme' ),
				'all_items' => __( 'Toutes les catégorie', 'bonestheme' ),
				'edit_item' => __( 'Modifier la catégorie', 'bonestheme' ),
				'update_item' => __( 'Mettre à jour', 'bonestheme' ),
				'add_new_item' => __( 'Ajouter une catégorie', 'bonestheme' ),
				'new_item_name' => __( 'Nouveau nom', 'bonestheme' )
			),
			'public' => false,
			'show_ui' => true,
			'show_admin_column' => true,
			'show_in_rest' => true,
			'query_var' => false,
			'rewrite' => false,
		)
	);

	/* ****************** */
	/* Fil d'Ariane Yoast des offres : Accueil › Recrutement › Offre
	   Les offres n'ont pas d'archive : on insère la page Recrutement (slug « recrutement ») avant l'offre.
	   Le changement vaut pour le fil affiché et pour le BreadcrumbList du JSON-LD. */
	add_filter( 'wpseo_breadcrumb_links', function( $links ) {
		if ( ! is_singular( 'offre' ) ) return $links;

		$page = get_page_by_path( 'recrutement' );
		if ( ! $page || $page->post_status !== 'publish' ) return $links;

		array_splice( $links, count( $links ) - 1, 0, array( array(
			'url'  => get_permalink( $page ),
			'text' => get_the_title( $page ),
			'id'   => $page->ID,
		) ) );

		return $links;
	} );
?>
