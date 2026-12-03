<?php
defined( 'ABSPATH' ) || exit;

/* ****************** */
/* Blocs utilisés sur la page */
/* Noms des blocs ACF présents sur la page : seuls leurs CSS/JS sont chargés. */
$GLOBALS['cbo_used_blocks'] = $GLOBALS['cbo_used_blocks'] ?? array();

function cbo_register_block_usage( $block_name ) {
	if ( ! in_array( $block_name, $GLOBALS['cbo_used_blocks'], true ) ) {
		$GLOBALS['cbo_used_blocks'][] = $block_name;
	}
}

/* Enregistre tous les blocs ACF trouvés dans un contenu */
function cbo_register_blocks_from_content( $content ) {
	if ( empty( $content ) ) return;
	preg_match_all( '/wp:acf\/([a-z0-9-]+)/', $content, $matches );
	foreach ( $matches[1] as $block_name ) {
		cbo_register_block_usage( $block_name );
	}
}

/* ****************** */
/* Chargement du CSS/JS d'un bloc ou d'une part */
function cbo_enqueue_component( $type, $name ) {
	$handle = ( $type === 'blocks' ? 'block-' : 'part-' ) . $name;
	$dir    = get_stylesheet_directory();
	$uri    = get_stylesheet_directory_uri();

	$css = '/library/css/' . $type . '/' . $name . '.min.css';
	if ( file_exists( $dir . $css ) && ! wp_style_is( $handle, 'enqueued' ) ) {
		wp_enqueue_style( $handle, $uri . $css, array(), filemtime( $dir . $css ) );
	}

	$js = '/templates/' . $type . '/' . $name . '/script.js';
	if ( file_exists( $dir . $js ) && ! wp_script_is( $handle, 'enqueued' ) ) {
		wp_enqueue_script( $handle, $uri . $js, array( 'jquery' ), filemtime( $dir . $js ), true );
	}
}

/* ****************** */
/* Inclusion d'une part / d'un bloc depuis un template PHP, avec ses assets */
function get_part( $name, $args = array() ) {
	cbo_enqueue_component( 'parts', basename( dirname( $name ) ) );
	get_template_part( 'templates/parts/' . $name, null, $args );
}

function get_block( $name, $args = array() ) {
	cbo_enqueue_component( 'blocks', $name );
	get_template_part( 'templates/blocks/' . $name . '/template', null, $args );
}

/* Styles mis en file après wp_head() : imprimés juste avant </body> */
add_action( 'wp_footer', 'wp_print_styles', 5 );


/* ****************** */
/* Chargement des styles et scripts Frontend */
function cbo_scripts_and_styles() {
	if ( is_admin() ) return;

	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	/* Style global */
	$global_css = $dir . '/library/css/style.min.css';
	wp_enqueue_style( 'global-styles', $uri . '/library/css/style.min.css', array(), file_exists( $global_css ) ? filemtime( $global_css ) : wp_get_theme()->get( 'Version' ) );

	/* Libs JS, dans cet ordre (séparées — concaténées par Autoptimize en prod).
	   cookies.js est chargé à part par cookies.php. */
	foreach ( array( 'forms', 'nav', 'parallaxe', 'scrollanim', 'wavy', 'lenis', 'smoothscroll' ) as $lib ) {
		$lib_file = $dir . '/src/js/libs/' . $lib . '.js';
		if ( file_exists( $lib_file ) ) {
			wp_enqueue_script( 'cbo-' . $lib, $uri . '/src/js/libs/' . $lib . '.js', array( 'jquery' ), filemtime( $lib_file ), true );
		}
	}

	/* Blocs ACF présents dans le contenu */
	if ( is_singular() ) {
		cbo_register_blocks_from_content( get_post_field( 'post_content', get_queried_object_id() ) );
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		cbo_register_blocks_from_content( get_post_field( 'post_content', get_option( 'page_for_posts' ) ) );
	}

	/* Templates qui appellent get_block()/get_part() en dur : assets chargés dès le <head> */
	$hardcoded = array( 'blocks' => array(), 'parts' => array() );

	if ( is_singular( 'offre' ) ) {
		$hardcoded = array( 'blocks' => array( 'herorich', 'contact' ), 'parts' => array( 'breadcrumb' ) );
	} elseif ( is_404() ) {
		$hardcoded = array( 'blocks' => array( 'herorich' ), 'parts' => array( 'breadcrumb' ) );
	}

	foreach ( $hardcoded['blocks'] as $block_name ) {
		cbo_register_block_usage( $block_name );
	}
	foreach ( $hardcoded['parts'] as $part_name ) {
		cbo_enqueue_component( 'parts', $part_name );
	}

	/* Parts utilisées par certains blocs : leur CSS est chargé dès le <head> (sinon get_part() l'imprimerait en footer) */
	$block_parts = array(
		'faqlist'      => array( 'accordion' ),
		'faqselection' => array( 'accordion' ),
	);

	foreach ( $GLOBALS['cbo_used_blocks'] as $block_name ) {
		cbo_enqueue_component( 'blocks', $block_name );
		foreach ( $block_parts[ $block_name ] ?? array() as $part_name ) {
			cbo_enqueue_component( 'parts', $part_name );
		}
	}
}


