<article <?php post_class('card h-100 shadow-sm'); ?>>

    <?php if (has_post_thumbnail()) : ?>

        <?php the_post_thumbnail('alpha-card', [
            'class' => 'card-img-top alpha-card-image'
        ]); ?>

    <?php endif; ?>

    <div class="card-body d-flex flex-column">

        <h2 class="card-title h5">

            <a href="<?php the_permalink(); ?>"
               class="text-decoration-none">

                <?php the_title(); ?>

            </a>

        </h2>

        <?php get_template_part('template-parts/post-meta'); ?>

        <div class="card-text mb-3">

            <?php the_excerpt(); ?>

        </div>

        <div class="mt-auto">

            <a class="btn btn-primary"
               href="<?php the_permalink(); ?>">
                Read More
            </a>

        </div>

    </div>

</article>