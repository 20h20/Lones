<?php
defined( 'ABSPATH' ) || exit;
	/* ****************** */
	/* Enregistrement automatique des blocs ACF */
	/* Chaque sous-dossier de templates/blocks/ contenant un block.php est chargé automatiquement */
	add_action( 'acf/init', function() {
		$blocks = glob( get_template_directory() . '/templates/blocks/*/block.php' );
		foreach ( (array) $blocks as $block_file ) {
			require_once $block_file;
		}
	} );

	/* ****************** */
	/* Champs ACF en JSON local, rangés par dossier */
	/* Chaque bloc a son JSON dans son dossier (templates/blocks/contact/contact.json), les réglages du thème
	   sont dans library/acf/options.json. ACF les charge, et les réécrit quand le groupe est enregistré dans l'admin. */
	add_filter( 'acf/json/load_paths', function( $paths ) {
		$blocks = glob( get_template_directory() . '/templates/blocks/*', GLOB_ONLYDIR );
		return array_merge( $paths, (array) $blocks, array( get_template_directory() . '/library/acf' ) );
	} );

	/* Dossier et nom de fichier d'un groupe d'après son emplacement : celui du bloc (jobs/jobs.json),
	   ou library/acf pour la page d'options (options.json) et les CPT (offre.json) */
	function cbo_acf_json_target( $post ) {
		foreach ( (array) ( $post['location'] ?? array() ) as $rules ) {
			foreach ( (array) $rules as $rule ) {
				if ( ( $rule['operator'] ?? '' ) !== '==' ) continue;

				if ( $rule['param'] === 'options_page' ) return array( get_template_directory() . '/library/acf', 'options' );

				if ( $rule['param'] === 'post_type' ) return array( get_template_directory() . '/library/acf', sanitize_file_name( $rule['value'] ) );

				if ( $rule['param'] === 'block' && strpos( $rule['value'], 'acf/' ) === 0 ) {
					$name = sanitize_file_name( substr( $rule['value'], 4 ) );
					$dir  = get_template_directory() . '/templates/blocks/' . $name;
					if ( is_dir( $dir ) ) return array( $dir, $name );
				}
			}
		}
		return array( '', '' );
	}

	add_filter( 'acf/json/save_paths', function( $paths, $post ) {
		list( $dir ) = cbo_acf_json_target( $post );
		return $dir ? array( $dir ) : $paths;
	}, 10, 2 );

	/* Nom du fichier : celui déjà utilisé, sinon nom-du-bloc.json. Si ce nom est pris par un autre groupe
	   du même dossier, on garde la clé pour ne rien écraser. */
	add_filter( 'acf/json/save_file_name', function( $filename, $post, $load_path ) {
		list( $dir, $name ) = cbo_acf_json_target( $post );
		if ( ! $dir ) return $filename;
		if ( $load_path && dirname( $load_path ) === $dir ) return basename( $load_path );

		$name .= '.json';
		return is_file( $dir . '/' . $name ) ? $filename : $name;
	}, 10, 3 );

	/* Affichage d'un titre : WYSIWYG (paragraphes retirés) ou texte simple.
	   En texte simple, chaque retour à la ligne est conservé et la dernière ligne passe en gras
	   (« Votre bien, ↵ notre métier. » → seconde ligne en graisse forte). */
	function cbo_title_html( $title ) {
		$title = (string) $title;
		if ( $title === '' ) return '';
		if ( $title !== strip_tags( $title ) ) {
			return wp_kses_post( preg_replace( '/<\/?p[^>]*>/', '', $title ) );
		}
		$lines = preg_split( '/\r\n|\r|\n|\x{2028}|\x{2029}/u', trim( $title ) );
		$lines = array_map( 'esc_html', array_map( 'trim', $lines ) );
		if ( count( $lines ) > 1 ) {
			$last    = array_pop( $lines );
			$lines[] = '<strong>' . $last . '</strong>';
		}
		return implode( '<br>', $lines );
	}

	/* Seuls les blocs ACF enregistrés ci-dessus sont autorisés dans l'éditeur. */
	function allow_only_custom_blocks( $allowed_blocks, $editor_context ) {
		$acf_blocks = array();
		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
			if ( strpos( $name, 'acf/' ) === 0 ) {
				$acf_blocks[] = $name;
			}
		}
		return $acf_blocks;
	}
	add_filter( 'allowed_block_types_all', 'allow_only_custom_blocks', 10, 2 );


	/* ************************* */
	/* Ajout des catégories de bloc */
	/* ************************* */
	function add_custom_block_categories($categories) {
		return array_merge(
			$categories,
			array(
				array(
					'slug'  => 'text',
					'title' => __('Texte'),
					'icon'  => null,
				),
				array(
					'slug'  => 'blocs',
					'title' => __('Liste de blocs'),
					'icon'  => null,
				),
				array(
					'slug'  => 'hero',
					'title' => __('En-tête'),
					'icon'  => null,
				),
				array(
					'slug'  => 'media',
					'title' => __('Médias'),
					'icon'  => null,
				),
				array(
					'slug'  => 'relationship',
					'title' => __('Relationel'),
					'icon'  => null,
				),
			)
		);
	}
	add_filter('block_categories_all', 'add_custom_block_categories');


	/* ****************** */
	/* Ancre HTML des blocs ACF - Ajoute une ID sur les blocs ayant des ancres */
	function cbo_inject_block_anchor( $block_content, $block ) {
		if ( empty( $block['attrs']['anchor'] ) || strpos( (string) $block['blockName'], 'acf/' ) !== 0 ) {
			return $block_content;
		}

		$anchor = $block['attrs']['anchor'];
		if ( strpos( $block_content, 'id="' . esc_attr( $anchor ) . '"' ) !== false ) {
			return $block_content;
		}
		return preg_replace( '/^(\s*<[a-zA-Z0-9]+)/', '$1 id="' . esc_attr( $anchor ) . '"', $block_content, 1 );
	}
	add_filter( 'render_block', 'cbo_inject_block_anchor', 10, 2 );

?>