<?php

// URL файла темы с версией по дате изменения (сброс кеша браузера после правок)
function dm_asset($rel)
{
    $path = get_template_directory() . '/' . $rel;
    $ver = file_exists($path) ? filemtime($path) : wp_get_theme()->get('Version');
    return get_template_directory_uri() . '/' . $rel . '?ver=' . $ver;
}

// loading="lazy" для всех <img>, кроме шапки и слайдеров (div с классом *slider*).
// В слайдерах lazy снимается, т.к. slick клонирует слайды и показывает их за экраном.
function dm_lazy_images($html)
{
    $head_end = stripos($html, '</header>');
    $start = $head_end === false ? 0 : $head_end;
    $stack = array(); // для каждого открытого div: true, если это слайдер
    $in_slider = 0;
    $out = substr($html, 0, $start);
    $pos = $start;
    if (!preg_match_all('#<(/?)div\b[^>]*>|<img\b[^>]*>|<(script|style|noscript)\b.*?</\2>#is', $html, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER, $start)) {
        return $html;
    }
    foreach ($m as $tag) {
        list($text, $offset) = $tag[0];
        $out .= substr($html, $pos, $offset - $pos);
        $pos = $offset + strlen($text);
        $lower = strtolower(substr($text, 0, 5));
        if (preg_match('#^<div\b#i', $text)) {
            $is_slider = (bool) preg_match('#\bclass\s*=\s*["\'][^"\']*slider#i', $text);
            $stack[] = $is_slider;
            if ($is_slider) $in_slider++;
        } elseif ($lower === '</div') {
            if ($stack && array_pop($stack)) $in_slider--;
        } elseif (stripos($text, '<img') === 0) {
            if ($in_slider > 0) {
                $text = preg_replace('#\sloading\s*=\s*["\']?lazy["\']?#i', '', $text);
            } elseif (!preg_match('#\sloading\s*=|fetchpriority\s*=\s*["\']?high#i', $text)) {
                $text = preg_replace('#^<img\b#i', '<img loading="lazy"', $text);
            }
        }
        $out .= $text;
    }
    return $out . substr($html, $pos);
}
add_action('template_redirect', function () {
    if (is_admin() || is_feed() || wp_doing_ajax()) return;
    ob_start('dm_lazy_images');
}, 1);

// Улучшенный поиск по сайту (сортировка «услуги первыми», абзацы с подсветкой)
require_once TEMPLATEPATH . '/inc/search-functions.php';
if (file_exists(TEMPLATEPATH . '/inc/admin-sales-report.php')) {
    require_once TEMPLATEPATH . '/inc/admin-sales-report.php';
}


add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_category()) {
        $query->set('post_type', ['post', 'sale', 'doctor', 'portfolio', 'video']);

        // «Статьи» (ID 9) и все вложенные рубрики — по 12 записей на страницу
        $cat_id = (int) $query->get('cat');
        if (!$cat_id && $query->get('category_name')) {
            $slug = basename($query->get('category_name'));
            $term = get_term_by('slug', $slug, 'category');
            $cat_id = $term ? $term->term_id : 0;
        }
        if ($cat_id && ($cat_id == 9 || term_is_ancestor_of(9, $cat_id, 'category'))) {
            $query->set('posts_per_page', 12);
        }
    }
});
// 1. Убрать inline-стили галлереи
add_filter('use_default_gallery_style', '__return_false');

