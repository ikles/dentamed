<?php
/**
 * Карточка отзыва
 * 
 * @param int $review_id ID отзыва
 * @param bool $show_original_link Показывать ли ссылку на оригинал
 * @param int $video_counter Счетчик для видео попапов
 * @param bool $add_popup_bg Добавлять ли фон для попапа
 */
$review_id = isset($args['review_id']) ? $args['review_id'] : get_the_ID();
$show_original_link = isset($args['show_original_link']) ? $args['show_original_link'] : true;
$video_counter = isset($args['video_counter']) ? $args['video_counter'] : 1;
$add_popup_bg = isset($args['add_popup_bg']) ? $args['add_popup_bg'] : false;
$excerpt_length = isset($args['excerpt_length']) ? $args['excerpt_length'] : 250; // Добавляем параметр для длины текста

// Получаем данные
$author = get_field('автор', $review_id);
$rating = get_field('рейтинг', $review_id);
$review_source = get_field('est', $review_id); // Источник отзыва
$review_service = get_field('выберите_услугу', $review_id);
$review_date = get_field('дата', $review_id);
$video_code = get_field('код_видео', $review_id);
$video_image = get_field('изображение_видео', $review_id);

// Проверяем, является ли это видео-отзывом
$is_video_review = !empty($video_code);

// Получаем объект поста
$review_post = get_post($review_id);

// Если есть изображение видео
$video_image_url = '';
if ($video_image && $is_video_review) {
    if (is_array($video_image) && isset($video_image['ID'])) {
        $video_thumb = wp_get_attachment_image_src($video_image['ID'], 'about');
        if ($video_thumb) {
            $video_image_url = $video_thumb[0];
        }
    } elseif (is_numeric($video_image)) {
        $video_thumb = wp_get_attachment_image_src($video_image, 'about');
        if ($video_thumb) {
            $video_image_url = $video_thumb[0];
        }
    } elseif (is_string($video_image)) {
        $video_image_url = $video_image;
    }
}

// Определяем иконки для разных источников
$source_icons = [
    'yandex' => 'https://dentamed-sochi.ru/wp-content/uploads/2025/12/yandex.svg',
    'prodoctor' => 'https://dentamed-sochi.ru/wp-content/uploads/2025/12/prodoctor.svg',
    '2gis' => 'https://dentamed-sochi.ru/wp-content/uploads/2025/12/2gis.svg',
    'zoon' => 'https://dentamed-sochi.ru/wp-content/uploads/2025/12/zoon.svg'
];

// Определяем названия источников для отображения
$source_names = [
];

// Получаем данные для текущего источника
$source_icon = isset($source_icons[$review_source]) ? $source_icons[$review_source] : '';
$source_name = isset($source_names[$review_source]) ? $source_names[$review_source] : '';

