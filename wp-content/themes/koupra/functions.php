<?php
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( array(
        'primary'         => 'Menu Principal',
        'footer-sections' => 'Rodapé — Seções',
        'footer-about'    => 'Rodapé — Sobre',
        'footer-legal'    => 'Rodapé — Legal',
    ) );
} );

include_once get_template_directory() . '/helpers/filesLoader.php';
include_once get_template_directory() . '/helpers/helpers.php';
include_once get_template_directory() . '/helpers/blocks.php';
include_once get_template_directory() . '/helpers/cpt.php';
include_once get_template_directory() . '/helpers/acf-pages.php';