// 2. Убрать стиль из обертки галлереи (более полное решение)
add_filter('gallery_style', 'remove_gallery_style');
function remove_gallery_style($css)
{
    return preg_replace("!<style type='text/css'>(.*?)</style>!s", '', $css);
}
add_filter('the_content', 'remove_br_gallery', 11, 2);
function remove_br_gallery($output)
{
    return preg_replace('/<br style=(.*)>/mi', '', $output);
}
add_filter('post_gallery', 'custom_gallery_output', 10, 2);
function custom_gallery_output($output, $attr)
{
    global $post;

    static $gallery_id = 0;
    $gallery_id++;

    if (isset($attr['orderby'])) {
        $attr['orderby'] = sanitize_sql_orderby($attr['orderby']);
        if (!$attr['orderby']) {
            unset($attr['orderby']);
        }
    }

    extract(shortcode_atts(array(
        'order'      => 'ASC',
        'orderby'    => 'menu_order ID',
        'id'         => $post->ID,
        'columns'    => 3,
        'size'       => 'thumbnail',
        'include'    => '',
        'exclude'    => ''
    ), $attr));

    $id = intval($id);

    if ('RAND' == $order) {
        $orderby = 'none';
    }

    if (!empty($include)) {
        $include = preg_replace('/[^0-9,]+/', '', $include);
        $_attachments = get_posts(array(
            'include' => $include,
            'post_status' => 'inherit',
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'order' => $order,
            'orderby' => $orderby
        ));

        $attachments = array();
        foreach ($_attachments as $key => $val) {
            $attachments[$val->ID] = $_attachments[$key];
        }
    } elseif (!empty($exclude)) {
        $exclude = preg_replace('/[^0-9,]+/', '', $exclude);
        $attachments = get_children(array(
            'post_parent' => $id,
            'exclude' => $exclude,
            'post_status' => 'inherit',
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'order' => $order,
            'orderby' => $orderby
        ));
    } else {
        $attachments = get_children(array(
            'post_parent' => $id,
            'post_status' => 'inherit',
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'order' => $order,
            'orderby' => $orderby
        ));
    }

    if (empty($attachments)) {
        return '';
    }

    // Определяем количество колонок
    $columns = intval($columns);
    $column_class = 'gallery-columns-' . $columns;
    $size_class = sanitize_html_class($size);

    // Генерируем ID галлереи
    $selector = "gallery-{$gallery_id}";

    // Начинаем вывод с сохранением оригинальных классов
    $output = "<div id='$selector' class='gallery galleryid-{$id} {$column_class} gallery-size-{$size_class} gallery-fancybox'>";

    $i = 0;
    foreach ($attachments as $attachment_id => $attachment) {
        $image_url = wp_get_attachment_url($attachment_id);
        $thumbnail = wp_get_attachment_image_src($attachment_id, $size);
        $caption = $attachment->post_excerpt;
        $alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);

        // Добавляем класс для элемента
        $item_class = 'gallery-item';
        if ($columns > 0 && $i % $columns == 0) {
            $item_class .= ' first';
        }

        $output .= '<dl class="' . $item_class . '">';
        $output .= '<dt class="gallery-icon landscape">';
        $output .= '<a href="' . esc_url($image_url) . '" 
                      data-fancybox="gallery-' . $gallery_id . '" 
                      data-caption="' . esc_attr($caption) . '">';
        $output .= '<img src="' . esc_url($thumbnail[0]) . '" 
                      width="' . esc_attr($thumbnail[1]) . '" 
                      height="' . esc_attr($thumbnail[2]) . '" 
                      alt="' . esc_attr($alt ? $alt : $caption) . '" 
                      class="attachment-thumbnail size-thumbnail" />';
        $output .= '</a>';
        $output .= '</dt>';

        // Добавляем caption если есть
        if (trim($caption)) {
            $output .= '<dd class="wp-caption-text gallery-caption">';
            $output .= esc_html($caption);
            $output .= '</dd>';
        }

        $output .= '</dl>';

        $i++;
    }

    $output .= '</div>';

    return $output;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_options_page')) {
        return;
    }
    acf_add_options_page(
        array(
            'page_title' => 'Общие данные',
            'menu_title' => 'Общие данные',
            'menu_slug' => 'theme-contacts-settings',
            'capability' => 'edit_posts',
            'icon_url' => 'dashicons-art',
            'position' => '60',
            'redirect' => false
        )
    );
});
register_nav_menus(array(
    'main' => 'Главное',
    'about' => 'О компании',
    'raion' => 'Районы обслуживания',
    'mobile' => 'Мобильное'
));


function do_excerpt($string, $word_limit)
{
    $words = explode(' ', $string, ($word_limit + 1));
    if (count($words) > $word_limit)
        array_pop($words);
    echo implode(' ', $words) . ' ...';
}




add_action('init', 'true_jquery_register');

function true_jquery_register()
{
    if (!is_admin()) {
        wp_deregister_script('jquery');
        wp_register_script(
            'jquery',
            (get_template_directory_uri() . '/js/jquery-latest.min.js'),
            false,
            null,
            array(
                'in_footer' => true,
                'strategy'  => 'defer',
            )
        );
        wp_enqueue_script('jquery');
    }
}



function my_myme_types($mime_types)
{
    $mime_types['svg'] = 'image/svg+xml'; // поддержка SVG
    return $mime_types;
}
add_filter('upload_mimes', 'my_myme_types', 1, 1);


if (function_exists('add_theme_support')) add_theme_support('post-thumbnails');
// This theme styles the visual editor with editor-style.css to match the theme style.
add_editor_style();

