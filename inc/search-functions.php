<?php
/**
 * Улучшенный поиск по сайту
 * -------------------------
 * 1. Услуги (post_type = services) всегда идут первыми в выдаче.
 * 2. Из текста записи вырезаются абзацы, в которых найдено совпадение.
 * 3. Ключевое слово в заголовке и в абзацах подсвечивается тегом <mark>.
 *
 * Файл подключается из functions.php:  require_once TEMPLATEPATH . '/inc/search-functions.php';
 * Ничего, кроме страницы результатов поиска, этот файл не затрагивает.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Типы записей, которые показываем первыми (услуги) */
if (!defined('DENTAMED_SEARCH_PRIORITY_TYPE')) {
    define('DENTAMED_SEARCH_PRIORITY_TYPE', 'services');
}

/* -------------------------------------------------------------------------
 *  1. СОРТИРОВКА: услуги первыми
 * ---------------------------------------------------------------------- */

/**
 * Кол-во результатов на страницу.
 */
add_action('pre_get_posts', 'dentamed_search_pre_get_posts');
function dentamed_search_pre_get_posts($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return;
    }
    $query->set('posts_per_page', 10);
    $query->set('ignore_sticky_posts', true);
}

/**
 * Добавляем в ORDER BY условие "услуги вперёд", сохраняя штатную
 * релевантность WordPress как вторичный критерий.
 */
add_filter('posts_orderby', 'dentamed_search_orderby', 20, 2);
function dentamed_search_orderby($orderby, $query) {
    global $wpdb;

    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return $orderby;
    }

    $priority = sprintf(
        "CASE WHEN %s.post_type = '%s' THEN 0 ELSE 1 END ASC",
        $wpdb->posts,
        esc_sql(DENTAMED_SEARCH_PRIORITY_TYPE)
    );

    $orderby = trim((string) $orderby);

    return $orderby === '' ? $priority : $priority . ', ' . $orderby;
}

/* -------------------------------------------------------------------------
 *  2. РАЗБОР ПОИСКОВОГО ЗАПРОСА
 * ---------------------------------------------------------------------- */

/**
 * Разбивает поисковую фразу на отдельные значимые слова.
 *
 * @param string $s поисковая фраза (по умолчанию — текущий запрос)
 * @return array
 */
function dentamed_search_terms($s = null) {
    static $cache = array();

    if ($s === null) {
        $s = get_search_query();
    }
    $s = trim(wp_strip_all_tags((string) $s));

    if ($s === '') {
        return array();
    }
    if (isset($cache[$s])) {
        return $cache[$s];
    }

    $stop_words = array(
        'и', 'или', 'но', 'а', 'в', 'во', 'на', 'с', 'со', 'по', 'для', 'от',
        'до', 'из', 'за', 'о', 'об', 'при', 'как', 'что', 'это', 'the', 'and', 'for',
    );

    $words = preg_split('/[^\p{L}\p{Nd}]+/u', $s, -1, PREG_SPLIT_NO_EMPTY);
    $terms = array();

    if ($words) {
        foreach ($words as $w) {
            $w = function_exists('mb_strtolower') ? mb_strtolower($w, 'UTF-8') : strtolower($w);
            if (dentamed_search_strlen($w) < 3) {
                continue;
            }
            if (in_array($w, $stop_words, true)) {
                continue;
            }
            $terms[$w] = $w;
        }
    }

    // Если после фильтрации ничего не осталось — ищем фразу целиком.
    if (empty($terms)) {
        $key = function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s);
        $terms[$key] = $key;
    }

    $cache[$s] = array_values($terms);

    return $cache[$s];
}

/**
 * Регулярное выражение для поиска/подсветки слов.
 * Учитывает русскую морфологию простым способом: у слова отбрасывается
 * окончание, а совпадением считается любое слово с таким началом.
 *
 * @param array $terms
 * @return string|false
 */
function dentamed_search_regex($terms) {
    if (empty($terms)) {
        return false;
    }

    $parts = array();

    foreach ($terms as $term) {
        $len = dentamed_search_strlen($term);

        if ($len >= 7) {
            $stem = dentamed_search_substr($term, 0, $len - 2);
        } elseif ($len >= 5) {
            $stem = dentamed_search_substr($term, 0, $len - 1);
        } else {
            $stem = $term;
        }

        $parts[] = preg_quote($stem, '/');
    }

    // Более длинные основы проверяем первыми
    usort($parts, function ($a, $b) {
        return strlen($b) - strlen($a);
    });

    return '/(' . implode('|', $parts) . ')[\p{L}\p{Nd}]*/iu';
}

