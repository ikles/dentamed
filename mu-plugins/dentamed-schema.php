<?php

/**
 * Plugin Name: Dentamed Schema
 * Description: Переносит разметку статьи в граф Yoast.
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * ID статей, для которых включён новый граф. null — все статьи.
 */
function dm_schema_enabled_post_ids()
{
    return apply_filters('dm_schema_enabled_post_ids', null);
}

function dm_schema_is_enabled_post()
{
    if (! is_singular('post')) {
        return false;
    }
    $ids = dm_schema_enabled_post_ids();
    if (null === $ids) {
        return true;
    }
    return in_array((int) get_queried_object_id(), array_map('intval', (array) $ids), true);
}

function dm_schema_is_enabled_doctor()
{
    if (! is_singular('doctor')) {
        return false;
    }
    $ids = apply_filters('dm_schema_enabled_doctor_ids', null);
    if (null === $ids) {
        return true;
    }
    return in_array((int) get_queried_object_id(), array_map('intval', (array) $ids), true);
}

function dm_schema_doctor_video($doctor_id)
{
    if (! function_exists('dentamed_get_video_object')) {
        return null;
    }
    $videos = get_field('видео_визитка', $doctor_id);
    if (empty($videos) || ! is_array($videos)) {
        return null;
    }
    $first = reset($videos);
    $video_post = (is_object($first) && isset($first->ID)) ? $first : get_post((int) $first);
    if (! $video_post) {
        return null;
    }
    $video = dentamed_get_video_object($video_post);
    if (empty($video)) {
        return null;
    }
    $video['@id'] = trailingslashit(get_permalink($doctor_id)) . '#video';
    return $video;
}

/**
 * ID врача, выбранного в поле ACF «выберите_врача» для записи.
 */
function dm_schema_doctor_id($post_id)
{
    if (! function_exists('get_field')) {
        return 0;
    }
    $value = get_field('выберите_врача', $post_id);
    if (is_array($value) && ! empty($value)) {
        $value = reset($value);
    }
    if (is_object($value) && isset($value->ID)) {
        return (int) $value->ID;
    }
    return (int) $value;
}

function dm_schema_doctor_person_id($doctor_id)
{
    return trailingslashit(get_permalink($doctor_id)) . '#person';
}

function dm_schema_doctor_person($doctor_id)
{
    $url = trailingslashit(get_permalink($doctor_id));
    $person = array(
        '@type' => 'Person',
        '@id'   => $url . '#person',
        'name'  => get_the_title($doctor_id),
        'url'   => $url,
    );

    $job_title = get_field('должность', $doctor_id);
    if (empty($job_title)) {
        $job_title = get_field('fid_spec', $doctor_id);
    }
    if ($job_title) {
        $person['jobTitle'] = wp_strip_all_tags($job_title);
    }

    $person['worksFor'] = array('@id' => home_url('/#organization'));

    $specializations = get_field('специализации', $doctor_id);
    if ($specializations) {
        $lower = mb_strtolower($specializations);
        $known_about = array();
        if (false !== strpos($lower, 'ортопед')) {
            $known_about[] = 'Протезирование зубов';
        }
        if (false !== strpos($lower, 'хирург')) {
            $known_about[] = 'Имплантация зубов';
        }
        if (false !== strpos($lower, 'терапевт')) {
            $known_about[] = 'Лечение зубов';
        }
        if (empty($known_about)) {
            $known_about = array_map('trim', explode(',', $specializations));
        }
        $known_about = array_values(array_unique(array_filter($known_about)));
        if ($known_about) {
            $person['knowsAbout'] = $known_about;
        }
    }

    if (has_post_thumbnail($doctor_id)) {
        $person['image'] = array(
            '@type'      => 'ImageObject',
            'contentUrl' => get_the_post_thumbnail_url($doctor_id, 'full'),
        );
    }

    return $person;
}