// This theme uses post thumbnails
add_theme_support('post-thumbnails');
add_image_size('prove', 176, 179, array('center', 'center')); // проверено врачом
add_image_size('licenzia', 324, 457, array('center', 'top')); // Лицензии 
add_image_size('doctor', 503, 510, array('center', 'center')); // Доктора в списке
add_image_size('doctorsingle', 768, 636, array('center', 'center')); // Доктора в карточке
add_image_size('doctorsinglevizitka', 216, 0, array('center', 'top')); // Доктора в карточке
add_image_size('sale', 442, 317, array('center', 'center')); // Акции в списке
add_image_size('salefull', 670, 490, array('center', 'center')); // Акции в карточке
add_image_size('hero', 1920, 619, array('center', 'center')); // Первый экран
add_image_size('blog', 442, 231, array('center', 'center')); // Блог в списке
add_image_size('about', 693, 425, array('center', 'center')); // Слайдер О нас
add_image_size('galery3', 785, 439, array('center', 'center')); // Слайдер О нас
add_image_size('servicelist', 370, 0, array('center', 'center')); // услуги картинка в списке

add_image_size('work', 324, 154, array('center', 'center')); // Портфолио в списке
add_image_size('worksingle', 767, 426, array('center', 'center')); // Портфолио в карточке работы до и после
add_image_size('workgallery', 324, 240, array('center', 'center')); // Портфолио в карточке галерея
add_image_size('screenmobile', 550, 350, array('right', 'top'));



add_action('template_redirect', 'use_parent_category_template');
function use_parent_category_template()
{
    global $cat, $post;
    $category = get_category($cat);

    if (is_category()):
        while ($category->cat_ID) {
            if (file_exists(TEMPLATEPATH . "/category-" . $category->cat_ID . '.php')) {
                include(TEMPLATEPATH . "/category-" . $category->cat_ID . '.php');
                exit;
            }
            $category = get_category($category->category_parent);
        }
    elseif (is_single()) :

        $categories = get_the_category($post->ID);

        if (count($categories)) foreach ($categories as $category) {
            while ($category->cat_ID) {
                if (file_exists(TEMPLATEPATH . "/single-" . $category->cat_ID . '.php')) {
                    include(TEMPLATEPATH . "/single-" . $category->cat_ID . '.php');
                    exit;
                }

                $category = get_category($category->category_parent);
            }
        }

    endif;
}




// Подключаем функции меню
require_once get_template_directory() . '/menu-functions.php';


function custom_excerpt_length($text, $length = 20)
{
    return wp_trim_words($text, $length, '...');
}

function custom_excerpt_chars($text, $length = 20)
{
    $text = strip_tags($text);
    if (mb_strlen($text, 'UTF-8') > $length) {
        $text = mb_substr($text, 0, $length, 'UTF-8') . '...';
    }
    return $text;
}



/**
 * Основная функция для получения цен
 */
function get_prices_for_current_page()
{
    $current_page_id = get_the_ID();
    $is_child = wp_get_post_parent_id($current_page_id);

    // Для ВСЕХ страниц услуг (и родительских, и дочерних) - из общего прайса
    return get_prices_from_general_price_list($current_page_id, $is_child);
}

/**
 * Получение цен из общего прайса для всех типов страниц
 */