/* ****************** */
/* Chargement des styles dans l'éditeur Gutenberg */
add_theme_support( 'editor-styles' );
add_editor_style( 'library/css/style.min.css' );
add_editor_style( 'library/css/gutenberg.min.css' );

foreach ( glob( get_stylesheet_directory() . '/library/css/parts/*.min.css' ) ?: array() as $part_css_file ) {
	add_editor_style( 'library/css/parts/' . basename( $part_css_file ) );
}

add_editor_style( 'library/css/admin.min.css' );

// Ajoute la classe "cbo-cms" au <body> de chaque iframe TinyMCE (WYSIWYG ACF)
function cbo_editor_body_class( $mce_init ) {
	$mce_init['body_class'] = trim( ( $mce_init['body_class'] ?? '' ) . ' cbo-cms' );

	$style_url = get_stylesheet_directory_uri() . '/library/css/style.min.css';
	if ( empty( $mce_init['content_css'] ) ) {
		$mce_init['content_css'] = $style_url;
	} elseif ( strpos( $mce_init['content_css'], 'style.min.css' ) === false ) {
		$mce_init['content_css'] .= ',' . $style_url;
	}

	return $mce_init;
}
add_filter( 'tiny_mce_before_init', 'cbo_editor_body_class' );

// Vecteur secondaire : mce_css couvre les instances créées via mceAddEditor JS
add_filter( 'mce_css', function( $stylesheets ) {
	$style_url = get_stylesheet_directory_uri() . '/library/css/style.min.css';
	if ( strpos( $stylesheets, 'style.min.css' ) === false ) {
		$stylesheets .= ( $stylesheets ? ',' : '' ) . $style_url;
	}
	return $stylesheets;
} );


/* ****************** */
/* Chargement des styles des blocs et parts dans l'éditeur Gutenberg */
function cbo_enqueue_block_editor_assets() {
	// Annule les marges/max-width WP core ajoutées via :where(.wp-block)
	wp_register_style( 'cbo-editor-overrides', false );
	wp_enqueue_style( 'cbo-editor-overrides' );
	wp_add_inline_style( 'cbo-editor-overrides', '.wp-block { max-width: none; margin-top: 0; margin-bottom: 0; }' );

	// Blocs — un seul fichier concaténé
	$gutenberg_file = get_stylesheet_directory() . '/library/css/gutenberg.min.css';
	if ( file_exists( $gutenberg_file ) ) {
		wp_enqueue_style(
			'editor-blocks-gutenberg',
			get_stylesheet_directory_uri() . '/library/css/gutenberg.min.css',
			array(),
			filemtime( $gutenberg_file )
		);
	}

	// Parts
	$css_parts_path  = get_stylesheet_directory() . '/library/css/parts/';
	$css_parts_url   = get_stylesheet_directory_uri() . '/library/css/parts/';
	$parts_css_files = glob( $css_parts_path . '*.min.css' );

	if ( ! empty( $parts_css_files ) ) {
		foreach ( $parts_css_files as $file ) {
			$part_name = basename( $file, '.min.css' );
			wp_enqueue_style(
				'editor-part-' . $part_name,
				$css_parts_url . $part_name . '.min.css',
				array(),
				filemtime( $file )
			);
		}
	}
}
add_action( 'enqueue_block_editor_assets', 'cbo_enqueue_block_editor_assets' );


/* ****************** */
/* Liens non cliquables dans l'éditeur */
add_action( 'enqueue_block_assets', function() {
	if ( ! is_admin() ) return;

	wp_register_script( 'cbo-editor-nolinks', false, array(), null, true );
	wp_enqueue_script( 'cbo-editor-nolinks' );
	wp_add_inline_script( 'cbo-editor-nolinks', '
		document.addEventListener("click", function(e) {
			if (e.target.closest && e.target.closest(".editor-styles-wrapper a[href]")) {
				e.preventDefault();
			}
		}, true);
	' );
} );


/* ****************** */
/* Un seul hero par page */
add_action( 'enqueue_block_editor_assets', function() {
	wp_add_inline_script( 'wp-blocks', '
		(function() {
			var HERO_BLOCKS = ["acf/herosimple", "acf/heropicture", "acf/herorich"];
			var removing = false;

			wp.data.subscribe(function() {
				if (removing) return;

				var blocks = wp.data.select("core/block-editor").getBlocks();
				if (!blocks) return;

				var heroes = blocks.filter(function(b) {
					return HERO_BLOCKS.indexOf(b.name) !== -1;
				});

				if (heroes.length <= 1) return;

				removing = true;
				wp.data.dispatch("core/block-editor").removeBlock(heroes[heroes.length - 1].clientId);
				wp.data.dispatch("core/notices").createNotice(
					"error",
					"Un seul bloc hero est autorisé par page.",
					{ isDismissible: true, id: "cbo-hero-unique" }
				);
				setTimeout(function() { removing = false; }, 300);
			});
		})();
	' );
} );


/* ****************** */
/* Import des styles pour le dashboard */
function cbo_admin_styles() {
	$admin_css_file = get_stylesheet_directory() . '/library/css/admin.min.css';

	if ( file_exists( $admin_css_file ) ) {
		wp_enqueue_style(
			'cbo-admin-styles',
			get_stylesheet_directory_uri() . '/library/css/admin.min.css',
			array(),
			filemtime( $admin_css_file )
		);
	}
}
add_action( 'admin_enqueue_scripts', 'cbo_admin_styles' );