function dm_schema_organization()
{
    $phone   = get_field('телефон', 'option');
    $email   = get_field('email', 'option');
    $address = get_field('адрес', 'option');
    $street  = (! empty($address) && '' !== trim($address)) ? trim($address) : 'ул. Советская, д. 65, 2 этаж';

    $same_as = array();
    foreach (array('telegram', 'whatsapp', 'max') as $key) {
        $value = get_field($key, 'option');
        if (! empty($value)) {
            $same_as[] = $value;
        }
    }

    $logo_url = get_template_directory_uri() . '/images/logo.svg';

    $org = array(
        '@type'         => array('Organization', 'Dentist'),
        '@id'           => home_url('/#organization'),
        'name'          => 'Дент-А-Мед',
        'alternateName' => array('Стоматологическая клиника Дент-А-Мед в Сочи'),
        'url'           => home_url('/'),
        'logo'          => array(
            '@type'      => 'ImageObject',
            '@id'        => home_url('/#logo'),
            'url'        => $logo_url,
            'contentUrl' => $logo_url,
        ),
        'telephone'         => $phone,
        'email'             => $email,
        'priceRange'        => '$$',
        'address'           => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => $street,
            'addressLocality' => 'Сочи',
            'addressRegion'   => 'Краснодарский край',
            'postalCode'      => '354000',
            'addressCountry'  => 'RU',
        ),
        'medicalSpecialty'  => 'https://schema.org/Dentistry',
        'openingHoursSpecification' => array(
            array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
                'opens'     => '09:00',
                'closes'    => '19:00',
            ),
        ),
    );

    if (! empty($same_as)) {
        $org['sameAs'] = array_values(array_unique($same_as));
    }

    return $org;
}

function dm_schema_use_legacy_organization_block()
{
    return (bool) apply_filters('dm_schema_use_legacy_organization_block', false);
}

function dm_schema_enrich_organization($graph)
{
    if (! is_array($graph)) {
        return $graph;
    }

    $org_id    = home_url('/#organization');
    $defaults  = dm_schema_organization();
    $org_index = null;

    foreach ($graph as $index => $node) {
        if (isset($node['@id']) && $node['@id'] === $org_id) {
            $org_index = $index;
            break;
        }
    }

    if (null === $org_index) {
        $graph[] = $defaults;
        return $graph;
    }

    $org  = $graph[$org_index];
    $type = isset($org['@type']) ? (array) $org['@type'] : array('Organization');
    if (! in_array('Dentist', $type, true)) {
        $type[] = 'Dentist';
    }
    $org['@type'] = array_values(array_unique($type));

    foreach ($defaults as $key => $value) {
        if (empty($org[$key])) {
            $org[$key] = $value;
        }
    }

    if (! empty($defaults['sameAs'])) {
        $existing_same_as = isset($org['sameAs']) ? (array) $org['sameAs'] : array();
        $org['sameAs']    = array_values(array_unique(array_merge($existing_same_as, $defaults['sameAs'])));
    }

    if (isset($org['medicalSpecialty']) && 'Dentistry' === $org['medicalSpecialty']) {
        $org['medicalSpecialty'] = 'https://schema.org/Dentistry';
    }

    $graph[$org_index] = $org;
    return $graph;
}

add_filter('wpseo_schema_graph', function ($graph, $context) {
    return dm_schema_enrich_organization($graph);
}, 5, 2);

function dm_schema_faq($post_id)
{
    if (! function_exists('get_field')) {
        return null;
    }
    $rows = get_field('faq', $post_id);
    if (! is_array($rows) || empty($rows)) {
        return null;
    }

    $questions = array();
    foreach ($rows as $row) {
        $question = isset($row['вопрос']) ? trim(wp_strip_all_tags($row['вопрос'])) : '';
        $answer   = isset($row['ответ']) ? trim($row['ответ']) : '';
        if ('' === $question || '' === $answer) {
            continue;
        }
        $questions[] = array(
            '@type'          => 'Question',
            'name'           => html_entity_decode($question, ENT_QUOTES, 'UTF-8'),
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text'  => html_entity_decode(wp_kses_post($answer), ENT_QUOTES, 'UTF-8'),
            ),
        );
    }

    if (empty($questions)) {
        return null;
    }

    $permalink = get_permalink($post_id);

    return array(
        '@type'      => 'FAQPage',
        '@id'        => $permalink . '#faq',
        'isPartOf'   => array('@id' => $permalink),
        'mainEntity' => $questions,
    );
}