function get_prices_from_general_price_list($page_id, $is_child = false)
{
    // 1. Найдем страницу с прайсом
    $price_pages = get_posts([
        'post_type' => 'page',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-price.php',
        'posts_per_page' => 1
    ]);

    if (empty($price_pages)) return false;
    $price_page_id = $price_pages[0]->ID;

    // 2. Получим все секции прайса
    $sections = get_field('pricelist', $price_page_id);
    if (empty($sections) || !is_array($sections)) return false;

    $result = [];

    // 3. Для ДОЧЕРНИХ страниц - сначала проверяем родительскую страницу
    if ($is_child) {
        $parent_id = wp_get_post_parent_id($page_id);
        $parent_found = false;

        // Ищем родительскую страницу в прайсе
        foreach ($sections as $section) {
            // Проверяем основную привязку "выбрать_страницу_для_показа"
            if (!empty($section['выбрать_страницу_для_показа']) && is_array($section['выбрать_страницу_для_показа'])) {
                foreach ($section['выбрать_страницу_для_показа'] as $linked_page) {
                    if ($linked_page->ID == $parent_id) {
                        $parent_found = true;

                        // Если у секции есть подгруппы, ищем нужную подгруппу
                        if (!empty($section['подгруппа']) && !empty($section['подгруппа_список'])) {
                            foreach ($section['подгруппа_список'] as $subgroup) {
                                // Проверяем привязку подгруппы к текущей дочерней странице
                                if (!empty($subgroup['страница_размещения']) && is_array($subgroup['страница_размещения'])) {
                                    foreach ($subgroup['страница_размещения'] as $sub_page) {
                                        if ($sub_page->ID == $page_id) {
                                            if (!empty($subgroup['текст'])) {
                                                $result[] = [
                                                    'type' => 'subgroup',
                                                    'title' => $subgroup['название'] ?? '',
                                                    'content' => $subgroup['текст']
                                                ];
                                            }
                                        }
                                    }
                                }
                                // Если привязки нет, пытаемся найти по названию
                                elseif (!empty($subgroup['название']) && stripos(get_the_title($page_id), $subgroup['название']) !== false) {
                                    if (!empty($subgroup['текст'])) {
                                        $result[] = [
                                            'type' => 'subgroup',
                                            'title' => $subgroup['название'],
                                            'content' => $subgroup['текст']
                                        ];
                                    }
                                }
                            }
                        }
                        // Если нет подгрупп, выводим всю группу
                        elseif (!empty($section['группа_таблица'])) {
                            $result[] = [
                                'type' => 'group',
                                'content' => $section['группа_таблица']
                            ];
                        }

                        // Если нашли родителя, больше не ищем
                        break 2;
                    }
                }
            }
        }

        // Если не нашли через родителя, ищем напрямую дочернюю страницу
        if (!$parent_found) {
            foreach ($sections as $section) {
                // Проверяем привязку в подгруппах
                if (!empty($section['подгруппа']) && !empty($section['подгруппа_список'])) {
                    foreach ($section['подгруппа_список'] as $subgroup) {
                        if (!empty($subgroup['страница_размещения']) && is_array($subgroup['страница_размещения'])) {
                            foreach ($subgroup['страница_размещения'] as $sub_page) {
                                if ($sub_page->ID == $page_id) {
                                    if (!empty($subgroup['текст'])) {
                                        $result[] = [
                                            'type' => 'subgroup',
                                            'title' => $subgroup['название'] ?? '',
                                            'content' => $subgroup['текст']
                                        ];
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
    // Для РОДИТЕЛЬСКИХ страниц - оставляем старую логику
    else {
        foreach ($sections as $section) {
            // Проверяем основную привязку "выбрать_страницу_для_показа"
            if (!empty($section['выбрать_страницу_для_показа']) && is_array($section['выбрать_страницу_для_показа'])) {
                foreach ($section['выбрать_страницу_для_показа'] as $linked_page) {
                    if ($linked_page->ID == $page_id) {
                        if (!empty($section['подгруппа']) && !empty($section['подгруппа_список'])) {
                            foreach ($section['подгруппа_список'] as $subgroup) {
                                if (!empty($subgroup['текст'])) {
                                    $result[] = [
                                        'type' => 'subgroup',
                                        'title' => $subgroup['название'] ?? '',
                                        'content' => $subgroup['текст']
                                    ];
                                }
                            }
                        } elseif (!empty($section['группа_таблица'])) {
                            $result[] = [
                                'type' => 'group',
                                'content' => $section['группа_таблица']
                            ];
                        }
                        continue 2;
                    }
                }
            }

            // Проверяем подгруппы отдельно через "страница_размещения"
            if (!empty($section['подгруппа']) && !empty($section['подгруппа_список'])) {
                foreach ($section['подгруппа_список'] as $subgroup) {
                    if (!empty($subgroup['страница_размещения']) && is_array($subgroup['страница_размещения'])) {
                        foreach ($subgroup['страница_размещения'] as $sub_page) {
                            if ($sub_page->ID == $page_id) {
                                if (!empty($subgroup['текст'])) {
                                    $result[] = [
                                        'type' => 'subgroup',
                                        'title' => $subgroup['название'] ?? '',
                                        'content' => $subgroup['текст']
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    // 4. Резервный вариант для дочерних страниц - старые поля ACF
    if (empty($result) && $is_child) {
        $old_prices = get_field('цены_список', $page_id);
        if (!empty($old_prices) && is_array($old_prices)) {
            $old_result = [];
            foreach ($old_prices as $price) {
                if (!empty($price['услуга']) && !empty($price['цена'])) {
                    $old_result[] = [
                        'услуга' => $price['услуга'],
                        'цена' => $price['цена'],
                        'старая_цена' => $price['старая_цена'] ?? ''
                    ];
                }
            }
            return !empty($old_result) ? $old_result : false;
        }
    }

    return !empty($result) ? $result : false;
}


//////////////////////////
function add_offer_microdata_to_price_table($content)
{
    if (empty($content) || !class_exists('DOMDocument')) {
        return $content;
    }

    libxml_use_internal_errors(true);

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML(
        '<?xml encoding="UTF-8">' . $content,
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    $xpath = new DOMXPath($dom);

    $rows = $xpath->query('//table[contains(concat(" ", normalize-space(@class), " "), " price-table ")]//tr');

    foreach ($rows as $row) {
        $name_node = $xpath->query('./td[contains(concat(" ", normalize-space(@class), " "), " price-name ")]', $row)->item(0);
        $price_node = $xpath->query('./td[contains(concat(" ", normalize-space(@class), " "), " price-price ")]', $row)->item(0);

        if (!$name_node || !$price_node) {
            continue;
        }

        // Offer
        $row->setAttribute('itemscope', '');
        $row->setAttribute('itemtype', 'https://schema.org/Offer');

        // Название
        $name_node->setAttribute('itemprop', 'name');

        // Получаем текст цены
        $price_text = trim($price_node->textContent);

        // Извлекаем число
        if (preg_match('/([\d\s]+(?:[.,]\d+)?)/u', $price_text, $matches)) {
            $price = preg_replace('/\s+/', '', $matches[1]);
            $price = str_replace(',', '.', $price);

            // Создаём span для price
            $price_span = $dom->createElement('span', esc_html($price));
            $price_span->setAttribute('itemprop', 'price');

            // Сохраняем "от" и ₽ визуально
            $price_node->nodeValue = '';

            $prefix = '';
            if (mb_stripos($price_text, 'от') !== false) {
                $prefix = 'от ';
            }

            $price_node->appendChild($dom->createTextNode($prefix));
            $price_node->appendChild($price_span);
            $price_node->appendChild($dom->createTextNode(' ₽'));

            // Валюта
            $currency = $dom->createElement('meta');
            $currency->setAttribute('itemprop', 'priceCurrency');
            $currency->setAttribute('content', 'RUB');

            $price_node->appendChild($currency);
        }
    }

    $result = $dom->saveHTML();

    libxml_clear_errors();

    return $result;
}
//////////////////////////







require_once get_template_directory() . '/functions-shema.php';


function generate_doctors_xml_feed()
{
    $args = array(
        'post_type' => 'doctor', // Используем тип записи "Врачи"
        'posts_per_page' => -1,
        'post_status' => 'publish'
    );

    $doctors_query = new WP_Query($args);

    $specialties = array(
        'var1' => 'Стоматолог-хирург',
        'var2' => 'Стоматолог-терапевт',
        'var3' => 'Стоматолог-ортопед',
        'var4' => 'Стоматолог-ортодонт',
        'var5' => 'Гнатолог',
        'var6' => 'Стоматолог-имплантолог',
        'var7' => 'Стоматолог общей практики',
        'var8' => 'Детский врач',
        'var9' => 'Микроскопист',
        'var10' => 'Гигиенист',
        'var11' => 'Врач анестезиолог-реаниматолог'
    );

    $xml = new SimpleXMLElement('<yml_catalog/>');
    $xml->addAttribute('date', date('Y-m-d H:i:s'));

    $shop = $xml->addChild('shop');
    $shop->addChild('name', 'Дент-а-Мед');
    $shop->addChild('company', 'Дент-а-Мед — современное лечение зубов в Сочи');
    $shop->addChild('url', 'https://dentamed-sochi.ru/');
    $shop->addChild('email', 'tomatologia-sochi@mail.ru');
    $shop->addChild('picture', 'https://dentamed-sochi.ru/wp-content/themes/dentamed/images/logo-for-ya.svg');
    $shop->addChild('description', 'Каталог врачей стоматологической клиники Дент-а-Мед в Сочи');
    $shop->addChild('phone', '+7 (988) 410-07-07');

    $currencies = $shop->addChild('currencies');
    $currency = $currencies->addChild('currency');
    $currency->addAttribute('id', 'RUR');
    $currency->addAttribute('rate', '1');

    $categories = $shop->addChild('categories');
    $category = $categories->addChild('category', 'Врачи и специалисты');
    $category->addAttribute('id', '1');

    $sets = $shop->addChild('sets');
    $offers = $shop->addChild('offers');

    // Сначала собираем все используемые специальности
    $used_specialties = array();
    if ($doctors_query->have_posts()) {
        while ($doctors_query->have_posts()) {
            $doctors_query->the_post();
            $specs = get_field('fid_spec_2');
            if ($specs && is_array($specs)) {
                foreach ($specs as $spec) {
                    if (array_key_exists($spec, $specialties)) {
                        $used_specialties[$spec] = $specialties[$spec];
                    }
                }
            }
        }
        wp_reset_postdata();
        $doctors_query->rewind_posts();
    }

    // Добавляем все используемые специальности как наборы
    foreach ($used_specialties as $id => $name) {
        $set = $sets->addChild('set');
        $set->addAttribute('id', $id);
        $set->addChild('name', $name);
    }

    // Теперь добавляем врачей с полными данными
    if ($doctors_query->have_posts()) {
        while ($doctors_query->have_posts()) {
            $doctors_query->the_post();

            $post_id = get_the_ID();
            $specs = get_field('fid_spec_2');
            $specialties_selected = [];

            if ($specs && is_array($specs)) {
                foreach ($specs as $spec) {
                    if (array_key_exists($spec, $specialties)) {
                        $specialties_selected[] = $spec;
                    }
                }
            }

            if (empty($specialties_selected)) {
                continue;
            }

            $offer = $offers->addChild('offer');
            $offer->addAttribute('id', 'doctor-' . $post_id);
            $offer->addAttribute('group_id', $post_id);
            $offer->addAttribute('available', 'true');

            $offer->addChild('name', get_the_title());

            $offer->addChild('url', get_permalink());

            // Цена приема (используем fid_price)
            $price = get_field('fid_price', $post_id);
            $offer->addChild('price', $price ?: '0');
            $offer->addChild('currencyId', 'RUR');
            $offer->addChild('sales_notes', 'Первичный прием');

            // Основное изображение врача
            if (has_post_thumbnail()) {
                $thumbnail_url = get_the_post_thumbnail_url($post_id, 'full');
                $offer->addChild('picture', $thumbnail_url);
            }

            $offer->addChild('set-ids', implode(',', $specialties_selected));

            $offer->addChild('categoryId', '1');

            // Общая информация о клинике
            $offer->addChild('param', 'Сочи')->addAttribute('name', 'Город');
            $offer->addChild('param', 'ул. Советская д 65, 2 этаж')->addAttribute('name', 'Адрес клиники');
            $offer->addChild('param', 'Дент-а-Мед')->addAttribute('name', 'Название клиники');

            // Опыт работы врача
            $experience = get_field('fid_year', $post_id);
            $offer->addChild('param', $experience)->addAttribute('name', 'Годы опыта');

            // Специальность врача
            $specialization = get_field('fid_spec', $post_id);
            if ($specialization) {
                $offer->addChild('param', $specialization)->addAttribute('name', 'Специальность');
            }

            // Возможность онлайн-записи
            $offer->addChild('appointment', 'true');
        }
    }

    wp_reset_postdata();

    header('Content-type: text/xml');
    echo $xml->asXML();
    exit;
}

add_action('init', function () {
    if (isset($_GET['doctors_feed'])) {
        generate_doctors_xml_feed();
    }
});



// Добавляем Last-Modified и поддержку If-Modified-Since
function add_last_modified_header()
{

    if (is_admin() || headers_sent()) {
        return;
    }

    global $post;

    // Получаем дату последнего изменения записи или страницы
    if (is_singular() && !empty($post)) {
        $last_modified = get_post_modified_time('D, d M Y H:i:s', true, $post);
    } else {
        // Для архивов/главной используем последний изменённый пост
        $last_modified = get_lastpostmodified('GMT');
    }

    if (!$last_modified) {
        return;
    }

    $last_modified_gmt = gmdate('D, d M Y H:i:s', strtotime($last_modified)) . ' GMT';

    // Проверяем If-Modified-Since от браузера
    $if_modified_since = isset($_SERVER['HTTP_IF_MODIFIED_SINCE'])
        ? strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE'])
        : false;

    $last_modified_time = strtotime($last_modified_gmt);

    header('Last-Modified: ' . $last_modified_gmt);
    header('Cache-Control: public, max-age=0');

    // Если страница не изменилась — отдаём 304
    if ($if_modified_since && $if_modified_since >= $last_modified_time) {
        header($_SERVER['SERVER_PROTOCOL'] . ' 304 Not Modified');
        exit;
    }
}
add_action('send_headers', 'add_last_modified_header');