// ПРОСТАЯ ПРОВЕРКА: если есть video_code - это видео отзыв
if ($is_video_review) {
    // ВИДЕО ОТЗЫВ
?>
<div class="reviews-video img-full" id="review-<?php echo esc_attr($review_id); ?>">
    <a href="#video-<?php echo esc_attr($video_counter); ?>" class="block oh round-25 video-popup posr pointer js_open_popup">
        <?php if (!empty($video_image_url)) : ?>
            <img src="<?php echo esc_url($video_image_url); ?>" alt="Видео отзыв">
        <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/images/upload/thumb-video.jpg" alt="Видео отзыв">
        <?php endif; ?>
        <span class="video-button block absolute w-full h-full start z-2"></span>
    </a>
    
    <!-- Попап видео -->
    <div class="popup fixed z-21 tr bg-blue2 round-25 bg-fff round-30" id="video-<?php echo esc_attr($video_counter); ?>">
        <div class="popup-iframe posr w-full oh round-25">
            <?php echo $video_code; // Просто выводим iframe код ?>
        </div>
    </div>
</div>

<?php } else { 
    // ТЕКСТОВЫЙ ОТЗЫВ
?>
<div class="reviews-item bg-blue2 round-25 p-30 h-full flex vert" id="review-<?php echo esc_attr($review_id); ?>">
    <div class="title fz16 mb-15">
        <?php if ($author) : ?>
        <span class="fw600"><?php echo esc_html($author); ?> про</span>
        <?php endif; ?>
        <?php if ($review_service && !empty($review_service)) : 
            $service = $review_service[0];
        ?>
        <a href="<?php echo get_permalink($service->ID); ?>" class="blue under"><?php echo esc_html($service->post_title); ?></a>
        <?php endif; ?>
    </div>
    <div class="rating-row flex fxww aic gap-10 mb-35">
        <?php if ($rating) : ?>
        <div class="rating-star flex gap-4">
            <?php for ($i = 1; $i <= 5; $i++) : ?>
                <?php if ($i <= $rating) : ?>
                <img src="<?php echo get_template_directory_uri(); ?>/images/star.svg" alt="Звезда">
                <?php else : ?>
                <img src="<?php echo get_template_directory_uri(); ?>/images/star-empty.svg" alt="Пустая звезда">
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php if ($review_date) : ?>
        <div class="fz14 gray85"><?php echo esc_html($review_date); ?></div>
        <?php endif; ?>
    </div>
    
    <div class="txt fz16 lh160 fxg">
        <?php 
        // Выводим контент с ограничением по длине
        if ($review_post) {
            $content = apply_filters('the_content', $review_post->post_content);

            // Проверяем, находимся ли на странице "Все отзывы" (ID 326)
            $all_reviews_page_id = 326;
            $is_all_reviews_page = (is_page($all_reviews_page_id) || get_the_ID() == $all_reviews_page_id);

            if ($is_all_reviews_page) {
                // На странице всех отзывов - выводим полный текст
                echo $content;
            } else {
                // Не на странице всех отзывов - обрезаем текст
                $stripped_content = wp_strip_all_tags($content);
                $content_length = mb_strlen($stripped_content, 'UTF-8');

                if ($content_length > $excerpt_length) {
                    // Обрезаем текст до нужной длины, не разрывая слова
                    $excerpt = mb_substr($stripped_content, 0, $excerpt_length, 'UTF-8');
                    $last_space = mb_strrpos($excerpt, ' ', 0, 'UTF-8');

                    if ($last_space > 0) {
                        $excerpt = mb_substr($excerpt, 0, $last_space, 'UTF-8');
                    }

                    echo '<div class="review-excerpt">' . esc_html($excerpt) . '...</div>';

                    // Формируем ссылку на страницу всех отзывов с якорем
                    $all_reviews_page_url = get_permalink($all_reviews_page_id);
                    $review_link = $all_reviews_page_url . '#review-' . $review_id;

                    echo '<div class="read-more-link mt-10">';
                    echo '<a href="' . esc_url($review_link) . '" class="blue under fz14">Читать далее</a>';
                    echo '</div>';
                } else {
                    // Если текст короткий, выводим полностью
                    echo $content;
                }
            }
        }
        ?>
    </div>
    
    <?php if ($show_original_link && $review_source && $source_icon) : ?>
    <div class="est flex fz14 lh150 pt-15 mt-20 aic gap-10" style="border-top: 1px solid #DBDFE2;">
        <?php if(get_field('est_link')){ ?>
        <a target="_blank" rel="nofollow noopener" href="<?php the_field('est_link'); ?>"><img src="<?php echo esc_url($source_icon); ?>" alt="<?php echo esc_attr($source_name); ?>"  height="20"></a>
            <?php echo esc_html($source_name); ?>
        <?php } else { ?>
        <img src="<?php echo esc_url($source_icon); ?>" alt="<?php echo esc_attr($source_name); ?>"  height="20">
        <?php } ?>
    </div>
    <?php endif; ?>
</div>
<?php } ?>