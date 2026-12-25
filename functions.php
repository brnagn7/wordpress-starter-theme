<?php

namespace SpyderOps\Alpha;

/**
 * Enqueue theme assets.
 */
function enqueue_assets()
{
    wp_enqueue_style(
        'alpha-bs-style',
        get_theme_file_uri('assets/vendor/bootstrap/bootstrap.min.css'),
        [],
        '5.3.8'
    );

    wp_enqueue_style(
        'alpha-style',
        get_stylesheet_uri(),
        ['alpha-bs-style'], // Load Bootstrap CSS before our custom CSS.
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'alpha-bs-script',
        get_theme_file_uri('assets/vendor/bootstrap/bootstrap.bundle.min.js'),
        [],
        '5.3.8',
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    __NAMESPACE__ . '\\enqueue_assets'
);


/**
 * Configure theme features.
 */
function theme_setup()
{
    register_nav_menus([
        'primary' => __('Primary Menu', 'alpha-theme'),
        'footer'  => __('Footer Menu', 'alpha-theme'),
    ]);

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_image_size('alpha-card', 640, 360, true);
}

add_action(
    'after_setup_theme',
    __NAMESPACE__ . '\\theme_setup'
);


/**
 * Add Bootstrap classes to primary navigation links.
 */
function menu_link_attributes($atts, $item, $args)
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
    __NAMESPACE__ . '\\menu_link_attributes',
    10,
    3
);