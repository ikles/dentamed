<?php

add_action('wp_head', function () {

    if (function_exists('dm_schema_use_legacy_organization_block') && !dm_schema_use_legacy_organization_block()) {
        return;
    }

    $phone = get_field('телефон', 'option');
    $email = get_field('email', 'option');
    $raw_address = get_field('адрес', 'option');
    $telegram = get_field('telegram', 'option');
    $whatsapp = get_field('whatsapp', 'option');
    $max = get_field('max', 'option');

    $messengers = [];
    if (!empty($telegram)) $messengers[] = $telegram;
    if (!empty($whatsapp)) $messengers[] = $whatsapp;
    if (!empty($max)) $messengers[] = $max;

    $street_address = 'ул.Советская д. 65, 2 этаж';
    if (!empty($raw_address) && trim($raw_address) !== '') {
        $street_address = trim($raw_address);
    }

    $schema_data = [
        '@context' => 'https://schema.org',
        '@type' => ['LocalBusiness', 'Dentist'], // Основной тип + специализация
        '@id' => 'https://dentamed-sochi.ru/#organization',
        'name' => 'Стоматологическая клиника Дент-А-Мед в Сочи',
        'image' => 'https://dentamed-sochi.ru/wp-content/themes/dentamed/images/logo.svg',
        'description' => 'Стоматология «Дент-А-Мед» — современная профессиональная зубная клиника с полным спектром услуг: от лечения и протезирования до эстетической стоматологии.',
        'url' => 'https://dentamed-sochi.ru/',
        'telephone' => $phone,
        'email' => $email,
        'priceRange' => '$$', // Укажите ценовой диапазон ($-$$$$)

        // Контактная информация
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => $phone,
            'contactType' => 'customer service',
            'availableLanguage' => ['Russian']
        ],

        // Адрес
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $street_address,
            'addressLocality' => 'Сочи',
            'addressRegion' => 'Краснодарский край',
            'postalCode' => '354000',
            'addressCountry' => 'RU'
        ],

        // График работы
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '09:00',
                'closes' => '19:00'
            ]
        ],

        // Медицинская информация (необязательно, но полезно)
        'medicalSpecialty' => 'Dentistry',

        // Услуги (используем стандартное свойство для LocalBusiness)
        'makesOffer' => [
            ['@type' => 'Offer', 'name' => 'Лечение зубов', 'description' => 'Лечение зубов'],
            ['@type' => 'Offer', 'name' => 'Лечение кариеса', 'description' => 'Лечение кариеса'],
            ['@type' => 'Offer', 'name' => 'Лечение зубов под микроскопом', 'description' => 'Лечение зубов под микроскопом'],
            ['@type' => 'Offer', 'name' => 'Лечение пульпита', 'description' => 'Лечение пульпита'],
            ['@type' => 'Offer', 'name' => 'Имплантация зубов', 'description' => 'Имплантация зубов'],
            ['@type' => 'Offer', 'name' => 'Имплантация зубов Dio Implant', 'description' => 'Имплантация зубов Dio Implant'],
            ['@type' => 'Offer', 'name' => 'Имплантация зубов All-on-4', 'description' => 'Имплантация зубов All-on-4'],
            ['@type' => 'Offer', 'name' => 'Протезирование зубов', 'description' => 'Протезирование зубов'],
            ['@type' => 'Offer', 'name' => 'Несъемное протезирование', 'description' => 'Несъемное протезирование'],
            ['@type' => 'Offer', 'name' => 'Съемное протезирование', 'description' => 'Съемное протезирование'],
            ['@type' => 'Offer', 'name' => 'Коронка на зуб', 'description' => 'Коронка на зуб'],
            ['@type' => 'Offer', 'name' => 'Виниры', 'description' => 'Виниры'],
            ['@type' => 'Offer', 'name' => 'Композитные виниры', 'description' => 'Композитные виниры'],
            ['@type' => 'Offer', 'name' => 'Керамические виниры', 'description' => 'Керамические виниры'],
            ['@type' => 'Offer', 'name' => 'Профессиональная чистка зубов', 'description' => 'Профессиональная чистка зубов'],
            ['@type' => 'Offer', 'name' => 'Ультразвуковая чистка зубов', 'description' => 'Ультразвуковая чистка зубов'],
            ['@type' => 'Offer', 'name' => 'Хирургическая стоматология', 'description' => 'Хирургическая стоматология'],
            ['@type' => 'Offer', 'name' => 'Удаление зуба мудрости', 'description' => 'Удаление зуба мудрости'],
            ['@type' => 'Offer', 'name' => 'Удаление зуба', 'description' => 'Удаление зуба'],
            ['@type' => 'Offer', 'name' => 'Исправление прикуса', 'description' => 'Исправление прикуса'],
            ['@type' => 'Offer', 'name' => 'Отбеливание зубов', 'description' => 'Отбеливание зубов'],
            ['@type' => 'Offer', 'name' => 'Реставрация зубов', 'description' => 'Реставрация зубов'],
            ['@type' => 'Offer', 'name' => 'Диагностика', 'description' => 'Диагностика'],
            ['@type' => 'Offer', 'name' => 'Гнатология', 'description' => 'Гнатология'],
            ['@type' => 'Offer', 'name' => 'Спортивные капы', 'description' => 'Спортивные капы']
        ],

        // Социальные сети и мессенджеры
        'sameAs' => $messengers
    ];

    if (!is_singular('doctor') && !is_singular('services') && !is_singular('post')) {
        echo '<script type="application/ld+json">' . json_encode($schema_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }
});


