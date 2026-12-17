<?php
/**
 * Blog Loop Template
 * 
 * @param array $args {
 *     @type int    $post_id     ID поста
 *     @type string $title       Заголовок
 *     @type string $excerpt     Краткое описание
 *     @type string $date        Дата
 *     @type string $image       URL изображения
 *     @type bool   $show_button Показывать кнопку
 * }
 */
?>

<?php
// Сохраняем глобальный пост
global $post;
$temp_post = $post;

// Устанавливаем текущий пост
$post_id = $args['post_id'] ?? get_the_ID();
$post = get_post($post_id);
setup_postdata($post);
?>

<div class="last-blog-item bg-blue2 oh round-25 posr h-full flex vert">
    <a href="<?php the_permalink(); ?>" class="absolute start w-full h-full z-2"></a>
    
    <div class="thumb img-full posr pic-shadow">
        <a href="<?php the_permalink(); ?>" class="flex aic gap-10 bg-fff round-60">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('blog'); ?>
            <?php else : ?>
                <img src="<?php echo $args['image'] ?? ''; ?>" alt="<?php the_title(); ?>">
            <?php endif; ?>
        </a>
    </div>
    
    <div class="info p-30 fxg flex vert">
        <div class="date-post flex fz16 fw500 gray85 mb-17">
            <div class="flex aic gap-10 bg-fff round-60">
                <img src="<?php echo get_template_directory_uri(); ?>/images/calendar.svg" alt="">
                <?php echo $args['date'] ?? get_the_date('j F Y'); ?>
            </div>
        </div>
        
        <div class="title fz24 fw600 lh150 mb-20">
            <a href="<?php the_permalink(); ?>" class="def"><?php the_title(); ?></a>
        </div>
        
        <div class="txt fz16 fw500 lh160 fxg mb-35">
            <?php 
            if (!empty($args['excerpt'])) {
                // Используем переданное краткое описание
                echo do_excerpt($args['excerpt'], 20);
            } else {
                // Или генерируем из контента
                echo do_excerpt(get_the_excerpt(), 20);
            }
            ?>
        </div>
        
        <?php if ($args['show_button'] ?? true) : ?>
        <div class="more flex">
            <a href="<?php the_permalink(); ?>" class="btn btn-boder flex aic jcc fz16 fw600">
                Читать подробнее
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Восстанавливаем глобальный пост
$post = $temp_post;
wp_reset_postdata();
?>