add_filter('wpseo_schema_graph', function ($graph, $context) {
    if (! dm_schema_is_enabled_post()) {
        return $graph;
    }

    $post_id = get_queried_object_id();

    // Убираем технический Person admin_site.
    $graph = array_values(array_filter($graph, function ($node) {
        $type = isset($node['@type']) ? (array) $node['@type'] : array();
        $id   = isset($node['@id']) ? $node['@id'] : '';
        return ! (in_array('Person', $type, true) && false !== strpos($id, '/#/schema/person/'));
    }));

    $doctor_id = dm_schema_doctor_id($post_id);
    if ($doctor_id) {
        $graph[] = dm_schema_doctor_person($doctor_id);
    }

    $faq = dm_schema_faq($post_id);
    if ($faq) {
        $graph[] = $faq;
    }

    return $graph;
}, 10, 2);

add_filter('wpseo_schema_article', function ($data) {
    if (! dm_schema_is_enabled_post()) {
        return $data;
    }

    $post_id   = get_queried_object_id();
    $doctor_id = dm_schema_doctor_id($post_id);

    if ($doctor_id) {
        $person_id            = dm_schema_doctor_person_id($doctor_id);
        $data['author']       = array('@id' => $person_id);
        $data['reviewedBy']   = array('@id' => $person_id);
    } else {
        $data['author'] = array('@id' => home_url('/#organization'));
    }

    if (empty($data['description'])) {
        $description = get_post_meta($post_id, '_yoast_wpseo_metadesc', true);
        if (empty($description)) {
            $description = get_the_excerpt($post_id);
        }
        $data['description'] = $description;
    }
    if (! empty($data['description'])) {
        $data['description'] = html_entity_decode(wp_strip_all_tags($data['description']), ENT_QUOTES, 'UTF-8');
    }

    return $data;
});

function dm_schema_article_author_name($post_id)
{
    $doctor_id = dm_schema_doctor_id($post_id);
    if ($doctor_id) {
        return get_the_title($doctor_id);
    }
    return 'Дент-А-Мед';
}

add_filter('wpseo_meta_author', function ($author_name, $presentation) {
    if (! dm_schema_is_enabled_post()) {
        return $author_name;
    }
    return dm_schema_article_author_name(get_queried_object_id());
}, 10, 2);

add_filter('wpseo_enhanced_slack_data', function ($data, $presentation) {
    if (! dm_schema_is_enabled_post() || ! is_array($data)) {
        return $data;
    }
    $name  = dm_schema_article_author_name(get_queried_object_id());
    $label = __('Written by', 'wordpress-seo');
    if (isset($data[$label])) {
        $data[$label] = $name;
    }
    return $data;
}, 10, 2);

add_filter('wpseo_schema_webpage', function ($data) {
    if (! dm_schema_is_enabled_post()) {
        return $data;
    }

    $post_id = get_queried_object_id();

    $data['@type']       = array('WebPage', 'MedicalWebPage');
    $data['specialty']   = 'https://schema.org/Dentistry';
    $data['lastReviewed'] = get_the_modified_date('c', $post_id);

    $doctor_id = dm_schema_doctor_id($post_id);
    if ($doctor_id) {
        $data['reviewedBy'] = array('@id' => dm_schema_doctor_person_id($doctor_id));
    }

    return $data;
});

add_filter('wpseo_schema_graph', function ($graph, $context) {
    if (! dm_schema_is_enabled_doctor()) {
        return $graph;
    }

    $doctor_id = get_queried_object_id();
    $person    = dm_schema_doctor_person($doctor_id);
    $person_id = $person['@id'];

    $description = get_post_meta($doctor_id, '_yoast_wpseo_metadesc', true);
    if ($description) {
        $person['description'] = html_entity_decode(wp_strip_all_tags($description), ENT_QUOTES, 'UTF-8');
    }

    $graph = array_values(array_filter($graph, function ($node) use ($person_id) {
        return ! (isset($node['@id']) && $node['@id'] === $person_id);
    }));
    $graph[] = $person;

    $video = dm_schema_doctor_video($doctor_id);
    if ($video) {
        $graph[] = $video;
    }

    return $graph;
}, 10, 2);