/*************************/
/*************************/
/*************************/
/*************************/
/*************************/
/*************************/
/*************************/

// Поле «Длительность видео» в группе ACF «Видео»
// Добавляем поле к полям группы, не превращая её в локальную (иначе поля из БД пропадают)
add_filter('acf/load_fields', function ($fields, $parent) {
    if (empty($parent['key']) || $parent['key'] !== 'group_698dbdda7bdca') {
        return $fields;
    }
    foreach ($fields as $field) {
        if (isset($field['name']) && $field['name'] === 'video_duration') {
            return $fields;
        }
    }
    $fields[] = acf_get_valid_field([
        'key'          => 'field_video_duration',
        'label'        => 'Длительность видео',
        'name'         => 'video_duration',
        'type'         => 'text',
        'instructions' => 'Формат мм:сс или чч:мм:сс, например 2:35',
        'placeholder'  => '2:35',
        'parent'       => 'group_698dbdda7bdca',
        'menu_order'   => 99,
    ]);
    return $fields;
}, 10, 2);

// «2:35» / «1:02:35» / «155» → ISO 8601 (PT2M35S)
function dentamed_duration_to_iso($value)
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }
    if (preg_match('/^PT/i', $value)) {
        return strtoupper($value);
    }
    $parts = array_map('intval', explode(':', $value));
    $seconds = 0;
    foreach ($parts as $part) {
        $seconds = $seconds * 60 + $part;
    }
    if ($seconds <= 0) {
        return '';
    }
    $h = intdiv($seconds, 3600);
    $m = intdiv($seconds % 3600, 60);
    $s = $seconds % 60;
    return 'PT' . ($h ? $h . 'H' : '') . ($m ? $m . 'M' : '') . ($s ? $s . 'S' : '');
}

