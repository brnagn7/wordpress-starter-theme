<?php if (have_posts()) : ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        <?php while (have_posts()) : the_post(); ?>

            <div class="col">

                <?php get_template_part(
                    'template-parts/content',
                    'card'
                ); ?>

            </div>

        <?php endwhile; ?>

    </div>

    <div class="mt-4">

        <?php the_posts_pagination(); ?>

    </div>

<?php else : ?>

    <p>No posts found.</p>

<?php endif; ?>