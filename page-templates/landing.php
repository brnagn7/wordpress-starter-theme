<?php
/*
Template Name: Landing Page
Template Post Type: page
*/

get_header();
?>

    <main class="site-content">

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article <?php post_class(
                    'bg-white rounded-3 shadow-sm p-4 p-md-5'
                ); ?>>

                    <h2 class="display-5 fw-bold mb-4">

                        <?php the_title(); ?>

                    </h2>

                    <?php if (has_post_thumbnail()) : ?>

                        <div class="mb-4">

                            <?php the_post_thumbnail('large', [
                                'class' => 'img-fluid rounded'
                            ]); ?>

                        </div>

                    <?php endif; ?>

                    <div class="page-content fs-5">

                        <?php the_content(); ?>

                    </div>

                    <?php
                    $blog_page_id = get_option('page_for_posts');

                    if ($blog_page_id) :
                        ?>

                        <a href="<?php echo esc_url(
                            get_permalink($blog_page_id)
                        ); ?>"
                           class="btn btn-primary btn-lg mt-4">

                            Visit Our Blog

                        </a>

                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

        <?php endif; ?>

    </main>

<?php get_footer(); ?>