// VideoObject для записи типа video
function dentamed_get_video_object($video_post)
{
    $video_post = get_post($video_post);
    if (!$video_post) {
        return null;
    }
    $id = $video_post->ID;

    $embed_url = '';
    $embed_code = html_entity_decode((string) get_field('videodzen', $id));
    if (preg_match('/src=["\']([^"\']+)["\']/', $embed_code, $m)) {
        $embed_url = $m[1];
    } elseif (filter_var(trim($embed_code), FILTER_VALIDATE_URL)) {
        $embed_url = trim($embed_code);
    }
    if (strpos($embed_url, '//') === 0) {
        $embed_url = 'https:' . $embed_url;
    }

    $thumbnail = get_the_post_thumbnail_url($id, 'full');
    if (!$embed_url || !$thumbnail) {
        return null;
    }

    $name = wp_strip_all_tags(get_the_title($id));
    $description = get_post_meta($id, '_yoast_wpseo_metadesc', true);
    if (!$description) {
        $description = wp_trim_words(wp_strip_all_tags(strip_shortcodes($video_post->post_excerpt ?: $video_post->post_content)), 30);
    }
    if (!$description) {
        $description = $name . ' — видео стоматологической клиники «Дент-А-Мед» в Сочи.';
    }

    $video = [
        '@type'        => 'VideoObject',
        'name'         => $name,
        'description'  => $description,
        'thumbnailUrl' => $thumbnail,
        'uploadDate'   => get_the_date('c', $id),
        'embedUrl'     => $embed_url,
        'url'          => get_permalink($id),
    ];
    $duration = dentamed_duration_to_iso(get_field('video_duration', $id));
    if ($duration) {
        $video['duration'] = $duration;
    }
    return $video;
}

// Разметка VideoObject: страница видео и категория «Видео»
add_action('wp_head', 'add_video_schema_json_ld');
function add_video_schema_json_ld()
{
    $videos = [];

    if (is_singular('video')) {
        $video = dentamed_get_video_object(get_queried_object_id());
        if ($video) {
            $videos[] = $video;
        }
    } elseif (is_category(19)) {
        $ids = get_posts([
            'post_type'      => 'video',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'cat'            => 19,
            'fields'         => 'ids',
        ]);
        foreach ($ids as $id) {
            $video = dentamed_get_video_object($id);
            if ($video) {
                $videos[] = $video;
            }
        }
    }

    if (!$videos) {
        return;
    }

    $schema = count($videos) === 1
        ? ['@context' => 'https://schema.org'] + $videos[0]
        : ['@context' => 'https://schema.org', '@graph' => $videos];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}

