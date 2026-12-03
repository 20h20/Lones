<?php
defined( 'ABSPATH' ) || exit;

function cbo_faq() {
	register_post_type( 'faq', array(
		'labels' => array(
			'name'               => 'FAQ',
			'singular_name'      => 'Question',
			'all_items'          => 'Toutes les questions',
			'add_new'            => 'Ajouter',
			'add_new_item'       => 'Ajouter une question',
			'edit_item'          => 'Modifier la question',
			'new_item'           => 'Nouvelle question',
			'search_items'       => 'Rechercher une question',
			'not_found'          => 'Aucune question trouvée.',
			'not_found_in_trash' => 'Aucune question dans la corbeille.',
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => true,
		'query_var'           => false,
		'rewrite'             => false,
		'has_archive'         => false,
		'hierarchical'        => false,
		'menu_position'       => 6,
		'menu_icon'           => 'dashicons-editor-help',
		'supports'            => array( 'title', 'editor', 'page-attributes' ),
	) );

	register_taxonomy( 'faq_category', array( 'faq' ), array(
		'labels' => array(
			'name'          => 'Catégories',
			'singular_name' => 'Catégorie',
			'search_items'  => 'Rechercher',
			'all_items'     => 'Toutes les catégories',
			'edit_item'     => 'Modifier la catégorie',
			'update_item'   => 'Mettre à jour',
			'add_new_item'  => 'Ajouter une catégorie',
			'new_item_name' => 'Nouveau nom',
		),
		'hierarchical'      => true,
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'query_var'         => false,
		'rewrite'           => false,
	) );
}
add_action( 'init', 'cbo_faq' );

add_filter( 'use_block_editor_for_post_type', function( $use, $post_type ) {
	return $post_type === 'faq' ? false : $use;
}, 10, 2 );

add_filter( 'enter_title_here', function( $text, $post ) {
	return $post->post_type === 'faq' ? 'Question' : $text;
}, 10, 2 );
