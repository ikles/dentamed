<?php
/**
 * Карточка работы (портфолио)
 * 
 * @param int $work_id ID работы
 * @param string $size Размер изображения (по умолчанию 'work')
 * @param bool $show_content Показывать ли контент
 */
$work_id = isset($args['work_id']) ? $args['work_id'] : get_the_ID();
$size = isset($args['size']) ? $args['size'] : 'work';
$show_content = isset($args['show_content']) ? $args['show_content'] : true;

// Получаем данные
$photo_do = get_field('фото_до', $work_id);
$photo_posle = get_field('фото_после', $work_id);
$srok_lechenie = get_field('срок_лечение', $work_id);
?>
<div class="work-item oh round-25 flex vert h-full">
    <?php if ($photo_do || $photo_posle) : ?>
    <div class="images posr oh">
        <div class="splitpic splitpic-horizontal" data-orientation="horizontal">
            <div class="splitpic-images" data-start-percent="0">
                <?php if ($photo_posle) : ?>
                <div class="splitpic-image splitpic-right-image">
                    <div>
                        <img src="<?php echo esc_url($photo_posle['sizes'][$size]); ?>" 
                             alt="<?php echo esc_attr($photo_posle['alt']); ?>"
                             title="<?php echo esc_attr($photo_posle['title']); ?>">
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($photo_do) : ?>
                <div class="splitpic-image splitpic-left-image">
                    <div>
                        <img src="<?php echo esc_url($photo_do['sizes'][$size]); ?>" 
                             alt="<?php echo esc_attr($photo_do['alt']); ?>"
                             title="<?php echo esc_attr($photo_do['title']); ?>">
                    </div>
                </div>
                <?php endif; ?>
                <div class="splitpic-bar"></div>
                <div class="splitpic-info absolute h-full z-3"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="info fxg  flex vert ais bg-blue2">
        <?php if ($srok_lechenie) : ?>
        <div class="time dif aic gap-10 fz15 fw600 gray85 bg-fff round-60 mb-15">
            <img src="<?php echo get_template_directory_uri(); ?>/images/clock.svg" alt="Часы">Срок лечения: <?php echo esc_html($srok_lechenie); ?>
        </div>
        <?php endif; ?>
        <div class="title fz18 fw600 def lh160 mb-35 fxg">
            <a href="<?php echo get_permalink($work_id); ?>" class="def"><?php echo esc_html(get_the_title($work_id)); ?></a>
        </div>
        <?php if ($show_content) : ?>
        <div class="txt fz16 lh160 mb-20" style="display: none;">
            <!--?php echo wp_trim_words(get_the_content(), 30, '...'); ?-->
        </div>
        <?php endif; ?>
        <div class="more flex">
            <a href="<?php echo get_permalink($work_id); ?>" class="btn btn-boder flex aic jcc fz16 fw600">Подробнее</a>
        </div>
    </div>
</div>