/* -------------------------------------------------------------------------
 *  3. ПОДСВЕТКА
 * ---------------------------------------------------------------------- */

/**
 * Подсвечивает найденные слова в ПРОСТОМ ТЕКСТЕ (без HTML).
 *
 * @param string $text
 * @param array  $terms
 * @return string готовый к выводу HTML
 */
function dentamed_search_highlight($text, $terms = null) {
    if ($terms === null) {
        $terms = dentamed_search_terms();
    }

    $text = wp_strip_all_tags((string) $text);
    $regex = dentamed_search_regex($terms);

    if (!$regex) {
        return esc_html($text);
    }

    // Сначала помечаем совпадения плейсхолдерами, потом экранируем весь текст
    // и только затем заменяем плейсхолдеры на теги — так в вывод не попадёт
    // чужой HTML.
    $out = preg_replace_callback(
        $regex,
        function ($m) {
            return '{{dentamed-mark}}' . $m[0] . '{{/dentamed-mark}}';
        },
        $text
    );

    if ($out === null) {
        return esc_html($text);
    }

    $out = esc_html($out);
    $out = str_replace(
        array('{{dentamed-mark}}', '{{/dentamed-mark}}'),
        array('<mark class="search-mark">', '</mark>'),
        $out
    );

    return $out;
}

/* -------------------------------------------------------------------------
 *  4. АБЗАЦЫ С СОВПАДЕНИЯМИ
 * ---------------------------------------------------------------------- */

/**
 * Возвращает абзацы записи, в которых встретилось совпадение,
 * уже с подсветкой ключевых слов.
 *
 * @param WP_Post|int|null $post
 * @param int              $max_blocks сколько абзацев показывать
 * @param int              $max_chars  максимальная длина одного абзаца
 * @return array массив HTML-строк
 */
function dentamed_search_snippets($post = null, $max_blocks = 2, $max_chars = 320) {
    $post = get_post($post);

    if (!$post) {
        return array();
    }

    $terms = dentamed_search_terms();
    $regex = dentamed_search_regex($terms);

    $blocks = dentamed_search_text_blocks($post);
    $found = array();

    if ($regex) {
        foreach ($blocks as $block) {
            if (preg_match($regex, $block)) {
                $found[] = dentamed_search_trim_block($block, $regex, $max_chars);
            }
            if (count($found) >= $max_blocks) {
                break;
            }
        }
    }

    // Ничего не нашли в тексте (совпадение было в заголовке или в мета-полях) —
    // показываем начало описания, чтобы карточка не была пустой.
    if (empty($found)) {
        $fallback = '';

        if (has_excerpt($post)) {
            $fallback = wp_strip_all_tags($post->post_excerpt);
        } elseif (!empty($blocks)) {
            $fallback = $blocks[0];
        }

        if ($fallback !== '') {
            $found[] = dentamed_search_shorten($fallback, $max_chars);
        }
    }

    $html = array();

    foreach ($found as $block) {
        $html[] = dentamed_search_highlight($block, $terms);
    }

    return $html;
}

/**
 * Превращает контент записи в массив «абзацев» простого текста.
 *
 * @param WP_Post $post
 * @return array
 */
function dentamed_search_text_blocks($post) {
    $content = (string) $post->post_content;

    if ($content === '') {
        return array();
    }

    // Убираем то, что не является читаемым текстом
    $content = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', ' ', $content);
    $content = strip_shortcodes($content);
    $content = preg_replace('/\[[^\]]*\]/', ' ', $content);

    // Границы абзацев
    $content = preg_replace('#<br\s*/?>#i', "\n", $content);
    $content = preg_replace('#</(p|div|li|h[1-6]|td|tr|blockquote|section|article)>#i', "\n\n", $content);

    $text = wp_strip_all_tags($content);
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

    $raw = preg_split('/\n\s*\n/u', $text);
    $blocks = array();

    if ($raw) {
        foreach ($raw as $block) {
            $block = trim(preg_replace('/\s+/u', ' ', $block));

            if (dentamed_search_strlen($block) < 25) {
                continue;
            }
            $blocks[] = $block;
        }
    }

    return $blocks;
}

