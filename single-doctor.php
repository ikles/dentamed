<?php get_header(); ?>
<div class="wrap">
    
    <?php 
    // Получаем ID текущего врача
    $current_doctor_id = get_the_ID();
    ?>
    
    <div class="doctor-single flex bg-blue2 oh round-25 mb-45">
        <div class="info flex vert gap-30 fxg p-30">
            <h1 class="fz40 bold lh120 mb-10"><?php the_title(); ?></h1>
            
            <?php 
            // Получаем данные врача
            $position = get_field('должность', $current_doctor_id);
            $specializations = get_field('специализации', $current_doctor_id);
            $experience = get_field('стаж_работы', $current_doctor_id);
            $price = get_field('цена_приема', $current_doctor_id);
            $txt = get_field('текст_перед_кнопкой', $current_doctor_id);
            $fid_spec = get_field('fid_spec', $current_doctor_id);
            $fid_year = get_field('fid_year', $current_doctor_id);
            $fid_price = get_field('fid_price', $current_doctor_id);
            $fid_spec_2 = get_field('fid_spec_2', $current_doctor_id);
            
            // Используем данные для фида, если они есть, иначе обычные
            $display_position = $position ?: $fid_spec;
            $display_experience = $experience ?: $fid_year;
            $display_price = $price ?: $fid_price;
            ?>
            
            <?php if ($display_position) : ?>
            <div class="doctor-single-data fz18">
                <div class="bold mb-9">Должность:</div>
                <?php echo esc_html($display_position); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($specializations) : ?>
            <div class="doctor-single-data fz18">
                <div class="bold mb-9">Специализация:</div>
                <?php echo esc_html($specializations); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($display_experience) : ?>
            <div class="doctor-single-data fz18">
                <div class="bold mb-9">Стаж работы:</div>
                <?php echo esc_html($display_experience); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($display_price) : ?>
            <div class="doctor-single-data fz18">
                <div class="bold mb-9">Цена приема:</div>
                <?php echo esc_html($display_price); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($txt) : ?>
            <div class="doctor-single-data fz18 fw500 blue">
                <?php echo esc_html($txt); ?>
            </div>
            <?php endif; ?>
            
            <div class="flex">
                <a href="#order" class="btn btn-blue btn-60 flex aic jcc fz18 fw600 js_open_popup" data-titlecheng="Записаться к доктору <?php the_title(); ?>" data-name="К доктору <?php the_title(); ?>">Записаться на прием</a>
            </div>
            <?php $video_posts = get_field('видео_визитка');
             if( $video_posts ): ?>
            <?php foreach( $video_posts as $post ):  setup_postdata($post); ?>
            <div class="video-vizitka flex_992">
                <a href="#video-popup-vizitka" class="video-vizitka-link flex aic fz18 fw600 lh150 def gap-30 js_open_popup">
                    <span class="video-vizitka-pic fxs posr block oh round-10">
                        <?php the_post_thumbnail('doctorsinglevizitka'); ?>
                        <span class="play-icon block absolute z-2"><img src="<?php echo get_template_directory_uri(); ?>/images/play2.svg" width="46" height="46" class="tr" alt=""></span>
                    </span>
                    <span class="video-vizitka-name block pl-30"><?php the_title(); ?><br>рассказывает о себе</span>
                </a>
            </div>
            <div class="popup popup-video fixed z-31 p-40 round-25 tr" id="video-popup-vizitka">
                <div class="popup-iframe posr">
                    <?php 
                        $videodzen = get_field('videodzen');
                        echo html_entity_decode($videodzen);
                    ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php wp_reset_postdata(); ?>
            <?php endif; ?>  
        </div>
        
        <?php if (has_post_thumbnail()) : 
            $thumbnail_id = get_post_thumbnail_id($current_doctor_id);
            $image_url = get_the_post_thumbnail_url($current_doctor_id, 'doctorsingle');

            // Получаем alt и title из медиабиблиотеки
            $image_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
            $attachment = get_post($thumbnail_id);
            $image_title = $attachment ? $attachment->post_title : '';

            // Fallback
            $image_alt = $image_alt ?: get_the_title($current_doctor_id);
            $image_title = $image_title ?: get_the_title($current_doctor_id);
        ?>
        <div class="thumb cover fxs">
            <img src="<?php echo esc_url($image_url); ?>" 
                 alt="<?php echo esc_attr($image_alt); ?>"
                 title="<?php echo esc_attr($image_title); ?>"
                 fetchpriority="high"
                 class="">
        </div>
        <!-- <div class="thumb cover fxs" style="background-image: url('<?php echo esc_url($image_url); ?>')">
            <img src="<?php echo esc_url($image_url); ?>" 
                 alt="<?php echo esc_attr($image_alt); ?>"
                 title="<?php echo esc_attr($image_title); ?>"                 
                 class="">
        </div> -->
        <?php endif; ?>
    </div>
    <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
    <div class="doctor-info text fz16 lh190 mb-50 last flex vert gap-20">
        <?php the_content(); ?>
    </div>
    <?php endwhile; endif; ?>
    <?php wp_reset_query(); ?>
    
    <?php 
    // Блок "Образование"
    $education_list = get_field('образование_список', $current_doctor_id);
    if ($education_list) : ?>
    <section class="education mb-90">
        <div class="fz40 bold mb-30">Образование</div>
        <?php foreach ($education_list as $education) : ?>
        <div class="education-item flex posr gap-25 pb-50">
            <?php if ($education['год']) : ?>
            <div class="num bg-76 flex aic jcc round-full fz18 bold fff fxs posr z-2"><?php echo esc_html($education['год']); ?></div>
            <?php endif; ?>
            <div class="txt">
                <?php if ($education['специальность']) : ?>
                <div class="fz24 fw600 lh150 mb-2"><?php echo esc_html($education['специальность']); ?></div>
                <?php endif; ?>
                <?php if ($education['учебное_заведение']) : ?>
                <div class="fz16 lh190"><?php echo esc_html($education['учебное_заведение']); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?> 
   
	