add_filter('wpseo_schema_webpage', function ($data) {
    if (! dm_schema_is_enabled_doctor()) {
        return $data;
    }

    $doctor_id = get_queried_object_id();
    $permalink = get_permalink($doctor_id);
    $types     = isset($data['@type']) ? (array) $data['@type'] : array('WebPage');
    if (! in_array('ProfilePage', $types, true)) {
        $types[] = 'ProfilePage';
    }

    $data['@type']      = array_values(array_unique($types));
    $data['mainEntity'] = array('@id' => $permalink . '#person');

    if (dm_schema_doctor_video($doctor_id)) {
        $data['video'] = array('@id' => $permalink . '#video');
    }

    return $data;
});

function dm_schema_is_enabled_service()
{
    if (! is_singular('services')) {
        return false;
    }
    $ids = apply_filters('dm_schema_enabled_service_ids', null);
    if (null === $ids) {
        return true;
    }
    return in_array((int) get_queried_object_id(), array_map('intval', (array) $ids), true);
}

function dm_schema_service_doctor_ids($service_id)
{
    $doctors = function_exists('get_field') ? get_field('врачи_список', $service_id) : array();
    $ids     = array();
    if ($doctors && is_array($doctors)) {
        foreach ($doctors as $doctor) {
            if (is_object($doctor) && isset($doctor->ID)) {
                $ids[(int) $doctor->ID] = (int) $doctor->ID;
            } elseif (is_numeric($doctor)) {
                $ids[(int) $doctor] = (int) $doctor;
            }
        }
    }
    if (empty($ids)) {
        $fallback = get_posts(array(
            'post_type'      => 'doctor',
            'posts_per_page' => 6,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ));
        foreach ($fallback as $doctor_id) {
            $ids[(int) $doctor_id] = (int) $doctor_id;
        }
    }
    $checked_id = dm_schema_doctor_id($service_id);
    if ($checked_id) {
        $ids[$checked_id] = $checked_id;
    }
    return array_values($ids);
}

function dm_schema_parse_price_text($text)
{
    if (! is_string($text) || '' === trim($text)) {
        return null;
    }
    $text = html_entity_decode(wp_strip_all_tags($text), ENT_QUOTES, 'UTF-8');
    if (! preg_match('/\d[\d\s\x{00A0}.,]*/u', $text, $matches)) {
        return null;
    }
    $number = preg_replace('/[\s\x{00A0}]+/u', '', $matches[0]);
    $number = str_replace(',', '.', $number);
    if (! is_numeric($number)) {
        return null;
    }
    $amount = (float) $number;
    if (floor($amount) == $amount) {
        $amount = (int) $amount;
    }
    return array(
        'amount' => $amount,
        'from'   => false !== mb_stripos($text, 'от'),
    );
}

function dm_schema_price_offer($name, $parsed, $url)
{
    $offer = array('priceCurrency' => 'RUB');
    if ('' !== $name) {
        $offer['name'] = $name;
    }
    if ($parsed['from']) {
        $offer = array_merge(array(
            '@type'      => 'AggregateOffer',
            'lowPrice'   => $parsed['amount'],
            'offerCount' => 1,
        ), $offer);
    } else {
        $offer = array_merge(array(
            '@type' => 'Offer',
            'price' => $parsed['amount'],
        ), $offer);
    }
    $offer['availability'] = 'https://schema.org/InStock';
    $offer['url']          = $url;
    return $offer;
}

function dm_schema_offers_from_html($html, $url)
{
    if (empty($html) || ! class_exists('DOMDocument')) {
        return array();
    }
    libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    $xpath  = new DOMXPath($dom);
    $offers = array();
    $rows   = $xpath->query('//table[contains(concat(" ", normalize-space(@class), " "), " price-table ")]//tr');
    foreach ($rows as $row) {
        $name_node  = $xpath->query('./td[contains(concat(" ", normalize-space(@class), " "), " price-name ")]', $row)->item(0);
        $price_node = $xpath->query('./td[contains(concat(" ", normalize-space(@class), " "), " price-price ")]', $row)->item(0);
        if (! $name_node || ! $price_node) {
            continue;
        }
        $name   = html_entity_decode(trim(wp_strip_all_tags($name_node->textContent)), ENT_QUOTES, 'UTF-8');
        $parsed = dm_schema_parse_price_text($price_node->textContent);
        if ($parsed) {
            $offers[] = dm_schema_price_offer($name, $parsed, $url);
        }
    }
    libxml_clear_errors();
    return $offers;
}

