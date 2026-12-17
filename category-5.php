<?php get_header(); ?>

<div class="wrap">
    <h1 class="fz40 bold mb-35"><?php echo single_cat_title(); ?></h1>
    <section class="sale-category grid grid-col-3 gap-30 mb-175">
        <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
        <?php include (TEMPLATEPATH . '/inc/sale-loop.php'); ?>
        <?php endwhile; endif; ?>
        <?php wp_reset_query(); ?>
    </section>
    <?php wp_pagenavi(); ?>
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>