<?php
if (!empty(get_field('prodoctorovru')) || !empty(get_field('sberzdorovie'))) : ?>
    <section class="education mb-90">
        <div class="fz40 bold mb-30">Профили врача на независимых площадках</div>
        <div class="flex grid-col-6 gap-30 fxww">
            <?php if (!empty(get_field('prodoctorovru'))): ?>
            <div class="block">
                <a href="<?php the_field('prodoctorovru'); ?>">
                    <img src="<?php echo bloginfo('template_url') ?>/images/prodoctorov-logo.svg" alt="">
                </a>
            </div>
            <?php endif; ?>
            <?php if (!empty(get_field('sberzdorovie'))): ?>
            <div class="block">
                <a href="<?php the_field('sberzdorovie'); ?>">
                    <img src="<?php echo bloginfo('template_url') ?>/images/sber-zdorovie.svg" alt="">
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
    
    
    <?php 
    // Блок "Дипломы и сертификаты"
    $diplomas = get_field('дипломы_и_сертификаты', $current_doctor_id);
    if ($diplomas) : ?>
    <section class="doctor-diplom mb-90">
        <div class="fz40 bold mb-30">Дипломы и сертификаты</div>
        <div class="doctor-diplom-row grid grid-col-6 gap-30 img-full">
            <?php foreach ($diplomas as $diploma) : ?>
            <a href="<?php echo esc_url($diploma['url']); ?>" data-fancybox="diplom" class="doctor-diplom-item posr block zoom">
                <img src="<?php echo esc_url($diploma['sizes']['licenzia']); ?>" alt="<?php echo esc_attr($diploma['alt']); ?>">
                <span class="zoom-icon flex aic jcc bg-fff round-full absolute tr">
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/zoom2.svg'></i>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    
    <?php 
    // Блок "Работы врача"
    $doctor_works = get_field('работы_врача', $current_doctor_id);
    if ($doctor_works) : ?>
    <section class="work mb-90">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Работы врача</div>
        </div>
        <div class="work-row grid grid-col-4 gap-30 block_992">
            <?php foreach ($doctor_works as $work) : ?>
                <?php 
                // Используем файл work-loop.php из папки inc
                get_template_part('inc/work-loop', null, array(
                    'work_id' => $work->ID,
                    'size' => 'work',
                    'show_content' => true
                ));
                ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    
    
    <?php
    $current_service_id = get_the_ID();

    $videodoctor_posts = get_posts([
        'post_type'      => 'video',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'meta_query'     => [
            [
                'key'     => 'в_каких_услугах_показывать',
                'value'   => '"' . $current_service_id . '"',
                'compare' => 'LIKE',
            ]
        ]
    ]);

    if ($videodoctor_posts): ?>
    <div class="wrap">
    <section class="video-doctor mb-90">
        <div class="fz40 bold mb-30">Видео с врачом </div>
        <div class="blog-category grid grid-col-4 gap-30">
            <?php foreach ($videodoctor_posts as $post): setup_postdata($post); $countvideo++; ?>
                <?php include(TEMPLATEPATH . '/inc/video-loop-popup.php'); ?>
            <?php endforeach; ?>
        </div>
    </section>
    </div>
    <?php wp_reset_postdata(); ?>
    <?php endif; ?> 
    
    <?php 
    // Блок "Отзывы пациентов"
    $doctor_reviews = get_field('отзывы_о_враче', $current_doctor_id);
    if ($doctor_reviews) : ?>
    <section class="reviews mb-90">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Отзывы пациентов</div>
        </div>
        <div class="reviews-row grid grid-col-3 gap-30 block_992">
            <?php 
            $review_count = 0;
            foreach ($doctor_reviews as $review) : 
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
    
   <?php 
    // Блок "Врачи стоматологии Дент-А-Мед"
    
    // Выводим всех врачей, кроме текущего
    $doctor_args = array(
        'post_type' => 'doctor',
        'posts_per_page' => 20,
        'post__not_in' => array($current_doctor_id),
    );

    $other_doctors = get_posts($doctor_args);

    // Выводим блок если есть врачи
    if ($other_doctors) : ?>
    <section class="staff mb-100 mb-30m">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Врачи стоматологии Дент-А-Мед</div>
        </div>
        <div class="staff-row grid grid-col-3 gap-30 block_992">
            <?php foreach ($other_doctors as $doctor) : ?>
                <?php 
                // Используем файл doctor-loop.php из папки inc
                get_template_part('inc/doctor-loop', null, array(
                    'doctor_id' => $doctor->ID,
                    'size' => 'doctor',
                    'show_buttons' => true
                ));
                ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>




