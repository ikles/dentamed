<?php
/**
 * Карточка врача
 * 
 * @param int $doctor_id ID врача
 * @param string $size Размер изображения (по умолчанию 'doctor')
 */
$doctor_id = isset($args['doctor_id']) ? $args['doctor_id'] : get_the_ID();
$size = isset($args['size']) ? $args['size'] : 'doctor';
$show_buttons = isset($args['show_buttons']) ? $args['show_buttons'] : true;

// Получаем данные
$doctor_image_url = get_the_post_thumbnail_url($doctor_id, $size);
$position = get_field('должность', $doctor_id);
$experience = get_field('стаж_работы', $doctor_id);
$price = get_field('цена_приема', $doctor_id);

// Получаем ID вложения (картинки)
$attachment_id = get_post_thumbnail_id($doctor_id);

// Получаем метаданные картинки из медиабиблиотеки
$image_alt = '';
$image_title = '';

if ($attachment_id) {
    // Получаем alt текст
    $image_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
    
    // Получаем title картинки
    $attachment = get_post($attachment_id);
    if ($attachment) {
        $image_title = $attachment->post_title;
    }
}

// Если alt не заполнен, используем заголовок поста как fallback
if (empty($image_alt)) {
    $image_alt = get_the_title($doctor_id);
}

// Если title картинки не заполнен, тоже используем заголовок поста
if (empty($image_title)) {
    $image_title = get_the_title($doctor_id);
}

// Создаем уникальный ID для попапа
$popup_id = 'video-popup-vizitka-' . $doctor_id;
?>

<div class="staff-item fz16 fw500  flex vert h-full">
    <div class="top posr mb-15 fxg">
        <?php if(get_field('видео_визитка', $doctor_id)){ ?>
            <div class="has-video-vizitka posr">
                <span class="play-icon block absolute z-5">
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/play2.svg'></i>
                </span>
                <a href="#<?php echo $popup_id; ?>" class="pic img-full block js_open_popup posr z-4 mb-15">
                    <img src="<?php echo esc_url($doctor_image_url); ?>" 
                         alt="<?php echo esc_attr($image_alt); ?>" 
                         title="<?php echo esc_attr($image_title); ?>">
                </a>
                <?php $video_posts = get_field('видео_визитка', $doctor_id);
                 if( $video_posts ): ?>
                <?php foreach( $video_posts as $post ):  setup_postdata($post); ?>
                <div class="popup popup-video fixed z-31 p-40 round-25 tr" id="<?php echo $popup_id; ?>">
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
        <?php } else { ?>
            <?php if ($doctor_image_url) : ?>
            <div class="pic img-full mb-15">
                <img src="<?php echo esc_url($doctor_image_url); ?>" 
                     alt="<?php echo esc_attr($image_alt); ?>" 
                     title="<?php echo esc_attr($image_title); ?>">
            </div>
            <?php endif; ?>
        <?php } ?>
        <div class="title fz24 fw600 lh150 mb-2"><?php echo esc_html(get_the_title($doctor_id)); ?></div>
        <?php if ($position) : ?>
        <div class="dolg gray85 mb-8"><?php echo esc_html($position); ?></div>
        <?php endif; ?>
        <?php if ($experience) : ?>
        <div class="stag mb-5">Стаж работы: <span class="bold"><?php echo esc_html($experience); ?></span></div>
        <?php endif; ?>
        <?php if ($price) : ?>
        <div class="price">Цена приема: <?php echo esc_html($price); ?></div>
        <?php endif; ?>
        <a href="<?php echo get_permalink($doctor_id); ?>" class="block absolute start w-full h-full z-2" title="<?php echo esc_attr($image_title); ?>"></a>
    </div>
    <?php if ($show_buttons) : ?>
    <div class="staff-button flex aic gap-15">
        <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 js_open_popup" data-titlecheng="Записаться к доктору <?php echo esc_html(get_the_title($doctor_id)); ?>" data-name="К доктору <?php echo esc_html(get_the_title($doctor_id)); ?>" title="Открыть форму записи">Записаться</a>
        <a href="<?php echo get_permalink($doctor_id); ?>" class="btn btn-boder flex aic jcc fz16 fw600" title="Посмотреть карточку <?php the_title(); ?>">Подробнее</a>
    </div>
    <?php endif; ?>
</div>