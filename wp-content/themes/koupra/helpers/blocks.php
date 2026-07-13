<?php

require_once get_template_directory() . '/blocks/pros-cons/render-html.php';

function koupra_register_pros_cons_block() {
    $block_dir = get_template_directory() . '/blocks/pros-cons';

    wp_register_script(
        'koupra-pros-cons-editor',
        get_template_directory_uri() . '/blocks/pros-cons/edit.js',
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
        filemtime( $block_dir . '/edit.js' ),
        true
    );

    register_block_type( $block_dir, array(
        'render_callback' => 'koupra_render_pros_cons_block',
    ) );
}
add_action( 'init', 'koupra_register_pros_cons_block' );

function koupra_render_pros_cons_block( $attributes ) {
    return koupra_pros_cons_render_html( $attributes );
}
