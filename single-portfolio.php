<?php get_header(); ?>

<div class="wrap">
    
    <?php 
    // Получаем ID текущей работы
    $work_id = get_the_ID();
    
    // Получаем данные работы
    $treatment_time = get_field('срок_лечение', $work_id);
    $what_bothered = get_field('что_беспокоило', $work_id);
    $treatment_methods = get_field('метод_лечения', $work_id);
    $photo_before = get_field('фото_до', $work_id);
    $photo_after = get_field('фото_после', $work_id);
    $work_gallery = get_field('галерея_работы', $work_id);
    $work_reviews = get_field('отзывы_список', $work_id);
    $work_doctor = get_field('врач_список', $work_id);
    ?>
    
    <div class="work-single bg-blue2 round-25 flex oh mb-30">
        <div class="info fxg">
            <h1 class="fz36 fw600 lh120 mb-15"><?php the_title(); ?></h1>
            
            <?php if ($treatment_time) : ?>
            <div class="date dif aic gap-10 bg-fff round-60 fz15 gray85 fw600 mb-30">
                <img src="<?php echo get_template_directory_uri(); ?>/images/clock2.svg" alt="">Срок лечения: <?php echo esc_html($treatment_time); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($what_bothered) : ?>
            <div class="fz18 bold mb-6">Что беспокоило:</div>
            <div class="fz16 mb-30"><?php echo wp_kses_post($what_bothered); ?></div>
            <?php endif; ?>
            
            <?php if ($treatment_methods) : ?>
            <div class="fz18 bold mb-15">Метод лечения:</div>
            <div class="tags flex fxww gap-10 mb-30">
                <?php foreach ($treatment_methods as $method) : ?>
                    <a href="<?php echo get_permalink($method->ID); ?>" class="block fxs border38 fz14 bold blue round-30"><?php echo esc_html($method->post_title); ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php $featured_posts = get_field('врач_список');
             if( $featured_posts ): ?>
            <div class="fz18 bold lh150 mb-15">Лечение проводил врач: <br>
                <?php foreach( $featured_posts as $post ):  setup_postdata($post); ?>
                <a href="<?php the_permalink(); ?>" class="fz18 blue bold"><?php the_title(); ?></a>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
            </div>
            <?php endif; ?> 
        </div>
        
        <?php if ($photo_before && $photo_after) : ?>
        <div class="work-single-images fxs">
            <div class="splitpic splitpic-horizontal" data-orientation="horizontal">
                <div class="splitpic-images" data-start-percent="0">
                    <div class="splitpic-image splitpic-right-image">
                        <div>
                            <img src="<?php echo esc_url($photo_before['sizes']['worksingle']); ?>" 
                                 alt="<?php echo esc_attr($photo_before['alt'] ?: 'Фото до лечения'); ?>">
                        </div>
                    </div>
                    <div class="splitpic-image splitpic-left-image">
                        <div>
                            <img src="<?php echo esc_url($photo_after['sizes']['worksingle']); ?>" 
                                 alt="<?php echo esc_attr($photo_after['alt'] ?: 'Фото после лечения'); ?>">
                        </div>
                    </div>
                    <div class="splitpic-bar"></div>
                    <div class="splitpic-info absolute h-full z-3"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <?php if ($work_gallery) : ?>
    <div class="work-slider-box posr mb-60">
        <div class="work-slider-prev work-slider-arrow absolute z-2 pointer hide_992">
            <div class="flex aic jcc bg-fff round-full w-full h-full">
                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/prev.svg'></i>
            </div>
        </div>
        <div class="work-slider-next work-slider-arrow absolute z-2 pointer hide_992">
            <div class="flex aic jcc bg-fff round-full w-full h-full">
                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/next.svg'></i>
            </div>
        </div>
        <div class="work-slider img-full">
            <?php foreach ($work_gallery as $image) : ?>
                <div class="slide">
                    <a href="<?php echo esc_url($image['url']); ?>" 
                       data-fancybox="imageswork" 
                       class="work-slider-item block zoom2 oh round-10">
                        <img src="<?php echo esc_url($image['sizes']['workgallery']); ?>" 
                             alt="<?php echo esc_attr($image['alt'] ?: 'Фото работы'); ?>">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
    
    <div class="work-text mb-80">
        <div class="fz24 fw600 mb-25">Описание работы</div>
        <div class="text last fz16 lh190">
            <?php the_content(); ?>
        </div>
    </div>
    <?php endwhile; endif; ?>
    <?php wp_reset_query(); ?>
    
    <?php 
    // Блок "Другие работы"
    $other_works_args = array(
        'post_type' => 'portfolio',
        'posts_per_page' => 4,
        'post__not_in' => array($work_id),
        'post_status' => 'publish',
        'orderby' => 'rand',
    );
    
    $other_works = new WP_Query($other_works_args);
    
    if ($other_works->have_posts()) : ?>
    <section class="work mb-80">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Другие работы</div>
        </div>
        <div class="work-row grid grid-col-4 gap-30 block_992">
            <?php while ($other_works->have_posts()) : $other_works->the_post(); ?>
                <div class="slide">
                <?php 
                // Используем файл work-loop.php из папки inc
                get_template_part('inc/work-loop', null, array(
                    'work_id' => get_the_ID(),
                    'size' => 'work',
                    'show_content' => true
                ));
                ?>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php 
    wp_reset_postdata();
    endif; ?>
    
    <?php if ($work_reviews) : ?>
    <section class="reviews mb-90">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Отзывы пациентов</div>
            <a href="<?php print get_page_link(326); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                Все отзывы
                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
            </a>
        </div>
        <div class="reviews-row grid grid-col-3 gap-30 block_992">
            <?php 
            $review_count = 0;
            foreach ($work_reviews as $review) : 
                $review_count++;
                if ($review_count <= 2) : // Показываем только 2 отзыва
            ?>
                <div class="set">
                    <?php 
                    // Используем файл review-loop.php из папки inc
                    get_template_part('inc/review-loop', null, array(
                        'review_id' => $review->ID,
                        'show_original_link' => true
                    ));
                    ?>
                </div>
            <?php 
                endif;
            endforeach; 
            
            // Добавляем блок для отзыва
            if ($review_count < 3) : ?>
            <div class="set">
                <div class="reviews-add cover round-25 p-45 fff flex ais jcsb vert gap-10 h-full" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/bg-reviews.jpg)">
                    <div class="fz32 fw600">Нам важно ваше мнение!</div>
                    <a href="<?php print get_page_link(326); ?>#add" class="btn btn-fff fz16 fw600 flex aic jcc">Оставить отзыв</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>