<?php 
// Блок "материалы_проверенные_врачом"
$similar_posts = get_field('материалы_проверенные_врачом');

/*if (!$similar_posts || empty($similar_posts)) {
    // Если не заполнено, выводим другие статьи из подкатегорий текущей статьи
    $categories = get_the_category($post_id);
    $category_ids = array();
    
    if ($categories) {
        foreach ($categories as $category) {
            $category_ids[] = $category->term_id;
        }
    }
    
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 4,
        'post__not_in' => array($post_id),
        'post_status' => 'publish'
    );
    
    if (!empty($category_ids)) {
        $args['category__in'] = $category_ids;
    }
    
    $similar_posts = get_posts($args);
}*/

if ($similar_posts && !empty($similar_posts)) : ?>

    <section class="last-blog mb-140">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Материалы, проверенные врачом</div>
            <!-- <a href="<?php echo get_category_link(9); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                Все статьи
                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
            </a> -->
        </div>
        <div class="last-blog-slider slider">
            <?php foreach ($similar_posts as $similar_post) : 
                $similar_id = $similar_post->ID;
                $similar_title = get_the_title($similar_id);
                $similar_excerpt = get_the_excerpt($similar_id);
                $similar_date = get_the_date('', $similar_id);
                $similar_image = get_the_post_thumbnail_url($similar_id, 'blog');
            ?>
            <div class="slide">
                <?php get_template_part('inc/blog-loop', null, array(
                    'post_id' => $similar_id,
                    'title' => $similar_title,
                    'excerpt' => $similar_excerpt,
                    'date' => $similar_date,
                    'image' => $similar_image,
                    'show_button' => true
                )); ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>



    
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>