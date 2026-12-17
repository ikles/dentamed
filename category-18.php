<?php get_header(); ?>
<div class="wrap">
    
    <h1 class="fz40 bold mb-25"><?php echo single_cat_title(); ?></h1>
    
    
    <div class="mb-140">
        <div class="blog-category grid grid-col-3 gap-30">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <?php include (TEMPLATEPATH . '/inc/blog-loop.php'); ?>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="no-posts-message">
                    <p>В данной категории пока нет новостей.</p>
                </div>
            <?php endif; ?>
            <?php wp_reset_query(); ?>
        </div>
    </div>
    
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>