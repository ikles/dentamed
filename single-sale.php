<?php get_header(); ?>
<div class="wrap">
    <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); 
        $current_sale_id = get_the_ID(); // Получаем ID текущей акции
    ?>
    
    <h1 class="fz40 bold mb-55"><?php the_title(); ?></h1>
    <section class="sale-single flex ais gap-30 mb-55">
        <div class="thumb fxs oh round-15">
            <?php 
            $thumbnail_id = get_post_thumbnail_id();
            if ($thumbnail_id) {
                echo wp_get_attachment_image($thumbnail_id, 'salefull', false, array(
                    'class' => 'img-full',
                    'alt' => get_the_title()
                ));
            }
            ?>
        </div>
        <div class="info fxg">
            <div class="date bg-blue2 round-60 fz18 fw600 gray85 mb-30 dif">Акция действует до: <?php the_field('акция_действует_до'); ?></div>
            <div class="text fz16 lh190 last flex vert gap-10">
                <?php the_content(''); ?>
            </div>
        </div>
    </section>
    <?php endwhile; endif; ?>
    <?php wp_reset_query(); ?>
    <div class="cast flex aic jcsb gap-20 bg-blue2 round-25 mb-80">
        <div class="txt fz24 fw600 fxg" style="max-width: 809px">Оформите заявку на сайте, мы свяжемся с вами в ближайшее время и ответим на все интересующие вопросы.</div>
        <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 fxs js_open_popup" data-titlecheng="Записаться на акцию" data-name="Записаться на акцию <?php the_title(); ?>">Участвовать в акции</a>
    </div>
    <?php 
    // Блок "Другие акции"
    $other_sales_args = array(
        'post_type' => 'sale',
        'posts_per_page' => 8,
        'post__not_in' => array($current_sale_id), // Исключаем текущую акцию
        'orderby' => 'date',
        'order' => 'DESC',
    );
    
    $other_sales = new WP_Query($other_sales_args);
    
    if ($other_sales->have_posts()) : ?>
    <section class="sale-related mb-140">
        <div class="fz40 bold mb-40">Другие акции</div>
        <div class="sale-category grid grid-col-3 gap-30">
            <?php while ($other_sales->have_posts()) : $other_sales->the_post(); ?>
                <?php 
                // Используем файл sale-loop.php из папки inc
                get_template_part('inc/sale-loop', null, array(
                    'sale_id' => get_the_ID(),
                    'size' => 'sale',
                    'show_content' => true
                ));
                ?>
            <?php endwhile; ?>
        </div>
    </section>
    <?php 
    wp_reset_postdata();
    endif; ?>
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>