// Schema.org для страницы врача (single-doctor) – финальная версия с VideoObject
add_action('wp_head', 'add_doctor_schema_json_ld');
function add_doctor_schema_json_ld()
{
    if (!is_singular('doctor')) {
        return;
    }

    if (function_exists('dm_schema_is_enabled_doctor') && dm_schema_is_enabled_doctor()) {
        return;
    }

    global $post;
    $doctor_id = $post->ID;

    $name = get_the_title($doctor_id);
    $permalink = get_permalink($doctor_id);

    // Описание
    $description = get_post_meta($doctor_id, '_yoast_wpseo_metadesc', true);
    if (!$description) {
        $description = wp_trim_words(get_the_excerpt($doctor_id), 25);
    }
    if (!$description) {
        $description = 'Стоматолог ' . $name . '. Запись на прием в клинике «Дент-А-Мед» в Сочи.';
    }

    // Цена
    $price = get_field('цена_приема', $doctor_id);
    $fid_price = get_field('fid_price', $doctor_id);
    $price_str = $price ?: $fid_price;

    // Фото врача (ImageObject)
    $image_data = [];
    if (has_post_thumbnail($doctor_id)) {
        $thumbnail_id = get_post_thumbnail_id($doctor_id);
        $image_url = wp_get_attachment_image_url($thumbnail_id, 'full');
        $image_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
        if (!$image_alt) {
            $image_alt = $name;
        }
        $image_data = [
            '@type' => 'ImageObject',
            'contentUrl' => esc_url($image_url),
            'caption' => esc_attr($image_alt),
        ];
    }

    // === VideoObject (если есть) ===
    $video_data = null;
    $video_posts = get_field('видео_визитка', $doctor_id);
    if ($video_posts && is_array($video_posts) && !empty($video_posts)) {
        $video_post = $video_posts[0];
        setup_postdata($video_post);
        $video_title = get_the_title($video_post);
        $video_description = wp_trim_words(get_the_excerpt($video_post), 20);
        $video_thumbnail = get_the_post_thumbnail_url($video_post, 'full');
        $video_embed_code = get_field('videodzen', $video_post->ID);
        $embed_url = '';
        if ($video_embed_code) {
            if (preg_match('/src="([^"]+)"/', $video_embed_code, $matches)) {
                $embed_url = $matches[1];
            } elseif (filter_var($video_embed_code, FILTER_VALIDATE_URL)) {
                $embed_url = $video_embed_code;
            }
        }
        if ($embed_url) {
            $video_data = [
                '@type' => 'VideoObject',
                'name' => esc_html($video_title),
                'description' => esc_html($video_description),
                'thumbnailUrl' => esc_url($video_thumbnail),
                'embedUrl' => esc_url($embed_url),
                'uploadDate' => get_the_date('c', $video_post->ID),
            ];
        }
        wp_reset_postdata();
    }

    // === Physician (без video) ===
    $physician = [
        '@type' => 'Physician',
        '@id' => $permalink . '#physician',
        'name' => esc_html($name),
        'url' => $permalink,
        'description' => esc_html($description),
    ];

    // Специализация (преобразуем в ссылки)
    $specializations_raw = get_field('специализации', $doctor_id);
    if ($specializations_raw) {
        $spec_lower = mb_strtolower($specializations_raw);
        if (strpos($spec_lower, 'стоматолог') !== false || strpos($spec_lower, 'ортопед') !== false) {
            $physician['medicalSpecialty'] = 'https://schema.org/Dentistry';
        } elseif (strpos($spec_lower, 'хирург') !== false) {
            $physician['medicalSpecialty'] = 'https://schema.org/Surgical';
        }
    }

    if ($price_str) {
        $physician['priceRange'] = esc_html($price_str);
    }
    if (!empty($image_data)) {
        $physician['image'] = $image_data;
    }


    // === ProfilePage с возможным VideoObject ===
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        '@id' => $permalink . '#profilepage',
        'url' => $permalink,
        'mainEntity' => $physician,
    ];

    // Добавляем видео на уровне страницы, если оно есть
    if ($video_data) {
        $schema['video'] = $video_data;
    }

    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
}