function dm_schema_service_offers($service_id)
{
    $prices = function_exists('get_prices_for_current_page') ? get_prices_for_current_page() : get_field('цены_список', $service_id);
    if (! is_array($prices) || empty($prices)) {
        return array();
    }
    $url    = get_permalink($service_id);
    $offers = array();
    foreach ($prices as $item) {
        if (! is_array($item)) {
            continue;
        }
        if (isset($item['услуга']) || isset($item['цена'])) {
            $name   = isset($item['услуга']) ? html_entity_decode(trim(wp_strip_all_tags($item['услуга'])), ENT_QUOTES, 'UTF-8') : '';
            $parsed = dm_schema_parse_price_text(isset($item['цена']) ? $item['цена'] : '');
            if ($parsed) {
                $offers[] = dm_schema_price_offer($name, $parsed, $url);
            }
            continue;
        }
        if (! empty($item['content'])) {
            $html = apply_filters('the_content', $item['content']);
            $offers = array_merge($offers, dm_schema_offers_from_html($html, $url));
        }
    }
    return $offers;
}

function dm_schema_service_description($service_id)
{
    $description = get_post_meta($service_id, '_yoast_wpseo_metadesc', true);
    if (! $description) {
        $description = get_the_excerpt($service_id);
    }
    return html_entity_decode(wp_strip_all_tags($description), ENT_QUOTES, 'UTF-8');
}

add_filter('wpseo_schema_graph', function ($graph, $context) {
    if (! dm_schema_is_enabled_service()) {
        return $graph;
    }

    $service_id = get_queried_object_id();
    $permalink  = get_permalink($service_id);
    $existing   = array();
    foreach ($graph as $node) {
        if (! empty($node['@id'])) {
            $existing[$node['@id']] = true;
        }
    }

    $doctor_ids = dm_schema_service_doctor_ids($service_id);
    foreach ($doctor_ids as $doctor_id) {
        $person = dm_schema_doctor_person($doctor_id);
        if (! isset($existing[$person['@id']])) {
            $graph[] = $person;
            $existing[$person['@id']] = true;
        }
    }

    $faq = dm_schema_faq($service_id);
    if ($faq) {
        $graph[] = $faq;
    }

    $service = array(
        '@type'            => 'Service',
        '@id'              => $permalink . '#service',
        'name'             => get_the_title($service_id),
        'description'      => dm_schema_service_description($service_id),
        'url'              => $permalink,
        'serviceType'      => get_the_title($service_id),
        'provider'         => array('@id' => home_url('/#organization')),
        'mainEntityOfPage' => array('@id' => $permalink),
        'areaServed'       => array('@type' => 'City', 'name' => 'Сочи'),
    );

    if (! empty($doctor_ids)) {
        $performers = array();
        foreach ($doctor_ids as $doctor_id) {
            $performers[] = array('@id' => dm_schema_doctor_person_id($doctor_id));
        }
        $service['performer'] = $performers;
    }

    $offers = dm_schema_service_offers($service_id);
    if (! empty($offers)) {
        $service['offers'] = count($offers) === 1 ? $offers[0] : $offers;
    }

    $graph[] = $service;
    return $graph;
}, 10, 2);

add_filter('wpseo_schema_webpage', function ($data) {
    if (! dm_schema_is_enabled_service()) {
        return $data;
    }

    $service_id = get_queried_object_id();

    $data['@type']        = array('WebPage', 'MedicalWebPage');
    $data['specialty']    = 'https://schema.org/Dentistry';
    $data['lastReviewed'] = get_the_modified_date('c', $service_id);

    $checked_id = dm_schema_doctor_id($service_id);
    if ($checked_id) {
        $data['reviewedBy'] = array('@id' => dm_schema_doctor_person_id($checked_id));
    }

    return $data;
});
