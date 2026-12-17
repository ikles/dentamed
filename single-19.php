<?php get_header(); ?>
<div class="wrap">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <h1 class="fz40 bold mb-35"><?php the_title(); ?></h1>
            <div class="text fz16 lh180  flex vert gap-25 mb-140 single-video-dzen-wrap">
                <?php
                $videodzen = get_field('videodzen');
                echo html_entity_decode($videodzen);
                ?>
                <?php the_content(''); ?>
            </div>
    <?php endwhile;
    endif; ?>
    <?php wp_reset_query(); ?>
    <?php include(TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>