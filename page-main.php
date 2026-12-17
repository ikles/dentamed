<?php /* Template Name: Главная */ get_header(); ?>

<section class="screen posr">
    <div class="slider-arrow prev pointer bg-fff flex aic jcc round-full absolute z-4 hide_767" style="width: 62px; height: 62px;">
        <i data-svg='<?php echo get_template_directory_uri(); ?>/images/prev.svg'></i>
    </div>
    <div class="slider-arrow next pointer bg-fff flex aic jcc round-full absolute z-4 hide_767" style="width: 62px; height: 62px;">
        <i data-svg='<?php echo get_template_directory_uri(); ?>/images/next.svg'></i>
    </div>

    <?php
    // Получаем слайды из ACF поля "слайды"
    $slides = get_field('слайды');
    ?>

    <?php if ($slides) : ?>
        <div class="screen-slider" id="screen-slider">
            <?php
            $slide_index = 0;
            foreach ($slides as $slide) :
                $is_first_slide = (0 === $slide_index);
                $img = $slide['первый_изображение'];

                $slide_bg = $img ? $img['sizes']['hero'] : get_template_directory_uri() . '/images/upload/slide.jpg';
                $slide_mobile = $img ? $img['sizes']['screenmobile'] : $slide_bg;

                $bg_class = 'screen-item-bg w-full h-full absolute start cover z-2 img-full';
                $mobile_class = 'hide block_550 mb-20';

                if ($is_first_slide) {
                    $bg_class .= ' skip-lazy';
                    $mobile_class .= ' skip-lazy';
                }
            ?>
                <div class="slide">
                    <div class="screen-item posr pt-70 pb-100">
                        <div class="<?php echo esc_attr($bg_class); ?>" style="background-image: url(<?php echo esc_url($slide_bg); ?>)">
                            <img src="<?php echo esc_url($slide_mobile); ?>"
                                class="<?php echo esc_attr($mobile_class); ?>"
                                width="550" height="350"
                                alt="<?php echo esc_attr($slide['первый_заголовок']); ?>"
                                <?php if ($is_first_slide) : ?>loading="eager" fetchpriority="high" decoding="async" <?php endif; ?>>
                        </div>
                        <div class="wrap">
                            <div class="screen-item-post grid gap-40 posr z-3" style="max-width: 878px">
                                <?php if ($slide['первый_заголовок']) : ?>
                                    <div class="title fz52 bold mb-10"><?php echo $slide['первый_заголовок']; ?></div>
                                <?php endif; ?>

                                <?php if ($slide['первый_текст']) : ?>
                                    <div class="txt fz20 fw500">
                                        <?php echo apply_filters('the_content', $slide['первый_текст']); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="button flex gap-25">
                                    <a href="#order" class="btn btn-blue btn-60 flex aic jcc fz18 fw600 js_open_popup">Записаться</a>
                                    <?php if (isset($slide['ссылка']) && $slide['ссылка']) : ?>
                                        <a href="<?php echo esc_url($slide['ссылка']); ?>" class="btn btn-boder btn-60 flex aic jcc fz18 fw600">
                                            <?php echo isset($slide['заголовок_ссылки']) && $slide['заголовок_ссылки'] ? $slide['заголовок_ссылки'] : 'Подробнее'; ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $slide_index++; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="screen-slider-dot-box absolute w-full z-4">
        <div class="wrap flex">
            <div class="screen-slider-dot"></div>
        </div>
    </div>
</section>

