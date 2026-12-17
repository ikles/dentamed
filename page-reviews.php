<?php
/* 
Template Name: Отзывы 
*/

get_header();
?>

<div class="wrap">

    <div class="name-box flex aic jcsb gap-10 mb-35">
        <h1 class="fz40 bold">Отзывы о нашей работе</h1>
        <a href="" class="btn btn-boder flex aic jcc fz16 fw600 js-go-form-review">Оставить отзыв</a>
    </div>

    <!-- <section class="werating mb-50">
        <div class="werating-row  grid grid-col-4 gap-30 center fz20 bold">
            <?php // if(get_field('независимые_рейтинги','option')): 
            ?>
            <?php // while(has_sub_field('независимые_рейтинги','option')): 
            ?>
            <?php // include (TEMPLATEPATH . '/inc/rating.php'); 
            ?>
            <?php // endwhile; 
            ?>
            <?php // endif; 
            ?>
        </div>
    </section> -->


    <!-- Видео отзывы -->
    <?php
    $video_reviews = new WP_Query(array(
        'post_type'      => 'reviews',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => 'дата',
        'orderby'        => 'meta_value',
        'order'          => 'DESC',
        'meta_query'     => array(
            array(
                'key'     => 'код_видео',
                'value'   => '',
                'compare' => '!=',
            ),
        ),
    ));

    if ($video_reviews->have_posts()) :
        $review_counter = 1;
    ?>
        <div class="blog-category grid grid-col-4 gap-30 mb-45">
            <?php while ($video_reviews->have_posts()) : $video_reviews->the_post();
                $review_id    = get_the_ID();
                $review_video = get_field('код_видео', $review_id);

                if (empty($review_video)) {
                    continue;
                }

                // Превью видео
                $review_image     = get_field('изображение_видео', $review_id);
                $review_image_url = '';

                if (is_array($review_image) && isset($review_image['ID'])) {
                    $review_thumb = wp_get_attachment_image_src($review_image['ID'], 'blog');
                    if ($review_thumb) {
                        $review_image_url = $review_thumb[0];
                    }
                } elseif (is_numeric($review_image)) {
                    $review_thumb = wp_get_attachment_image_src($review_image, 'blog');
                    if ($review_thumb) {
                        $review_image_url = $review_thumb[0];
                    }
                } elseif (is_string($review_image) && $review_image !== '') {
                    $review_image_url = $review_image;
                }

                $review_title = get_the_title($review_id);
                if (empty($review_title)) {
                    $review_title = get_field('автор', $review_id);
                }
            ?>
                <div class="video-item round-20 oh"
                    style="background: linear-gradient(180deg, rgba(242, 246, 250, 0.00) 28.92%, #F2F6FA 56.17%);">
                    <a href="#popup-videoreview-<?php echo esc_attr($review_counter); ?>" class="thumb img-full posr pic-shadow block js_open_popup">
                        <?php if (!empty($review_image_url)) : ?>
                            <img src="<?php echo esc_url($review_image_url); ?>" alt="<?php echo esc_attr($review_title); ?>">
                        <?php elseif (has_post_thumbnail($review_id)) : ?>
                            <?php echo get_the_post_thumbnail($review_id, 'blog'); ?>
                        <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/upload/thumb-video.jpg" alt="<?php echo esc_attr($review_title); ?>">
                        <?php endif; ?>
                        <span class="play-icon block absolute z-2"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/play2.svg'></i></span>
                    </a>
                    <div class="title fz18 fw600 lh150 pt-15 pb-30 pl-25 pr-25">
                        <a href="#popup-videoreview-<?php echo esc_attr($review_counter); ?>" class="def js_open_popup"><?php echo esc_html($review_title); ?></a>
                    </div>
                </div>

                <div class="popup popup-video fixed z-31 p-40 round-25 tr" id="popup-videoreview-<?php echo esc_attr($review_counter); ?>">
                    <div class="popup-iframe posr w-full oh round-25">
                        <?php echo html_entity_decode($review_video); ?>
                    </div>
                </div>
            <?php
                $review_counter++;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    <?php endif; ?>

    <!-- <div class="fz40 bold mb-35">Отзывы о нашей работе</div> -->
    <!-- Текстовые отзывы -->
    <div class="reviews-category grid grid-col-2 gap-30 mb-45">
        <?php
        // Получаем только текстовые отзывы (без видео)
        $text_reviews_args = array(
            'post_type' => 'reviews',
            'posts_per_page' => -1,
            'meta_key' => 'дата', // Добавляем meta_key для сортировки
            'orderby' => 'meta_value', // Сортируем по значению meta поля
            'order' => 'DESC', // Новые отзывы первыми (от большей даты к меньшей)
            'meta_query' => array(
                array(
                    'key' => 'код_видео',
                    'value' => '',
                    'compare' => '='
                )
            )
        );

        $text_reviews = new WP_Query($text_reviews_args);

        if ($text_reviews->have_posts()) :
            while ($text_reviews->have_posts()) : $text_reviews->the_post();
                get_template_part('inc/review-loop', null, array(
                    'review_id' => get_the_ID(),
                    'show_original_link' => true,
                    'add_popup_bg' => false
                ));
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>Текстовые отзывы отсутствуют</p>';
        endif;
        ?>
    </div>

    <!-- Форма добавления отзыва -->
    <div id="add" class="reviews-add mc bg-blue2 round-25 mb-140" style="max-width: 832px">
        <div class="name fz40 fw600 center mb-25">Оцените и оставьте отзыв</div>
        <?php echo apply_shortcodes('[contact-form-7 id="8e69b92" title="Добавить отзыв"]'); ?>
    </div>

    <?php include(TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $(document).ready(function() {
            $(".js-go-form-review").click(function(e) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: $("#add").offset().top
                }, 500);
            });
            // Используем классы вместо замены SVG
            const $starRow = $('.star-row');
            const $ratingInput = $('.startotal');
            let currentRating = 0;

            // Создаем 5 звезд с двумя версиями SVG
            for (let i = 1; i <= 5; i++) {
                const starHTML = `
      <button type="button" class="star-btn" data-rating="${i}">
        <svg class="filled-star" xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none" style="display:none;">
          <path d="M40.509 15.437C40.2472 14.627 39.5288 14.0517 38.6788 13.9751L27.1337 12.9268L22.5685 2.24143C22.2319 1.45833 21.4653 0.951416 20.6135 0.951416C19.7617 0.951416 18.9951 1.45833 18.6585 2.24326L14.0932 12.9268L2.54631 13.9751C1.6979 14.0536 0.981328 14.627 0.717954 15.437C0.454581 16.2469 0.697812 17.1353 1.33961 17.6953L10.0663 25.3487L7.49303 36.6841C7.30473 37.5176 7.62823 38.3791 8.31977 38.879C8.69149 39.1476 9.12637 39.2843 9.56492 39.2843C9.94304 39.2843 10.3181 39.1824 10.6547 38.981L20.6135 33.029L30.5686 38.981C31.2971 39.4192 32.2153 39.3792 32.9054 38.879C33.5972 38.3776 33.9204 37.5158 33.7321 36.6841L31.1588 25.3487L39.8855 17.6968C40.5273 17.1353 40.7724 16.2484 40.509 15.437Z" fill="#386A96"/>
        </svg>
        <svg class="empty-star" xmlns="http://www.w3.org/2000/svg" width="39" height="40" viewBox="0 0 39 40" fill="none">
          <path d="M9.32668 39.2843C8.8994 39.2843 8.47509 39.1476 8.11296 38.879C7.43841 38.3776 7.1233 37.5158 7.30689 36.6841L9.81586 25.3487L1.30701 17.6953C0.68155 17.1353 0.442615 16.2484 0.699404 15.437C0.956193 14.627 1.65485 14.0536 2.48205 13.9751L13.7403 12.9268L18.1914 2.24326C18.5196 1.45833 19.2671 0.951416 20.0975 0.951416C20.928 0.951416 21.6755 1.45833 22.0037 2.24143L26.4548 12.9268L37.7113 13.9751C38.5402 14.0517 39.2389 14.627 39.4957 15.437C39.7525 16.2469 39.515 17.1353 38.8896 17.6953L30.3807 25.3472L32.8897 36.6823C33.0736 37.5158 32.7582 38.3776 32.0839 38.8775C31.4111 39.3774 30.514 39.4158 29.8055 38.9791L20.0975 33.029L10.3895 38.9825C10.0613 39.1824 9.69565 39.2843 9.32668 39.2843ZM20.0975 30.4657C20.4665 30.4657 20.8319 30.5673 21.1604 30.7672L30.3224 36.3875L27.9545 25.6887C27.7854 24.9272 28.0375 24.1322 28.6112 23.6171L36.6454 16.3903L26.0159 15.4003C25.2506 15.3286 24.5924 14.8351 24.2934 14.1118L20.0975 4.0298L15.8967 14.1134C15.6009 14.8318 14.9427 15.3253 14.1792 15.397L3.54819 16.387L11.5821 23.6137C12.1576 24.1304 12.4093 24.9239 12.2388 25.6872L9.8727 36.3857L19.0347 30.7672C19.3629 30.5673 19.7286 30.4657 20.0975 30.4657ZM13.6543 13.1334C13.6543 13.1334 13.6543 13.1353 13.6525 13.1368L13.6543 13.1334ZM26.5375 13.1285L26.5393 13.1319C26.5393 13.1301 26.5393 13.1301 26.5375 13.1285Z" fill="#23272B"/>
        </svg>
      </button>
    `;
                $starRow.append(starHTML);
            }

            // Обработчики
            $starRow.on('click', '.star-btn', function() {
                currentRating = $(this).data('rating');
                updateStars();
                $ratingInput.val(currentRating);
                console.log('Рейтинг сохранен:', currentRating);
            });

            $starRow.on('mouseenter', '.star-btn', function() {
                const hoverRating = $(this).data('rating');
                showStars(hoverRating);
            });

            $starRow.on('mouseleave', '.star-btn', function() {
                showStars(currentRating);
            });

            function updateStars() {
                showStars(currentRating);
            }

            function showStars(rating) {
                $('.star-btn').each(function(index) {
                    const starNumber = index + 1;
                    const $star = $(this);
                    const $filled = $star.find('.filled-star');
                    const $empty = $star.find('.empty-star');

                    if (starNumber <= rating) {
                        $filled.show();
                        $empty.hide();
                        $star.addClass('active');
                    } else {
                        $filled.hide();
                        $empty.show();
                        $star.removeClass('active');
                    }
                });
            }

            // Инициализация
            updateStars();
        });
    });
</script>