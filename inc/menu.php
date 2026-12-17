<?php
// Функция для вывода меню родительской услуги с дочерними
function display_service_menu($parent_id, $parent_title = '') {
    // Получаем родительскую услугу
    $parent_post = get_post($parent_id);
    
    // Проверяем, что запись существует и правильного типа
    if (!$parent_post || $parent_post->post_type != 'services') {
        return;
    }
    
    // Если не передали заголовок, берем из записи
    $title = !empty($parent_title) ? $parent_title : $parent_post->post_title;
    
    // Получаем дочерние услуги
    $child_posts = get_posts(array(
        'post_type' => 'services',          // Кастомный тип записи
        'post_parent' => $parent_id,        // ID родительской записи
        'numberposts' => -1,                // Все записи
        'orderby' => 'menu_order',          // По порядку меню
        'order' => 'ASC',                   // По возрастанию
        'post_status' => 'publish'          // Только опубликованные
    ));
    ?>
    
    <div class="menu-service-item fz14 lh130">
        <ul class="grid gap-15">
            <li class="block lvl-1">
                <a href="<?php echo get_permalink($parent_id); ?>">
                    <?php echo esc_html($title); ?>
                </a>
            </li>
            
            <?php if ($child_posts) : ?>
                <?php foreach ($child_posts as $child) : ?>
                    <li class="block">
                        <a href="<?php echo get_permalink($child->ID); ?>">
                            <?php echo esc_html($child->post_title); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
    
    <?php
}
?>


<?php 
// Для остальных секций
display_service_menu(10, 'Лечение зубов');
display_service_menu(193, 'Имплантация зубов'); 
display_service_menu(195, 'Протезирование зубов');
display_service_menu(194, 'Виниры');
display_service_menu(200, 'Профессиональная чистка зубов');
display_service_menu(198, 'Хирургическая стоматология');
?>

<div class="menu-service-item fz14 lh130">
    <ul class="grid gap-15">
        <li class="block lvl-1"><a href="<?php print get_page_link(197); ?>">Исправление прикуса</a></li>
        <li class="block lvl-1"><a href="<?php print get_page_link(199); ?>">Отбеливание зубов</a></li>
        <li class="block lvl-1"><a href="<?php print get_page_link(201); ?>">Реставрация зубов</a></li>
    </ul>
</div>
<div class="menu-service-item fz14 lh130">
    <ul class="grid gap-15">
        <li class="block lvl-1"><a href="<?php print get_page_link(202); ?>">Диагностика</a></li>
        <li class="block lvl-1"><a href="<?php print get_page_link(203); ?>">Гнатология</a></li>
    </ul>
</div>