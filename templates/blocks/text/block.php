<?php
defined( 'ABSPATH' ) || exit;
    if( function_exists('acf_register_block_type') ):

        function cbo_render_text_block( $block, $content = '', $is_preview = false, $post_id = 0 ) {
            if ( ! empty( $block['data']['is_example'] ) ) {
                echo '<img src="' . esc_url( get_stylesheet_directory_uri() . '/library/images/previews/text.jpg' ) . '" alt="" style="display:block;width:100%;height:auto;">';
                return;
            }
            include get_stylesheet_directory() . '/templates/blocks/text/template.php';
        }

        acf_register_block_type(array(
            'name'            => 'text',
            'title'           => 'Texte simple',
            'description'     => 'Bloc de texte simple',
            'category'        => 'text',
            'keywords'        => array(),
            'post_types'      => array(),
            'mode'            => 'preview',
            'api_version'       => 3,
            'acf_block_version' => 3,
            'auto_inline_editing' => false,
            'align'           => '',
            'render_callback' => 'cbo_render_text_block',
            'enqueue_assets'  => function() {
                if (is_admin()) {
                    wp_enqueue_style('acf-block-style', get_template_directory_uri() . '/library/css/style.min.css');
                }
            },
            'icon'    => 'editor-paragraph',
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
