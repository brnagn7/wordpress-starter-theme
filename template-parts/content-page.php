<article <?php post_class('post-card'); ?>>

    <h2><?php the_title(); ?></h2>

    <?php if (has_post_thumbnail()) : ?>

        <div class="mb-4">

            <?php the_post_thumbnail('large', [
                'class' => 'img-fluid rounded'
            ]); ?>

        </div>

    <?php endif; ?>

    <div class="page-content">

        <?php the_content(); ?>

    </div>

</article>