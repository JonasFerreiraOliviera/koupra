<?php

function koupra_page_styles() {
    $theme_version = wp_get_theme()->get('Version');

    if ( is_front_page() ) {
        wp_enqueue_style( 'koupra-home', get_stylesheet_directory_uri() . '/assets/css/home.min.css', null, $theme_version );
    }

    if ( is_singular('post') ) {
        wp_enqueue_style( 'koupra-news', get_stylesheet_directory_uri() . '/assets/css/news.min.css', null, $theme_version );
    }

    if ( is_singular('reviews') || is_post_type_archive('reviews') ) {
        wp_enqueue_style( 'koupra-reviews', get_stylesheet_directory_uri() . '/assets/css/reviews.min.css', null, $theme_version );
    }

    if ( is_404() ) {
        wp_enqueue_style( 'koupra-404', get_stylesheet_directory_uri() . '/assets/css/404.min.css', null, $theme_version );
    }

    if ( is_page_template('pages/blog.php') ) {
        wp_enqueue_style( 'koupra-blog', get_stylesheet_directory_uri() . '/assets/css/blog.min.css', null, $theme_version );
    }

    if ( is_singular('guides') || is_post_type_archive('guides') ) {
        wp_enqueue_style( 'koupra-guias', get_stylesheet_directory_uri() . '/assets/css/guias.min.css', null, $theme_version );
    }

    if ( is_page_template('pages/contact.php') ) {
        wp_enqueue_style( 'koupra-contact', get_stylesheet_directory_uri() . '/assets/css/contact.min.css', null, $theme_version );
    }
}

function koupra_page_scripts() {
    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_script( 'koupra-main', get_theme_file_uri('/assets/js/main.js'), [], $theme_version, true );

    if ( is_singular('reviews') ) {
        wp_enqueue_script( 'koupra-reviews', get_theme_file_uri('/assets/js/reviews.js'), [], $theme_version, true );
    }
}

function koupra_theme_styles() {
    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'koupra-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Public+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap',
        [],
        null
    );

    wp_enqueue_style( 'koupra-main', get_theme_file_uri('/assets/css/main.min.css'), [ 'koupra-fonts' ], $theme_version );

    koupra_page_styles();
    koupra_page_scripts();
}

add_action( 'wp_enqueue_scripts', 'koupra_theme_styles' );

function koupra_resource_hints() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'koupra_resource_hints', 1 );