// Schema.org для страницы услуги (single-services) – исправленная версия
add_action('wp_head', 'add_service_schema_json_ld');
function add_service_schema_json_ld()
{
    if (!is_singular('services')) {
        return;
    }

    if (function_exists('dm_schema_is_enabled_service') && dm_schema_is_enabled_service()) {
        return;
    }

    global $post;
    $service_id = $post->ID;
    $permalink = get_permalink($service_id);
    $title = get_the_title($service_id);
    $description = wp_trim_words(get_the_excerpt($service_id), 30) ?: wp_trim_words($post->post_content, 30);

    // --- 1. MedicalWebPage (обёртка) ---
    $medical_webpage = [
        '@type' => 'MedicalWebPage',
        '@id' => $permalink . '#webpage',
        'url' => $permalink,
        'name' => esc_html($title),
        'description' => esc_html($description),
        'inLanguage' => 'ru-RU',
    ];

    // --- 2. Service (основная сущность) – без свойства physician ---
    $service = [
        '@type' => 'Service',
        '@id' => $permalink . '#service',
        'name' => esc_html($title),
        'description' => esc_html($description),
        'url' => $permalink,
        'provider' => [
            '@type' => 'MedicalOrganization',
            'name' => 'Дент-А-Мед',
            'address' => 'г. Сочи, ул. Советская, д. 65, 2 этаж',
            'telephone' => get_field('телефон', 'option'), // динамически из опций
            'url' => home_url(),
        ],
    ];

    // --- 3. Offers (цены) – без изменений ---
    $offers = [];
    if (function_exists('get_prices_for_current_page')) {
        $prices_data = get_prices_for_current_page();
    } else {
        $prices_data = get_field('цены_список', $service_id);
    }

    if ($prices_data && is_array($prices_data) && isset($prices_data[0]['услуга'])) {
        foreach ($prices_data as $price_item) {
            $price_str = preg_replace('/[^0-9]/', '', $price_item['цена']);
            if ($price_str) {
                $offer = [
                    '@type' => 'Offer',
                    'name' => esc_html($price_item['услуга']),
                    'price' => (int) $price_str,
                    'priceCurrency' => 'RUB',
                    'availability' => 'https://schema.org/InStock',
                ];
                if (!empty($price_item['старая_цена'])) {
                    $old_price_str = preg_replace('/[^0-9]/', '', $price_item['старая_цена']);
                    if ($old_price_str) {
                        $offer['priceSpecification'] = [
                            '@type' => 'UnitPriceSpecification',
                            'price' => (int) $price_str,
                            'priceCurrency' => 'RUB',
                            'referencePrice' => (int) $old_price_str,
                        ];
                    }
                }
                $offers[] = $offer;
            }
        }
    }
    if (!empty($offers)) {
        $service['offers'] = $offers;
    }

    // --- 4. Врачи (Physician) – отдельные сущности в @graph, с корректным medicalSpecialty ---
    $physician_entities = [];
    $doctors = get_field('врачи_список', $service_id);
    if (!$doctors || empty($doctors)) {
        $doctors_query = new WP_Query([
            'post_type' => 'doctor',
            'posts_per_page' => 6,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'post_status' => 'publish',
        ]);
        $doctors = $doctors_query->have_posts() ? $doctors_query->posts : [];
    } elseif (is_array($doctors)) {
        $doctors = array_map(function ($doc) {
            return is_numeric($doc) ? get_post($doc) : $doc;
        }, $doctors);
    }

    // Добавляем проверенного врача
    $checked_doctor = get_field('выберите_врача', $service_id);
    if ($checked_doctor && is_array($checked_doctor) && !empty($checked_doctor)) {
        $checked_doctor = $checked_doctor[0];
        $exists = false;
        foreach ($doctors as $doc) {
            if ($doc->ID == $checked_doctor->ID) $exists = true;
        }
        if (!$exists) {
            $doctors[] = $checked_doctor;
        }
    }

    foreach ($doctors as $doctor) {
        $doctor_id = $doctor->ID;
        $doctor_name = get_the_title($doctor_id);
        $doctor_url = get_permalink($doctor_id);
        $doctor_specialty_raw = get_field('специализации', $doctor_id);

        // Преобразуем строку специализации в допустимые URL medicalSpecialty
        $medical_specialties = [];
        if ($doctor_specialty_raw) {
            $spec_lower = mb_strtolower($doctor_specialty_raw);
            if (strpos($spec_lower, 'стоматолог') !== false || strpos($spec_lower, 'ортопед') !== false) {
                $medical_specialties[] = 'https://schema.org/Dentistry';
            }
            if (strpos($spec_lower, 'хирург') !== false) {
                $medical_specialties[] = 'https://schema.org/Surgical';
            }
            // Добавьте другие соответствия по необходимости
            if (empty($medical_specialties)) {
                $medical_specialties[] = 'https://schema.org/Dentistry'; // fallback
            }
        }

        $physician_data = [
            '@type' => 'Physician',
            '@id' => $doctor_url . '#physician',
            'name' => esc_html($doctor_name),
            'url' => $doctor_url,
        ];

        if (!empty($medical_specialties)) {
            $physician_data['medicalSpecialty'] = $medical_specialties;
        }

        $doctor_image = '';
        if (has_post_thumbnail($doctor_id)) {
            $doctor_image = get_the_post_thumbnail_url($doctor_id, 'full');
            $physician_data['image'] = [
                '@type' => 'ImageObject',
                'contentUrl' => esc_url($doctor_image),
                'caption' => esc_html($doctor_name),
            ];
        }

        $physician_entities[] = $physician_data;
    }

    // --- 5. ImageObject для работ (портфолио) — берём ACF поле 'фото_до' ---
    $image_objects = [];
    $works = get_field('наши_работы_список', $service_id);

    // Fallback если поле не заполнено: берём последние 6 работ
    if (!$works || empty($works)) {
        $works_query = new WP_Query([
            'post_type'      => 'portfolio',
            'posts_per_page' => 6,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'post_status'    => 'publish',
        ]);
        if ($works_query->have_posts()) {
            $works = $works_query->posts;
        }
    } elseif (is_array($works)) {
        // Преобразуем ID работ в объекты
        $works = array_map(function ($item) {
            return is_numeric($item) ? get_post($item) : $item;
        }, $works);
    }

    if ($works && !empty($works)) {
        foreach ($works as $work) {
            // Получаем изображение из ACF поля 'фото_до'
            $photo_before = get_field('фото_до', $work->ID);
            if ($photo_before) {
                // Если ACF возвращает массив (содержит 'url', 'alt', 'sizes' и т.д.)
                if (is_array($photo_before) && isset($photo_before['url'])) {
                    $image_url = $photo_before['url'];
                    $image_alt = $photo_before['alt'] ?: get_the_title($work->ID);
                } else {
                    // Если возвращает только URL
                    $image_url = $photo_before;
                    $image_alt = get_the_title($work->ID);
                }

                $image_objects[] = [
                    '@type' => 'ImageObject',
                    'contentUrl' => esc_url($image_url),
                    'caption' => esc_html($image_alt),
                ];
            }
        }
    }

    if (!empty($image_objects)) {
        $service['image'] = $image_objects;
    }

    // --- 6. FAQPage ---
    $faq_items = [];
    $faqs = get_field('faq', $service_id);
    if ($faqs && is_array($faqs)) {
        foreach ($faqs as $faq) {
            $faq_items[] = [
                '@type' => 'Question',
                'name' => esc_html($faq['вопрос']),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => wp_kses_post($faq['ответ']),
                ],
            ];
        }
    }
    $faq_page = null;
    if (!empty($faq_items)) {
        $faq_page = [
            '@type' => 'FAQPage',
            '@id' => $permalink . '#faq',
            'mainEntity' => $faq_items,
        ];
    }

    // --- 7. Собираем @graph: MedicalWebPage, Service, все Physician, FAQPage ---
    $graph = [$medical_webpage, $service];
    $graph = array_merge($graph, $physician_entities);
    if ($faq_page) {
        $graph[] = $faq_page;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];

    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
}





