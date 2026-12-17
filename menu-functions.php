<?php
/**
 * Функции меню услуг БЕЗ КЭШИРОВАНИЯ
 */

/**
 * Проверка существования опубликованной страницы
 */
function service_is_published($id) {
    $post = get_post($id);
    return ($post && $post->post_status === 'publish');
}

/**
 * Скрыта ли страница в меню через ACF поле hide_in_menu
 */
function service_is_hidden_in_menu($id) {
    if (!function_exists('get_field')) {
        return false;
    }

    return (bool) get_field('hide_in_menu', $id);
}

/**
 * Можно ли выводить страницу в меню
 */
function service_is_visible_in_menu($id) {
    return service_is_published($id) && !service_is_hidden_in_menu($id);
}

/**
 * Получить дочерние страницы услуги, исключая скрытые в меню
 */
function get_service_children($parent_id, $numberposts = -1) {
    $posts = get_posts(array(
        'post_type'   => 'services',
        'post_parent' => $parent_id,
        'numberposts' => $numberposts,
        'orderby'     => 'menu_order',
        'order'       => 'ASC',
        'post_status' => 'publish'
    ));

    if (empty($posts)) {
        return array();
    }

    $visible_posts = array();

    foreach ($posts as $post) {
        if (service_is_visible_in_menu($post->ID)) {
            $visible_posts[] = $post;
        }
    }

    return $visible_posts;
}

/**
 * Рендер одной колонки меню услуг в шапке
 */
function render_header_services_column($services, $hide_children_for = array()) {
    echo '<div class="menu-service-item fz14 lh130">';
    echo '<ul class="grid gap-15">';

    foreach ($services as $id => $title) {
        if (!service_is_visible_in_menu($id)) {
            continue;
        }

        echo '<li class="block lvl-1">';
        echo '<a href="' . get_permalink($id) . '">' . esc_html($title) . '</a>';
        echo '</li>';

        if (!in_array((int) $id, $hide_children_for, true)) {
            $child_posts = get_service_children($id);

            foreach ($child_posts as $child) {
                echo '<li class="block">';
                echo '<a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a>';
                echo '</li>';
            }
        }
    }

    echo '</ul>';
    echo '</div>';
}

// Функция для меню в шапке
function display_header_services_menu() {
    $column_1 = array(
        975 => 'Консультация стоматолога',
        194 => 'Виниры',
        202 => 'Диагностика',
        203 => 'Гнатология',
        474 => 'Спортивные капы'
    );

    $column_2 = array(
        10  => 'Лечение зубов',
        197 => 'Исправление прикуса',
        200 => 'Профессиональная чистка зубов'
    );

    $column_3 = array(
        193 => 'Имплантация зубов',
        198 => 'Хирургическая стоматология'
    );

    $column_4 = array(
        195 => 'Протезирование зубов',
        199 => 'Отбеливание зубов',
        201 => 'Реставрация зубов'
    );

    $hide_children_for = array(202, 203, 474, 199, 201);

    render_header_services_column($column_1, $hide_children_for);
    render_header_services_column($column_2, $hide_children_for);
    render_header_services_column($column_3, $hide_children_for);
    render_header_services_column($column_4, $hide_children_for);
}

