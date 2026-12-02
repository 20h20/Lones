<?php
defined( 'ABSPATH' ) || exit;
	get_header();

	$contact = get_page_by_path( 'contact' );

	get_block( 'herorich', array(
		'title'   => "Cette page\nest introuvable.",
		'text'    => '<p>La page que vous recherchez n’existe pas ou a été déplacée. Revenez à l’accueil pour découvrir nos services, ou contactez-nous : nous vous répondrons rapidement.</p>',
		'button'  => array(
			'url'    => home_url( '/' ),
			'title'  => 'Revenir à l’accueil',
			'target' => '',
		),
		'button2' => $contact ? array(
			'url'    => get_permalink( $contact ),
			'title'  => 'Nous contacter',
			'target' => '',
		) : false,
		'picture' => false,
	) );

	get_footer();
?>
