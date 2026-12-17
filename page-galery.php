<?php /* Template Name: Фотогалеря */ get_header(); ?>
<div class="wrap">
    <h1 class="fz40 bold mb-35"><?php the_title(); ?></h1>
    
    <div class="mb-140">
        <?php
        // Получаем массив изображений из ACF поля галереи
        $gallery_images = get_field('фотогалерея'); // Замените 'галерея' на имя вашего поля
        
        if ($gallery_images):
            // Разбиваем массив на группы по 5 изображений
            $chunks = array_chunk($gallery_images, 5);
            $group_count = 0;
            
            foreach ($chunks as $chunk):
                $group_count++;
                // Определяем, в какой группе большая картинка слева или справа
                $is_right_large = ($group_count % 2 == 0); // Четные группы имеют большую справа
                $group_class = $is_right_large ? 'right-large' : '';
                ?>
                
                <div class="photo-grid grid flex_992 fxww <?php echo $group_class; ?>">
                    <?php
                    $image_count = 0;
                    foreach ($chunk as $image):
                        $image_count++;
                        $is_large = false;
                        
                        // Определяем, какое изображение будет большим
                        if (!$is_right_large && $image_count == 1) {
                            // В нечетных группах большое изображение - первое
                            $is_large = true;
                        } elseif ($is_right_large && $image_count == 5) {
                            // В четных группах большое изображение - последнее
                            $is_large = true;
                        }
                        
                        // Получаем URL изображений
                        $large_url = $image['sizes']['large']; // Используем размер large для Fancybox
                        $thumb_url = $image['sizes']['galery3']; // Миниатюра по размеру about
                        $alt_text = $image['alt'];
                        $titleimg = $image['title'];
                        
                        // Если размер large не существует, используем полный размер как fallback
                        if (empty($large_url)) {
                            $large_url = $image['url'];
                        }
                        ?>
                        
                        <div class="photo <?php echo $is_large ? 'large' : ''; ?>">
                            <a href="<?php echo esc_url($large_url); ?>" 
                               data-fancybox="images" 
                               class="block zoom oh posr h-full">
                                <img src="<?php echo esc_url($thumb_url); ?>" 
                                      alt="<?php echo esc_attr($alt_text); ?>" title="<?php echo esc_attr($titleimg); ?>">
                                <span class="zoom-icon flex aic jcc bg-fff round-full absolute tr">
                                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/zoom2.svg'></i>
                                </span>
                            </a>
                        </div>
                        
                    <?php endforeach; ?>
                </div>
                
            <?php endforeach; ?>
        <?php else: ?>
            <p>Изображения в галерее отсутствуют.</p>
        <?php endif; ?>
    </div>
        
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>