/**
 * Обрезает абзац так, чтобы совпадение осталось видимым.
 */
function dentamed_search_trim_block($block, $regex, $max_chars) {
    if (dentamed_search_strlen($block) <= $max_chars) {
        return $block;
    }

    $offset = 0;

    if (preg_match($regex, $block, $m, PREG_OFFSET_CAPTURE)) {
        // байтовое смещение -> смещение в символах
        $offset = dentamed_search_strlen(substr($block, 0, $m[0][1]));
    }

    $start = $offset - (int) ($max_chars / 3);

    if ($start < 0) {
        $start = 0;
    }

    $piece = dentamed_search_substr($block, $start, $max_chars);

    // не рвём слова
    if ($start > 0) {
        $space = mb_strpos($piece, ' ');
        if ($space !== false && $space < 30) {
            $piece = dentamed_search_substr($piece, $space + 1);
        }
        $piece = '… ' . $piece;
    }

    if ($start + $max_chars < dentamed_search_strlen($block)) {
        $piece = rtrim($piece, " ,.;:—-") . ' …';
    }

    return $piece;
}

/**
 * Простое укорачивание текста по словам.
 */
function dentamed_search_shorten($text, $max_chars) {
    $text = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($text)));

    if (dentamed_search_strlen($text) <= $max_chars) {
        return $text;
    }

    $text = dentamed_search_substr($text, 0, $max_chars);
    $space = mb_strrpos($text, ' ');

    if ($space !== false && $space > 40) {
        $text = dentamed_search_substr($text, 0, $space);
    }

    return rtrim($text, " ,.;:—-") . ' …';
}

/* -------------------------------------------------------------------------
 *  5. ПОДПИСЬ ТИПА ЗАПИСИ
 * ---------------------------------------------------------------------- */

/**
 * Человекочитаемое название типа записи для «бейджа» в выдаче.
 *
 * @param WP_Post|int|null $post
 * @return string
 */
function dentamed_search_type_label($post = null) {
    $post = get_post($post);

    if (!$post) {
        return '';
    }

    $labels = array(
        'services'  => 'Услуга',
        'post'      => 'Статья',
        'page'      => 'Страница',
        'doctor'    => 'Врач',
        'sale'      => 'Акция',
        'portfolio' => 'Работа',
        'video'     => 'Видео',
        'review'    => 'Отзыв',
    );

    if (isset($labels[$post->post_type])) {
        return $labels[$post->post_type];
    }

    $obj = get_post_type_object($post->post_type);

    if ($obj && !empty($obj->labels->singular_name)) {
        return $obj->labels->singular_name;
    }

    return '';
}

/**
 * Является ли запись услугой (для оформления бейджа).
 */
function dentamed_search_is_priority($post = null) {
    $post = get_post($post);

    return $post && $post->post_type === DENTAMED_SEARCH_PRIORITY_TYPE;
}

/* -------------------------------------------------------------------------
 *  6. СТИЛИ (подключаются ТОЛЬКО на странице результатов поиска)
 * ---------------------------------------------------------------------- */

add_action('wp_enqueue_scripts', 'dentamed_search_enqueue_styles', 20);
function dentamed_search_enqueue_styles() {
    if (!is_search()) {
        return;
    }

    $rel  = '/css/search.css';
    $path = get_stylesheet_directory() . $rel;
    $ver  = file_exists($path) ? filemtime($path) : null;

    wp_enqueue_style(
        'dentamed-search',
        get_stylesheet_directory_uri() . $rel,
        array(),
        $ver
    );
}

/* -------------------------------------------------------------------------
 *  Вспомогательные обёртки над mb_* (на случай отсутствия mbstring)
 * ---------------------------------------------------------------------- */

function dentamed_search_strlen($str) {
    return function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
}

function dentamed_search_substr($str, $start, $length = null) {
    if (function_exists('mb_substr')) {
        return $length === null
            ? mb_substr($str, $start, null, 'UTF-8')
            : mb_substr($str, $start, $length, 'UTF-8');
    }

    return $length === null ? substr($str, $start) : substr($str, $start, $length);
}
