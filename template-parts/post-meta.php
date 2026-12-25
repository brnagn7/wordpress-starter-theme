<div class="post-meta">

    <?php if (!empty($args['show_label'])) : ?>

        Published:

    <?php endif; ?>

    <?php echo esc_html(get_the_date()); ?>

    | Author: <?php the_author(); ?>

</div>