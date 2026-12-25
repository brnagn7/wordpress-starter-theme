<article <?php post_class('post-card'); ?>>

    <h2><?php the_title(); ?></h2>

    <?php get_template_part(
        'template-parts/post-meta',
        null,
        ['show_label' => true]
    ); ?>

    <?php if (has_post_thumbnail()) : ?>

        <div class="mb-4">

            <?php the_post_thumbnail('large', [
                'class' => 'img-fluid rounded'
            ]); ?>

        </div>

    <?php endif; ?>

    <div class="post-content">

        <?php the_content(); ?>

    </div>

    <a class="btn btn-primary"
       href="<?php echo esc_url(home_url('/')); ?>">
        Back to Home
    </a>

</article>