<div class="bg-blue2 pb-90 mb-90">
    <div class="wrap">
        <?php
        // Преимущества из ACF поля "преимущества_список"
        $advantages_list = get_field('преимущества_список');
        ?>

        <?php if ($advantages_list) : ?>
            <div class="we-good bg-fff fz18 fw600 lh130 center flex ais jcsb gap-10 mb-80">
                <?php foreach ($advantages_list as $advantage) : ?>
                    <div class="we-good-item">
                        <?php if ($advantage['изображение']) : ?>
                            <div class="icon flex jcc mb-15">
                                <img src="<?php echo esc_url($advantage['изображение']); ?>" alt="<?php echo esc_attr($advantage['текст']); ?>">
                            </div>
                        <?php endif; ?>
                        <?php echo wpautop($advantage['текст']); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="service-home">
            <div class="name-box flex aic gap-10 mb-20">
                <h1 class="fz40 bold fxg"><?php the_field('заголовок_h1'); ?></h1>
                <!-- <a href="<?php // echo get_post_type_archive_link('services'); 
                                ?>" class="flex aic gap-15 fz15 def lh130 fxs hide_767">
                    Все услуги
                    <i data-svg='<?php // echo get_template_directory_uri(); 
                                    ?>/images/arrow-right.svg'></i>
                </a> -->
            </div>

            <?php
            // Услуги левая часть из ACF
            $left_services = get_field('услуги_левая_часть');
            // Услуги правая часть из ACF
            $right_services = get_field('услуги_правая_часть');
            ?>

            <div class="service-home-row grid grid-col-2 gap-30">
                <!-- Левая колонка -->
                <div class="col">
                    <?php if ($left_services) : ?>
                        <div class="service-home-row-lvl2 grid grid-col-2 gap-30 fz20 def bold">
                            <?php
                            $left_count = 0;
                            foreach ($left_services as $service) :
                                $left_count++;
                                $icon_url = get_field('иконка_услуги', $service->ID) ? get_field('иконка_услуги', $service->ID)['sizes']['servicelist'] : get_template_directory_uri() . '/images/service/default.jpg';
                            ?>
                                <div class="set">
                                    <a href="<?php echo get_permalink($service->ID); ?>" class="service-home-item posr block def round-30 oh p-30 cover" style="background-image: url(<?php echo esc_url($icon_url); ?>); <?php echo $left_count <= 2 ? 'height: 350px;' : 'height: 161px'; ?>">
                                        <span class="name tr flex aic jcsb gap-20 posr z-3">
                                            <?php
                                            $title = get_field('заголовок_услуги', $service->ID) ?: get_the_title($service->ID);
                                            echo esc_html($title);
                                            ?>
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/arrow-service.svg" width="36" height="36" alt="Открыть">
                                        </span>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Правая колонка -->
                <div class="col">
                    <?php if ($right_services) : ?>
                        <div class="service-home-row-lvl2 grid grid-col-2 gap-30 fz20 def bold">
                            <?php
                            $right_count = 0;
                            foreach ($right_services as $service) :
                                $right_count++;
                                $icon_url = get_field('иконка_услуги', $service->ID) ? get_field('иконка_услуги', $service->ID)['sizes']['servicelist'] : get_template_directory_uri() . '/images/service/default.jpg';
                            ?>
                                <div class="set">
                                    <a href="<?php echo get_permalink($service->ID); ?>" class="service-home-item posr block def round-30 oh p-30 cover" style="background-image: url(<?php echo esc_url($icon_url); ?>); height: 161px">
                                        <span class="name tr flex aic jcsb gap-20 posr z-3">
                                            <?php
                                            $title = get_field('заголовок_услуги', $service->ID) ?: get_the_title($service->ID);
                                            echo esc_html($title);
                                            ?>
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/arrow-service.svg" width="36" height="36" alt="Открыть">
                                        </span>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="wrap">

    <?php
    // Акции - если заполнено ACF поле, берем оттуда, иначе последние 4
    $sales_acf = get_field('акции_список');
    if ($sales_acf) {
        $sales_posts = $sales_acf;
    } else {
        $sales_args = array(
            'post_type' => 'sale',
            'posts_per_page' => 3,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        $sales_query = new WP_Query($sales_args);
        $sales_posts = $sales_query->posts;
        wp_reset_postdata();
    }
    ?>

    <?php if ($sales_posts) : ?>
        <div class="home-sale mb-100">
            <div class="name-box flex aic gap-10 mb-35">
                <div class="fz40 bold fxg">Акции стоматологии</div>
                <a href="<?php echo get_category_link(5); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                    Все акции
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                </a>
            </div>

            <div class="home-sale-slider slider">
                <?php foreach ($sales_posts as $sale) :
                    global $post;
                    $post = $sale;
                    setup_postdata($post);
                ?>
                    <div class="slide">
                        <?php get_template_part('inc/sale-loop'); ?>
                    </div>
                <?php
                    wp_reset_postdata();
                endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="cast-promo round-25 cover fff posr oh mb-120" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/upload/promo.jpg)">
        <div class="cast-promo-bg absolute start z-2 cover w-full h-full hide_992" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/upload/promo.jpg)"></div>
        <div class="cast-promo-bg absolute start z-2 cover w-full h-full hide flex_992 jcc aie p-15">
            <img src="<?php echo get_template_directory_uri(); ?>/images/upload/promo-mobile.png" alt="Спортивные капы">
        </div>
        <div class="fz32 fw600 mb-20 posr z-3">Индивидуальные спортивные капы</div>
        <div class="flex">
            <a href="<?php print get_page_link(474); ?>" class="btn btn-fff fz16 fw600 flex aic jcc posr z-3">Подробнее</a>
        </div>
    </div>