// Функция для меню в футере
function display_footer_services_menu() {
    // Консультация как первый пункт
    $consultation = array(
        975 => 'Консультация стоматолога'
    );

    // Главные услуги
    $main_services = array(
        10  => 'Лечение зубов',
        193 => 'Имплантация зубов',
        195 => 'Протезирование зубов',
        194 => 'Виниры',
        200 => 'Профессиональная чистка зубов',
        198 => 'Хирургическая стоматология',
        197 => 'Исправление прикуса'
    );

    // Дополнительные услуги
    $additional_services = array(
        199 => 'Отбеливание зубов',
        201 => 'Реставрация зубов',
        202 => 'Диагностика',
        203 => 'Гнатология',
        474 => 'Спортивные капы'
    );

    echo '<ul>';

    // Консультация - первый пункт с дочерними элементами
    foreach ($consultation as $id => $title) {
        if (!service_is_visible_in_menu($id)) {
            continue;
        }

        $child_posts = get_service_children($id, 6);
        $has_children = !empty($child_posts);

        echo '<li' . ($has_children ? ' class="menu-item-has-children"' : '') . '>';
        echo '<a href="' . get_permalink($id) . '">' . esc_html($title) . '</a>';

        if ($has_children) {
            echo '<ul>';
            echo '<li><a href="' . get_permalink($id) . '">' . esc_html($title) . '</a></li>';
            foreach ($child_posts as $child) {
                echo '<li><a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a></li>';
            }
            echo '</ul>';
        }

        echo '</li>';
    }

    // Главные услуги
    foreach ($main_services as $id => $title) {
        if (!service_is_visible_in_menu($id)) {
            continue;
        }

        $child_posts = get_service_children($id, 6);
        $has_children = !empty($child_posts);

        echo '<li' . ($has_children ? ' class="menu-item-has-children"' : '') . '>';
        echo '<a href="' . get_permalink($id) . '">' . esc_html($title) . '</a>';

        if ($has_children) {
            echo '<ul>';
            echo '<li><a href="' . get_permalink($id) . '">' . esc_html($title) . '</a></li>';
            foreach ($child_posts as $child) {
                echo '<li><a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a></li>';
            }
            echo '</ul>';
        }

        echo '</li>';
    }

    // Дополнительные услуги
    foreach ($additional_services as $id => $title) {
        if (!service_is_visible_in_menu($id)) {
            continue;
        }

        echo '<li>';
        echo '<a href="' . get_permalink($id) . '">' . esc_html($title) . '</a>';
        echo '</li>';
    }

    echo '</ul>';
}

// Функция для мобильного меню
function display_mobile_services_menu() {
    $ortho_id = 197; // Исправление прикуса

    // Все услуги верхнего уровня в нужном порядке
    // ВАЖНО: 197 отдельно не выводим, потому что он должен идти внутри "Лечение зубов"
    $all_services = array(
        10  => 'Лечение зубов',
        193 => 'Имплантация зубов',
        195 => 'Протезирование зубов',
        194 => 'Виниры',
        200 => 'Профессиональная чистка зубов',
        198 => 'Хирургическая стоматология',
        199 => 'Отбеливание зубов',
        201 => 'Реставрация зубов',
        202 => 'Диагностика',
        203 => 'Гнатология',
        474 => 'Спортивные капы'
    );

    $existing_services = array();
    foreach ($all_services as $id => $title) {
        if (service_is_visible_in_menu($id)) {
            $existing_services[$id] = $title;
        }
    }

    if (empty($existing_services)) {
        return;
    }

    foreach ($existing_services as $id => $title) {
        $child_posts = get_service_children($id);
        $has_children = !empty($child_posts);

        // Для "Лечение зубов" проверяем ещё и наличие "Исправление прикуса"
        if ((int) $id === 10 && service_is_visible_in_menu($ortho_id)) {
            $has_children = true;
        }

        echo '<li class="' . ($has_children ? 'menu-item-has-children' : '') . '">';
        echo '<a href="' . get_permalink($id) . '">' . esc_html($title) . '</a>';

        if ($has_children) {
            echo '<ul>';

            // Обычные дочерние страницы раздела
            foreach ($child_posts as $child) {
                echo '<li><a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a></li>';
            }

            // Внутрь "Лечение зубов" добавляем "Исправление прикуса" + его дочерние
            if ((int) $id === 10 && service_is_visible_in_menu($ortho_id)) {
                $ortho_post = get_post($ortho_id);
                $ortho_children = get_service_children($ortho_id);
                $ortho_has_children = !empty($ortho_children);

                echo '<li class="' . ($ortho_has_children ? 'menu-item-has-children' : '') . '">';
                echo '<a href="' . get_permalink($ortho_id) . '">' . esc_html($ortho_post->post_title) . '</a>';

                if ($ortho_has_children) {
                    echo '<ul>';
                    foreach ($ortho_children as $child) {
                        echo '<li><a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a></li>';
                    }
                    echo '</ul>';
                }

                echo '</li>';
            }

            echo '</ul>';
        }

        echo '</li>';
    }
}

