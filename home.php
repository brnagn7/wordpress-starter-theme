<?php get_header(); ?>

    <main class="site-content">

        <?php
        $blog_page_id = get_option('page_for_posts');

        $blog_title = (!is_front_page() && $blog_page_id)
            ? get_the_title($blog_page_id)
            : 'Latest Posts';
        ?>

        <h2 class="mb-4">

            <?php echo esc_html($blog_title); ?>

        </h2>

        <?php get_template_part('template-parts/posts-grid'); ?>

    </main>

<?php get_footer(); ?>