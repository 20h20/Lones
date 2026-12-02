<?php
defined( 'ABSPATH' ) || exit;
    if( function_exists('acf_register_block_type') ):

        function cbo_render_damier_block( $block, $content = '', $is_preview = false, $post_id = 0 ) {
            if ( ! empty( $block['data']['is_example'] ) ) {
                echo '<img src="' . esc_url( get_stylesheet_directory_uri() . '/library/images/previews/damier.jpg' ) . '" alt="" style="display:block;width:100%;height:auto;">';
                return;
            }
            include get_stylesheet_directory() . '/templates/blocks/damier/template.php';
        }

        acf_register_block_type(array(
            'name'            => 'damier',
            'api_version'       => 3,
            'acf_block_version' => 3,
            'auto_inline_editing' => false,
            'title'           => 'Damier image / texte',
            'description'     => 'Image pleine hauteur d\'un côté, texte et boutons de l\'autre. Fond blanc ou indigo.',
            'category'        => 'media',
            'keywords'        => array(),
            'post_types'      => array(),
            'mode'            => 'auto',
            'align'           => '',
            'render_callback' => 'cbo_render_damier_block',
            'enqueue_assets'  => function() {
                if (is_admin()) {
                    wp_enqueue_style('acf-block-style', get_template_directory_uri() . '/library/css/style.min.css');
                }
            },
            'icon'    => 'align-pull-left',
            'supports' => array(
                'align'         => false,
                'mode'          => false,
                'multiple'      => true,
                'jsx'           => false,
                'align_content' => false,
                'anchor'        => true,
            ),
            'example' => [
                'attributes' => [
                    'mode' => 'preview',
                    'data' => [ 'is_example' => true ],
                ]
            ]
        ));
    endif;
?>