// Schema.org для страниц статей (single.php)
add_action('wp_head', 'add_article_schema_json_ld');
function add_article_schema_json_ld()
{
    if (!is_singular('post')) {
        return;
    }

    if (function_exists('dm_schema_is_enabled_post') && dm_schema_is_enabled_post()) {
        return;
    }

    global $post;
    $post_id = $post->ID;
    $permalink = get_permalink($post_id);
    $title = get_the_title($post_id);
    $excerpt = wp_trim_words(get_the_excerpt($post_id), 40) ?: wp_trim_words($post->post_content, 40);
    $date_published = get_the_date('c', $post_id);
    $date_modified = get_the_modified_date('c', $post_id);
    $author_name = get_the_author_meta('display_name', $post->post_author);
    $author_url = get_author_posts_url($post->post_author);

    $doctor_name = get_the_title($doctor_id);
    $doctor_url = get_permalink($doctor_id);
    // --- 1. Основной тип Article (BlogPosting) ---
    $article = [
        '@type' => 'Article',
        '@id' => $permalink . '#article',
        'headline' => esc_html($title),
        'description' => esc_html($excerpt),
        'url' => $permalink,
        'datePublished' => $date_published,
        'dateModified' => $date_modified,
        'author' => [
            '@type' => 'Person',
            '@id' => $doctor_url . '#person',
            'name' => esc_html($doctor_name),
            'url' => esc_url($doctor_url),
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Дент-А-Мед',
            'url' => home_url(),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => get_template_directory_uri() . '/images/logo.svg',
            ],
        ],
    ];

    // --- 2. ImageObject для главного изображения (featured image) ---
    if (has_post_thumbnail($post_id)) {
        $thumb_id = get_post_thumbnail_id($post_id);
        $thumb_url = wp_get_attachment_image_url($thumb_id, 'full');
        $thumb_alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
        $article['image'] = [
            '@type' => 'ImageObject',
            'contentUrl' => esc_url($thumb_url),
            'caption' => esc_html($thumb_alt ?: $title),
        ];
    }

    // --- 3. Person для проверяющего врача (поле ACF "выберите_врача") ---
    $checked_doctor = get_field('выберите_врача', $post_id);
    $person_entity = null;

    if ($checked_doctor) {
        // Преобразуем в объект ID или массив
        if (is_array($checked_doctor) && !empty($checked_doctor)) {
            $doctor = $checked_doctor[0];
        } elseif (is_object($checked_doctor)) {
            $doctor = $checked_doctor;
        } elseif (is_numeric($checked_doctor)) {
            $doctor = get_post($checked_doctor);
        } else {
            $doctor = null;
        }

        if ($doctor && is_object($doctor)) {
            $doctor_id = $doctor->ID;
            $doctor_name = get_the_title($doctor_id);
            $doctor_position = get_field('должность', $doctor_id) ?: get_field('fid_spec', $doctor_id);
            $doctor_url = get_permalink($doctor_id);
            $doctor_image = null;

            // Изображение врача (сначала ACF, потом миниатюра)
            $doctor_image_acf = get_field('изображение_врача', $doctor_id);
            if ($doctor_image_acf && is_array($doctor_image_acf)) {
                $doctor_image = $doctor_image_acf['sizes']['prove'] ?? $doctor_image_acf['url'];
            } elseif (has_post_thumbnail($doctor_id)) {
                $doctor_image = get_the_post_thumbnail_url($doctor_id, 'prove');
            }

            $person_data = [
                '@type' => 'Person',
                '@id' => $doctor_url . '#person',
                'name' => esc_html($doctor_name),
                'url' => esc_url($doctor_url),
            ];
            if ($doctor_position) {
                $person_data['jobTitle'] = esc_html($doctor_position);
            }
            if ($doctor_image) {
                $person_data['image'] = [
                    '@type' => 'ImageObject',
                    'contentUrl' => esc_url($doctor_image),
                    'caption' => esc_html($doctor_name),
                ];
            }
            $person_entity = $person_data;
        }
    }

    // --- 4. FAQPage для блока часто задаваемых вопросов (поле ACF "faq") ---
    $faq_items = get_field('faq', $post_id);
    $faq_page_entity = null;

    if ($faq_items && is_array($faq_items)) {
        $questions = [];
        foreach ($faq_items as $faq) {
            if (!empty($faq['вопрос']) && !empty($faq['ответ'])) {
                $questions[] = [
                    '@type' => 'Question',
                    'name' => esc_html($faq['вопрос']),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => wp_kses_post($faq['ответ']),
                    ],
                ];
            }
        }
        if (!empty($questions)) {
            $faq_page_entity = [
                '@type' => 'FAQPage',
                '@id' => $permalink . '#faq',
                'mainEntity' => $questions,
            ];
        }
    }

    // --- 5. Собираем @graph ---
    $graph = [$article];
    if ($person_entity) {
        $graph[] = $person_entity;
    }
    if ($faq_page_entity) {
        $graph[] = $faq_page_entity;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];

    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