// Альтернативная версия мобильного меню - через прямое получение из БД
function display_mobile_services_menu_simple() {
    global $wpdb;

    $ortho_id = 197; // Исправление прикуса

    // Получаем все услуги верхнего уровня
    // ВАЖНО: 197 исключаем из отдельного вывода, так как он должен быть внутри "Лечение зубов"
    $services = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_title
        FROM {$wpdb->posts}
        WHERE post_type = %s
          AND post_status = 'publish'
          AND post_parent = 0
          AND ID != %d
        ORDER BY
            CASE
                WHEN ID = 10 THEN 1
                WHEN ID = 193 THEN 2
                WHEN ID = 195 THEN 3
                WHEN ID = 194 THEN 4
                WHEN ID = 200 THEN 5
                WHEN ID = 198 THEN 6
                WHEN ID = 199 THEN 7
                WHEN ID = 201 THEN 8
                WHEN ID = 202 THEN 9
                WHEN ID = 203 THEN 10
                WHEN ID = 474 THEN 11
                ELSE 99
            END,
            menu_order ASC
    ", 'services', $ortho_id));

    if (empty($services)) {
        return;
    }

    $visible_services = array();
    foreach ($services as $service) {
        if (service_is_visible_in_menu($service->ID)) {
            $visible_services[] = $service;
        }
    }

    if (empty($visible_services)) {
        return;
    }

    foreach ($visible_services as $service) {
        $children = $wpdb->get_results($wpdb->prepare("
            SELECT ID, post_title
            FROM {$wpdb->posts}
            WHERE post_type = %s
              AND post_status = 'publish'
              AND post_parent = %d
            ORDER BY menu_order ASC
        ", 'services', $service->ID));

        $visible_children = array();
        foreach ($children as $child) {
            if (service_is_visible_in_menu($child->ID)) {
                $visible_children[] = $child;
            }
        }

        $has_children = !empty($visible_children);

        // Для "Лечение зубов" учитываем ещё и "Исправление прикуса"
        if ((int) $service->ID === 10 && service_is_visible_in_menu($ortho_id)) {
            $has_children = true;
        }

        echo '<li class="' . ($has_children ? 'menu-item-has-children' : '') . '">';
        echo '<a href="' . get_permalink($service->ID) . '">' . esc_html($service->post_title) . '</a>';

        if ($has_children) {
            echo '<ul>';

            foreach ($visible_children as $child) {
                echo '<li><a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a></li>';
            }

            // Добавляем "Исправление прикуса" внутрь "Лечение зубов"
            if ((int) $service->ID === 10 && service_is_visible_in_menu($ortho_id)) {
                $ortho_post = get_post($ortho_id);

                $ortho_children = $wpdb->get_results($wpdb->prepare("
                    SELECT ID, post_title
                    FROM {$wpdb->posts}
                    WHERE post_type = %s
                      AND post_status = 'publish'
                      AND post_parent = %d
                    ORDER BY menu_order ASC
                ", 'services', $ortho_id));

                $visible_ortho_children = array();
                foreach ($ortho_children as $child) {
                    if (service_is_visible_in_menu($child->ID)) {
                        $visible_ortho_children[] = $child;
                    }
                }

                $ortho_has_children = !empty($visible_ortho_children);

                echo '<li class="' . ($ortho_has_children ? 'menu-item-has-children' : '') . '">';
                echo '<a href="' . get_permalink($ortho_id) . '">' . esc_html($ortho_post->post_title) . '</a>';

                if ($ortho_has_children) {
                    echo '<ul>';
                    foreach ($visible_ortho_children as $child) {
                        echo '<li><a href="' . get_permalink($child->ID) . '">' . esc_html($child->post_title) . '</a></li>';
                    }
                    echo '</ul>';
                }

                echo '</li>';
            }

            echo '</ul>';
        }

        echo '</li>';
    }
}
?>
