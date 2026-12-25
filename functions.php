<?php

/**
 * Enqueue theme assets.
 */
function alpha_enqueue_assets()
{
    wp_enqueue_style(
        'bootstrap-css',
        get_theme_file_uri('assets/vendor/bootstrap/bootstrap.min.css'),
        [],
        '5.3.8'
    );

    wp_enqueue_style(
        'alpha-style',
        get_stylesheet_uri(),
        ['bootstrap-css'],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'bootstrap-js',
        get_theme_file_uri('assets/vendor/bootstrap/bootstrap.bundle.min.js'),
        [],
        '5.3.8',
        true
    );
}

add_action('wp_enqueue_scripts', 'alpha_enqueue_assets');


/**
 * Configure theme features.
 */
function alpha_theme_setup()
{
    register_nav_menus([
        'primary' => __('Primary Menu', 'alpha-theme'),
        'footer'  => __('Footer Menu', 'alpha-theme'),
    ]);

    add_theme_support('title-tag');

    // Enable featured images.
    add_theme_support('post-thumbnails');

    // Register a custom image size for blog cards.
    add_image_size('alpha-card', 640, 360, true);
}

add_action('after_setup_theme', 'alpha_theme_setup');


/**
 * Add Bootstrap classes to primary navigation links.
 */
function alpha_menu_link_attributes($atts, $item, $args)
{
    if ($args->theme_location === 'primary') {
        $atts['class'] = trim(
            ($atts['class'] ?? '') . ' nav-link'
        );
    }

    return $atts;
}

add_filter(
    'nav_menu_link_attributes',
    'alpha_menu_link_attributes',
    10,
    3
);