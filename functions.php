<?php
defined( 'ABSPATH' ) || exit;
	function bones_ahoy() {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		require_once( 'library/inc/custom-cleanup.php' );
		require_once( 'library/inc/custom-admin.php' );
		require_once( 'library/inc/styles-import.php' );
		require_once( 'library/inc/custom-post/cpt-offre.php' );
		require_once( 'library/inc/custom-post/cpt-faq.php' );
		require_once( 'library/inc/faq.php' );
		require_once( 'library/inc/acf.php' );
		require_once( 'library/inc/cookies.php' );
		require_once( 'library/inc/schema.php' );
		require_once( 'library/inc/custom-nav.php' );
	}
	add_action( 'after_setup_theme', 'bones_ahoy' );


	/* ************************* */
	/* ACF - Custom toolbars */
	/* ************************* */
	function custom_acf_wysiwyg_toolbar($toolbars) {

		// Toolbar simple
		$toolbars['Custom'] = [];
		$toolbars['Custom'][1] = ['bold', 'formatselect', 'forecolor'];
		$toolbars['BoldOnly'] = [];
		$toolbars['BoldOnly'][1] = ['bold'];
		return $toolbars;
	}
	add_filter('acf/fields/wysiwyg/toolbars', 'custom_acf_wysiwyg_toolbar');


	/* ************************* */
	// Add Color choices
	/* ************************* */
	function my_mce4_options($init) {
		$custom_colours = '
			"C792C3", "Rose",
		';		
		$init['textcolor_map'] = '['.$custom_colours.']';
		$init['textcolor_rows'] = 1;
		return $init;
	}
	add_filter('tiny_mce_before_init', 'my_mce4_options');


	/* ************************* */
	// Pic size
	/* ************************* */
	add_action('after_setup_theme', function() {
		add_image_size('xsmall', 320, 320, false);
		add_image_size('small', 768, 768, false);
		add_image_size('medium', 1200, 1200, false);
		add_image_size('xlarge', 1920, 1920, false);
	});


	/* ************************* */
	/* AJOUT OPTIONS AU DASHBOARD */
	/* ************************* */
	if( function_exists('acf_add_options_page') ) {
		acf_add_options_page();
	}


	/* ************************* */
	/* Security headers HTTP */
	/* ************************* */
	add_action('send_headers', function() {
		if (is_admin()) return;
		header('X-Content-Type-Options: nosniff');
		header('X-Frame-Options: SAMEORIGIN');
		header('Referrer-Policy: strict-origin-when-cross-origin');
		header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
		if (is_ssl()) {
			header('Strict-Transport-Security: max-age=31536000');
		}
	});


	/* ************************* */
	/* Désactivation jQuery Migrate */
	/* ************************* */
	add_action('wp_default_scripts', function($scripts) {
		if (!is_admin() && isset($scripts->registered['jquery'])) {
			$scripts->registered['jquery']->deps = array_diff(
				$scripts->registered['jquery']->deps,
				['jquery-migrate']
			);
		}
	});

	/* ************************* */
	// Removing autoP from CF7
	/* ************************* */
	add_filter('wpcf7_autop_or_not', '__return_false');


	/* ************************* */
	/* CUSTOM LOGIN */
	/* ************************* */
	function childtheme_custom_login() {
		echo '<link rel="stylesheet" type="text/css" href="' . esc_url(get_bloginfo('stylesheet_directory') . '/library/css/style.min.css') . '" />';
	}
	add_action('login_head', 'childtheme_custom_login');


	/* ************************* */
	// Register menu
	/* ************************* */
	add_theme_support( 'menus' );
	register_nav_menus(
		array(
			'main-nav' => 'Menu principal',
			'footer-1' => 'Pied de page — colonne 1',
			'footer-2' => 'Pied de page — colonne 2',
			'footer-3' => 'Pied de page — colonne 3',
			'footer-annexe' => 'Menu annexe'
		)
	);


	/* ************************* */
	/* TinyMCE - Activer styleselect */
	/* ************************* */
	function my_mce_buttons($buttons) {
		array_unshift($buttons, 'styleselect');
		return $buttons;
	}
	add_filter('mce_buttons', 'my_mce_buttons');


	/* ************************* */
	/* TinyMCE - Ajout styles personnalisés */
	/* ************************* */
	function my_mce_before_init_insert_formats($init_array) {
		if (!empty($init_array['content_css'])) {
			$css_files = array_map('trim', explode(',', $init_array['content_css']));
			$css_files = array_filter($css_files, fn($f) => strpos($f, 'style.min.css') === false);
			$init_array['content_css'] = implode(',', $css_files);
		}
		$style_formats = [
			[
				'title'   => 'Bouton blanc',
				'classes' => 'cbo-button button--white',
				'block' => 'a',
				'wrapper' => true,
				'attributes' => array(
					'href' => '#'
				)
			],
			[
				'title'   => 'Bouton blanc avec contour',
				'classes' => 'cbo-button button--white button--outline',
				'block' => 'a',
				'wrapper' => true,
				'attributes' => array(
					'href' => '#'
				)
			],
			[
				'title'   => 'Bouton rose',
				'classes' => 'cbo-button button--pink',
				'block' => 'a',
				'wrapper' => true,
				'attributes' => array(
					'href' => '#'
				)
			],
			[
				'title'   => 'Bouton rose avec contour',
				'classes' => 'cbo-button button--pink button--outline',
				'block' => 'a',
				'wrapper' => true,
				'attributes' => array(
					'href' => '#'
				)
			],
			[
				'title'   => 'Bouton bleu',
				'classes' => 'cbo-button',
				'block' => 'a',
				'wrapper' => true,
				'attributes' => array(
					'href' => '#'
				)
			],
			[
				'title'   => 'Bouton bleu avec contour',
				'classes' => 'cbo-button button--outline',
				'block' => 'a',
				'wrapper' => true,
				'attributes' => array(
					'href' => '#'
				)
			],			
		];
		$init_array['style_formats'] = wp_json_encode($style_formats);
		$init_array['block_formats'] = 'Paragraphe=p;Titre 2=h2;Titre 3=h3;Titre 4=h4;Titre 5=h5;Titre 6=h6';
		return $init_array;
	}
	add_filter('tiny_mce_before_init', 'my_mce_before_init_insert_formats');

?>