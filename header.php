<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header py-4">

    <div class="container">

        <h1>
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
            </a>
        </h1>

        <p class="mb-0"><?php bloginfo('description'); ?></p>

    </div>

</header>

<nav class="site-navigation navbar navbar-expand-md bg-dark p-0"
     data-bs-theme="dark"
     aria-label="<?php esc_attr_e('Primary navigation', 'alpha-theme'); ?>">

    <div class="container">

        <button class="navbar-toggler my-2"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#primaryNavigation"
                aria-controls="primaryNavigation"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="primaryNavigation">

            <?php wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'navbar-nav primary-menu',
                'fallback_cb'    => false,
                'depth'          => 1,
            ]); ?>

        </div>

    </div>

</nav>