<?php
/**
 * Карточка акции
 * 
 * @param int $sale_id ID акции
 * @param string $size Размер изображения (по умолчанию 'sale')
 */
$sale_id = isset($args['sale_id']) ? $args['sale_id'] : get_the_ID();
$size = isset($args['size']) ? $args['size'] : 'sale';
$show_content = isset($args['show_content']) ? $args['show_content'] : true;

// Получаем данные
$sale_date = get_field('акция_действует_до', $sale_id);
$sale_image_id = get_post_thumbnail_id($sale_id);
?>

<div class="sale-item oh round-25 bg-blue2 h-full flex vert">
    <?php if ($sale_image_id) : 
        // Получаем данные изображения
        $image_src = wp_get_attachment_image_src($sale_image_id, $size);
        $image_alt = get_post_meta($sale_image_id, '_wp_attachment_image_alt', true);
        $image_title = get_the_title($sale_image_id);
        
        // Если alt пустой, используем заголовок записи как fallback
        if (empty($image_alt)) {
            $image_alt = get_the_title($sale_id);
        }
    ?>
    <a href="<?php the_permalink(); ?>" class="pic pic-shadow img-full posr block" title="Подробности о <?php echo esc_attr(get_the_title($sale_id)); ?>">
        <img src="<?php echo esc_url($image_src[0]); ?>" 
             alt="<?php echo esc_attr($image_alt); ?>"
             title="<?php echo esc_attr($image_title); ?>"
             width="<?php echo esc_attr($image_src[1]); ?>"
             height="<?php echo esc_attr($image_src[2]); ?>">
    </a>
    <?php endif; ?>
    <div class="info p-30 fxg flex vert gap-10">
        <?php if ($sale_date) : ?>
        <div class="date flex fz15 fw600 gray85 mb-10">
            <div class="bg-fff round-60">Заканчивается <?php echo esc_html($sale_date); ?></div>
        </div>
        <?php endif; ?>
        <div class="fxg">
        <div class="title fz24 fw600 lh150">
            <a class="def" href="<?php echo get_permalink($sale_id); ?>">
                <?php echo esc_html(get_the_title($sale_id)); ?>
            </a>
        </div>
        <?php if(get_field('короткое_описание')){ ?>
        <div class="txt fz16 mt-10"><?php echo wp_kses_post(get_field('короткое_описание')); ?></div>
        <?php } ?>
        </div>
        <div class="button-row flex fxww gap-25">
            <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 js_open_popup" 
               data-titlecheng="Записаться на акцию" 
               data-name="Записаться на акцию <?php echo esc_attr(get_the_title($sale_id)); ?>" 
               title="Открыть форму записи на акцию: <?php echo esc_attr(get_the_title($sale_id)); ?>">Записаться</a>
            <a href="<?php echo get_permalink($sale_id); ?>" 
               class="btn btn-boder flex aic jcc fz16 fw600" 
               title="Подробности об акции: <?php echo esc_attr(get_the_title($sale_id)); ?>">Подробнее</a>
        </div>
    </div>
</div>