</div>

<section class="staff bg-blue2 pt-65 pb-65 mb-100">
    <div class="wrap">
        <div class="name-box flex aic gap-10 mb-45">
            <div class="fz40 bold fxg">Врачи стоматологии</div>
            <a href="<?php echo get_category_link(6); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                Все врачи
                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
            </a>
        </div>

        <?php
        // Врачи - если заполнено ACF поле, берем оттуда, иначе последние 3
        $doctors_acf = get_field('врачи_список');
        if ($doctors_acf) {
            $doctors_posts = $doctors_acf;
        } else {
            $doctors_args = array(
                'post_type' => 'doctor',
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'DESC'
            );
            $doctors_query = new WP_Query($doctors_args);
            $doctors_posts = $doctors_query->posts;
            wp_reset_postdata();
        }
        ?>

        <?php if ($doctors_posts) : ?>
            <div class="staff-row grid grid-col-3 gap-30 block_992">
                <?php foreach ($doctors_posts as $doctor) :
                    get_template_part('inc/doctor-loop', null, array(
                        'doctor_id' => $doctor->ID,
                        'size' => 'doctor',
                        'show_buttons' => true
                    ));
                endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="wrap">
    <section class="about flex ais gap-100 mb-90">
        <div class="about-post grid gap-30 fxg">
            <?php
            $about_title = get_field('о_нас_заголовок');
            $about_text = get_field('о_нас_текст');
            $about_text_hide = get_field('скрытый_текст');
            $about_link = get_field('ссылка_на_страницу_о_нас');
            ?>

            <div class="fz40 bold"><?php echo $about_title ? esc_html($about_title) : 'Стоматологическая клиника в самом сердце города!'; ?></div>

            <?php if ($about_text) : ?>
                <div class="text  flex vert gap-10 fz16 lh190">
                    <?php echo apply_filters('the_content', $about_text); ?>
                </div>
                <?php if ($about_text_hide) : ?>
                    <div class="text-hide-js hide">
                        <div class="text flex vert gap-10 fz16 lh190">
                            <?php echo apply_filters('the_content', $about_text_hide); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            <?php if ($about_text_hide) : ?>
                <div class="flex">
                    <a href="" class="btn btn-boder js-show-text-hide flex aic jcc fz16 fw600">Читать ещё</a>
                </div>
            <?php endif; ?>
        </div>

        <?php
        // Слайды "О нас" из ACF
        $about_slides = get_field('о_нас_слайды');
        ?>

        <?php if ($about_slides) : ?>
            <div class="about-slider-box posr fxs oh">
                <div class="slider-arrow about-prev prev pointer bg-fff flex aic jcc round-full absolute z-4" style="width: 62px; height: 62px;">
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/prev.svg'></i>
                </div>
                <div class="slider-arrow about-next next pointer bg-fff flex aic jcc round-full absolute z-4" style="width: 62px; height: 62px;">
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/next.svg'></i>
                </div>
                <div class="about-slider img-full">
                    <?php foreach ($about_slides as $image) : ?>
                        <div class="slide">
                            <a href="<?php echo esc_url($image['url']); ?>" data-fancybox="about">
                                <img src="<?php echo esc_url($image['sizes']['about']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <?php
    // Наши работы - если заполнено ACF поле, берем оттуда, иначе последние 4
    $works_acf = get_field('наши_работы_список');
    if ($works_acf) {
        $works_posts = $works_acf;
    } else {
        $works_args = array(
            'post_type' => 'portfolio',
            'posts_per_page' => 4,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        $works_query = new WP_Query($works_args);
        $works_posts = $works_query->posts;
        wp_reset_postdata();
    }
    ?>

    <?php if ($works_posts) : ?>
        <section class="work mb-90">
            <div class="name-box flex aic gap-10 mb-45">
                <div class="fz40 bold fxg">Наши работы</div>
                <a href="<?php echo get_category_link(7); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                    Все работы
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                </a>
            </div>
            <div class="work-row grid grid-col-4 gap-30 block_992">
                <?php foreach ($works_posts as $work) :
                    get_template_part('inc/work-loop', null, array(
                        'work_id' => $work->ID,
                        'size' => 'work',
                        'show_content' => true
                    ));
                endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    // Отзывы - если заполнено ACF поле, берем оттуда, иначе последние 2
    $reviews_acf = get_field('отзывы_список');
    if ($reviews_acf) {
        $reviews_posts = $reviews_acf;
    } else {
        $reviews_args = array(
            'post_type' => 'reviews',
            'posts_per_page' => 2,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        $reviews_query = new WP_Query($reviews_args);
        $reviews_posts = $reviews_query->posts;
        wp_reset_postdata();
    }
    ?>

    <?php if ($reviews_posts) : ?>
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
                foreach ($reviews_posts as $review) :
                    $review_count++;
                    if ($review_count <= 2) : // Показываем только 2 отзыва
                ?>
                        <div class="set">
                            <?php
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
                if ($review_count < 3) :
                    ?>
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

    <section class="werating mb-90">
        <div class="fz40 bold mb-40">Независимые рейтинги</div>
        <div class="werating-row  grid grid-col-4 gap-30 center fz20 bold">
            <?php if (get_field('независимые_рейтинги', 'option')): ?>
                <?php while (has_sub_field('независимые_рейтинги', 'option')): ?>
                    <?php include(TEMPLATEPATH . '/inc/rating.php'); ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>

    <?php
    // Полезная информация - если заполнено ACF поле, берем оттуда, иначе последние 4 статьи из рубрики ID 9
    $blog_acf = get_field('полезная_информация');
    if ($blog_acf) {
        $blog_posts = $blog_acf;
    } else {
        $blog_args = array(
            'post_type' => 'post',
            'posts_per_page' => 4,
            'orderby' => 'date',
            'order' => 'DESC',
            'cat' => 9 // Рубрика с ID 9
        );
        $blog_query = new WP_Query($blog_args);
        $blog_posts = $blog_query->posts;
        wp_reset_postdata();
    }
    ?>

    <?php if ($blog_posts) : ?>
        <section class="last-blog mb-90">
            <div class="name-box flex aic gap-10 mb-45">
                <div class="fz40 bold fxg">Полезная информация</div>
                <a href="<?php echo get_category_link(9); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                    Все статьи
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                </a>
            </div>
            <div class="last-blog-slider slider">
                <?php foreach ($blog_posts as $post_item) :
                    setup_postdata($post_item);

                    $args = array(
                        'post_id' => $post_item->ID,
                        'title' => get_the_title($post_item->ID),
                        'excerpt' => get_the_excerpt($post_item->ID),
                        'date' => get_the_date('d.m.Y', $post_item->ID),
                        'image' => get_the_post_thumbnail_url($post_item->ID, 'blog'),
                        'show_button' => true
                    );
                ?>
                    <div class="slide">
                        <?php get_template_part('inc/blog-loop', null, $args); ?>
                    </div>
                <?php
                    wp_reset_postdata();
                endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    // Лицензии из Options page
    $licenses = get_field('лицензии', 'option');
    ?>

    <?php if ($licenses) : ?>
        <section class="document mb-140">
            <div class="name-box flex aic gap-10 mb-45">
                <div class="fz40 bold fxg">Лицензии</div>
            </div>
            <div class="document-row grid grid-col-4 gap-30 img-full">
                <?php foreach ($licenses as $license) : ?>
                    <a href="<?php echo esc_url($license['url']); ?>" data-fancybox="document" class="document-item posr zoom">
                        <img src="<?php echo esc_url($license['sizes']['licenzia']); ?>" alt="<?php echo esc_attr($license['alt']); ?>">
                        <span class="zoom-icon flex aic jcc bg-fff round-full absolute tr">
                            <i data-svg='<?php echo get_template_directory_uri(); ?>/images/zoom2.svg'></i>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php include(TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        jQuery(document).ready(function($) {
            // Обработка клика по кнопке "Читать ещё" с анимацией
            $('.js-show-text-hide').on('click', function(e) {
                e.preventDefault();

                var $button = $(this);
                var $hiddenText = $button.closest('.about-post').find('.text-hide-js');

                // Анимация toggle
                $hiddenText.slideToggle(300, function() {
                    // После завершения анимации меняем текст кнопки
                    if ($(this).is(':visible')) {
                        $button.text('Скрыть');
                        $(this).removeClass('hide');
                    } else {
                        $button.text('Читать ещё');
                        $(this).addClass('hide');
                    }
                });
            });
        });
    });
</script>