<?php
defined( 'ABSPATH' ) || exit;

/* FAQ : récupération des questions (type de contenu « faq », cf. custom-post/cpt-faq.php).
   Source commune de l'affichage (blocs faqlist et faqselection) et des microdonnées FAQPage (schema.php),
   pour que le JSON-LD déclare exactement les questions visibles sur la page. */

/* Questions prêtes à afficher : [ id, question, answer (HTML) ] ; $args complète la requête */
function cbo_faq_items( $args = array() ) {
	$query = wp_parse_args( $args, array(
		'post_type'      => 'faq',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'  => true,
	) );

	return array_map( function( $post ) {
		return array(
			'id'       => $post->ID,
			'question' => get_the_title( $post ),
			'answer'   => wpautop( do_shortcode( wp_kses_post( $post->post_content ) ) ),
		);
	}, get_posts( $query ) );
}

/* Questions choisies dans un bloc : sélection manuelle dans l'ordre choisi, sinon les $count dernières */
function cbo_faq_selection( $mode, $ids, $count = 5 ) {
	$ids = array_filter( array_map( 'intval', (array) $ids ) );

	if ( $mode === 'manual' && $ids ) {
		return cbo_faq_items( array( 'post__in' => $ids, 'orderby' => 'post__in' ) );
	}

	return cbo_faq_items( array( 'posts_per_page' => $count, 'orderby' => 'date', 'order' => 'DESC' ) );
}

/* Catégories et leurs questions, dans l'ordre des catégories ; les catégories vides sont ignorées */
function cbo_faq_by_category() {
	$terms = get_terms( array(
		'taxonomy'   => 'faq_category',
		'hide_empty' => true,
		'orderby'    => 'name',
	) );
	if ( is_wp_error( $terms ) ) return array();

	$groups = array();
	foreach ( $terms as $term ) {
		$items = cbo_faq_items( array( 'tax_query' => array( array(
			'taxonomy'         => 'faq_category',
			'terms'            => $term->term_id,
			'include_children' => false,
		) ) ) );
		if ( ! $items ) continue;

		$groups[] = array(
			'slug'  => $term->slug,
			'name'  => $term->name,
			'items' => $items,
		);
	}

	return $groups;
}
