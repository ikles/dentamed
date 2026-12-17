<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post();




        // Получаем все поля ACF
        $first_image = get_field('первый_изображение');
        $first_title = get_field('первый_заголовок') ?: get_the_title();
        $first_text  = get_field('первый_текст');
        $prices      = get_field('цены_список');
        $service_icon  = get_field('иконка_услуги');
        $service_title = get_field('заголовок_услуги') ?: get_the_title();
        $includes      = get_field('что_включает_список');
        $checked_doctor = get_field('выберите_врача');
        $faqs          = get_field('faq');

        // Определяем, является ли текущая страница родительской или дочерней
        $current_post_id = get_the_ID();
        $parent_id = wp_get_post_parent_id($current_post_id);
        $is_child = $parent_id > 0;

        /**
         * Собираем картинки:
         * - $bg_url: для background-image (hero)
         * - $mobile_url: для <img> на мобилке (screenmobile)
         */
        $bg_url = '';
        $mobile_url = '';

        // 1) Если есть миниатюра (featured image)
        if (has_post_thumbnail()) {
            $bg_url     = get_the_post_thumbnail_url(get_the_ID(), 'hero');
            $mobile_url = get_the_post_thumbnail_url(get_the_ID(), 'screenmobile');

            // на случай если screenmobile не сгенерирован — fallback на hero
            if (!$mobile_url) {
                $mobile_url = $bg_url;
            }

            // 2) Иначе пробуем ACF картинку
        } elseif ($first_image) {
            // Если ACF возвращает массив (обычно так и есть)
            if (is_array($first_image)) {
                // hero
                if (!empty($first_image['sizes']['hero'])) {
                    $bg_url = $first_image['sizes']['hero'];
                } elseif (!empty($first_image['url'])) {
                    $bg_url = $first_image['url'];
                }

                // screenmobile
                if (!empty($first_image['sizes']['screenmobile'])) {
                    $mobile_url = $first_image['sizes']['screenmobile'];
                } else {
                    $mobile_url = $bg_url;
                }
            } else {
                // Если вдруг ACF возвращает URL строкой
                $bg_url = $first_image;
                $mobile_url = $first_image;
            }
        }
?>

        <!-- Первый экран (герой) -->
        <section class="screen posr">
            <div class="screen-slider">
                <div class="slide">
                    <div class="screen-item posr pt-70 pb-100" style="min-height: 619px">

                        <?php if ($bg_url) : ?>
                            <div class="screen-item-bg w-full h-full absolute start cover img-full z-2 skip-lazy"
                                style="background-image: url(<?php echo esc_url($bg_url); ?>)">

                                <?php if ($mobile_url) : ?>
                                    <img src="<?php echo esc_url($mobile_url); ?>"
                                        class="hide block_550 mb-20 skip-lazy"
                                        width="550" height="350"
                                        fetchpriority="high"
                                        loading="eager"
                                        alt="<?php echo esc_attr($first_title); ?>">
                                <?php endif; ?>

                            </div>
                        <?php endif; ?>

                        <div class="wrap">
                            <div class="screen-item-post grid gap-25 posr z-3" style="max-width: 878px">
                                <h1 class="title fz52 bold"><?php echo esc_html($first_title); ?></h1>

                                <?php if ($first_text) : ?>
                                    <div class="txt fz20 fw500 mb-25">
                                        <?php echo wp_kses_post($first_text); ?>
                                    </div>
                                <?php endif; ?>
                                <?php
                                $current_service_id = get_the_ID();

                                $args = [
                                    'post_type'      => 'sale',
                                    'posts_per_page' => -1,
                                ];

                                $query = new WP_Query($args);

                                ob_start();
                                if ($query->have_posts()) :
                                    while ($query->have_posts()) : $query->the_post();

                                        $services = get_field('список_услуг_в_которых_показывается_акция_на_первом_экране');

                                        if ($services) :
                                            foreach ($services as $service) :

                                                if ($service->ID == $current_service_id) :

                                                    // Берём заголовок баннера или fallback на заголовок поста
                                                    $title = get_field('заголовок_акции_в_банере') ?: get_the_title();
                                ?>

                                                    <div class="flex">
                                                        <a href="<?php the_permalink(); ?>" class="promo-banner-link fz20 bold red dif aic gap-15">

                                                            <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" viewBox="0 0 46 46" fill="none">
                                                                <path d="M18.0262 5.5526C19.4136 4.3699 21.177 3.72028 23 3.72028C24.823 3.72028 26.5864 4.3699 27.9737 5.5526L28.6944 6.16593C29.3077 6.68918 30.0725 7.00543 30.8756 7.0706L31.8205 7.14535C33.6378 7.29001 35.3442 8.07756 36.6333 9.36669C37.9224 10.6558 38.71 12.3622 38.8547 14.1795L38.9275 15.1244C38.992 15.9286 39.3086 16.6918 39.8322 17.3056L40.4474 18.0263C41.6301 19.4136 42.2797 21.177 42.2797 23C42.2797 24.8231 41.6301 26.5864 40.4474 27.9738L39.8341 28.6925C39.3089 29.3058 38.9907 30.0725 38.9275 30.8756L38.8527 31.8205C38.7077 33.6372 37.9202 35.3429 36.6315 36.6316C35.3428 37.9203 33.6372 38.7077 31.8205 38.8528L30.8756 38.9275C30.0706 38.9927 29.3077 39.3089 28.6944 39.8322L27.9737 40.4474C26.5864 41.6301 24.823 42.2798 23 42.2798C21.177 42.2798 19.4136 41.6301 18.0262 40.4474L17.3056 39.8322C16.6918 39.3086 15.9285 38.992 15.1244 38.9275L14.1795 38.8528C12.3624 38.7082 10.6563 37.9209 9.36725 36.6321C8.07816 35.3434 7.29042 33.6375 7.14532 31.8205L7.07057 30.8756C7.00698 30.071 6.69106 29.307 6.16782 28.6925L5.55449 27.9718C4.37179 26.5845 3.72217 24.8211 3.72217 22.9981C3.72217 21.1751 4.37179 19.4117 5.55449 18.0243L6.16782 17.3056C6.69068 16.6916 7.00658 15.9283 7.07057 15.1244L7.14724 14.1795C7.2919 12.3622 8.07945 10.6558 9.36858 9.36669C10.6577 8.07756 12.364 7.29001 14.1814 7.14535L15.1244 7.06868C15.9281 7.00524 16.6913 6.69002 17.3056 6.16785L18.0262 5.5526ZM30.1051 15.893C29.7456 15.5337 29.2582 15.3318 28.75 15.3318C28.2418 15.3318 27.7543 15.5337 27.3949 15.893L15.8949 27.393C15.5353 27.7524 15.3331 28.2399 15.3329 28.7484C15.3328 29.2568 15.5346 29.7445 15.8939 30.1041C16.2533 30.4638 16.7409 30.6659 17.2493 30.6661C17.7577 30.6663 18.2454 30.4645 18.6051 30.1051L30.1051 18.6051C30.2833 18.4271 30.4247 18.2157 30.5211 17.983C30.6176 17.7503 30.6672 17.5009 30.6672 17.2491C30.6672 16.9972 30.6176 16.7478 30.5211 16.5151C30.4247 16.2824 30.2833 16.071 30.1051 15.893ZM27.7917 24.9167C27.0292 24.9167 26.2979 25.2196 25.7587 25.7587C25.2196 26.2979 24.9167 27.0292 24.9167 27.7917C24.9167 28.5542 25.2196 29.2854 25.7587 29.8246C26.2979 30.3638 27.0292 30.6667 27.7917 30.6667C28.5542 30.6667 29.2854 30.3638 29.8246 29.8246C30.3638 29.2854 30.6667 28.5542 30.6667 27.7917C30.6667 27.0292 30.3638 26.2979 29.8246 25.7587C29.2854 25.2196 28.5542 24.9167 27.7917 24.9167ZM18.2083 15.3333C17.4458 15.3333 16.7146 15.6362 16.1754 16.1754C15.6362 16.7146 15.3333 17.4458 15.3333 18.2083C15.3333 18.9708 15.6362 19.7021 16.1754 20.2413C16.7146 20.7804 17.4458 21.0833 18.2083 21.0833C18.9708 21.0833 19.7021 20.7804 20.2413 20.2413C20.7804 19.7021 21.0833 18.9708 21.0833 18.2083C21.0833 17.4458 20.7804 16.7146 20.2413 16.1754C19.7021 15.6362 18.9708 15.3333 18.2083 15.3333Z" fill="#F64E1B" />
                                                            </svg>

                                                            <?php echo esc_html($title); ?>

                                                        </a>
                                                    </div>

                                <?php
                                                endif;

                                            endforeach;
                                        endif;

                                    endwhile;

                                    wp_reset_postdata();
                                endif;

                                $promo_banners = trim(ob_get_clean());
                                if ($promo_banners) {
                                    echo '<div class="promo-banner fz20 bold bg-fff round-15 p-20">' . $promo_banners . '</div>';
                                }
                                ?>
                                <div class="button flex gap-25">
                                    <a href="#order" class="btn btn-blue btn-60 flex aic jcc fz18 fw600 js_open_popup">
                                        Записаться на прием
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Навигация по услуге -->
        <?php if ($is_child) : ?>
            <section class="screen-service bg-blue2 pb-50<?php if (get_field('контент_страницы')) { ?> mb-50<?php } ?>">
            <?php else : ?>
                <section class="screen-service bg-blue2 pb-50 mb-50">
                <?php endif; ?>
                <div class="wrap">
                    <ul class="service-nav bg-fff flex fxww gap-10 center p-35 fz18 fw600 lh130 mb-45" style="border-bottom: 2px solid #386A96;">
                        <?php if (get_field('заголовок_цен')): ?>
                            <li class="block fxg">
                                <a href="#price" class="service-nav-link pointer def">Цены</a>
                            </li>
                        <?php endif; ?>
                        <li class="block fxg">
                            <a href="#sales" class="service-nav-link pointer def">Акции</a>
                        </li>
                        <li class="block fxg">
                            <a href="#doctors" class="service-nav-link pointer def">Наши специалисты</a>
                        </li>
                        <li class="block fxg">
                            <a href="#works" class="service-nav-link pointer def">Наши работы</a>
                        </li>
                        <li class="block fxg">
                            <a href="#reviews" class="service-nav-link pointer def">Отзывы</a>
                        </li>
                        <?php if ($faqs) : ?>
                            <li class="block fxg">
                                <a href="#faq" class="service-nav-link pointer def">Частые вопросы</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    <?php if (get_field('заголовок_перед_контентом')) { ?>
                        <div class="fz40 bold mb-40"><?php the_field('заголовок_перед_контентом'); ?></div>
                    <?php } ?>

                    <!-- Дочерние услуги (подуслуги) - только для родительских страниц -->
                    <?php if (!$is_child) : ?>
                        <?php
                        // Получаем дочерние услуги текущей услуги
                        $child_services = get_posts(array(
                            'post_parent' => get_the_ID(),
                            'post_type' => 'services',
                            'post_status' => 'publish',
                            'posts_per_page' => -1,
                            'orderby' => 'menu_order',
                            'order' => 'ASC'
                        ));

                        if ($child_services) : ?>
                            <div class="service-list-box">
                                <ul class="service-list grid grid-col-4 gap-30 fz20 bold<?php if (count($child_services) > 4) : ?> mb-35<?php endif; ?>">
                                    <?php foreach ($child_services as $child_service) :
                                        // Получаем ACF поля для дочерней услуги
                                        $child_icon = get_field('иконка_услуги', $child_service->ID);
                                        $child_title = get_field('заголовок_услуги', $child_service->ID) ?: $child_service->post_title;

                                        // Формируем URL для картинки
                                        $image_url = '';
                                        if ($child_icon) {
                                            if (is_array($child_icon) && isset($child_icon['url'])) {
                                                $image_url = $child_icon['url'];
                                            } elseif (is_string($child_icon)) {
                                                $image_url = $child_icon;
                                            }
                                        }
                                    ?>
                                        <li class="block">
                                            <a href="<?php echo get_permalink($child_service->ID); ?>" class="service-home-item posr flex aic def round-30 oh p-30 cover" style="height: 108px;<?php echo $image_url ? ' background-image: url(' . esc_url($image_url) . ');' : ''; ?>">
                                                <span class="name tr flex aic jcsb gap-20 posr w-full z-3">
                                                    <?php echo esc_html($child_title); ?>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/images/arrow-service.svg" width="36" height="36" alt="Открыть <?php echo esc_attr($child_title); ?>">
                                                </span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if (count($child_services) > 4) : ?>
                                <button type="button" class="show_service_list btn btn-boder flex aic jcc fz16 fw600 mb-45">Смотреть все</button>
                            <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Контент услуги -->
                        <div class="text grid gap-20 fz18 lh170">
                            <?php the_content(); ?>
                        </div>
                </div>
                </section>
                <?php if ($is_child) : ?>
                    <?php if (get_field('контент_страницы')) { ?>
                        <div class="wrap">
                            <div class="article-text last fz18 lh170  flex vert gap-25 h-blue mb-50">
                                <?php the_field('контент_страницы'); ?>
                            </div>
                        </div>
                    <?php } ?>
                <?php endif; ?>




                <?php if ($is_child) : ?>
                    <!-- Преимущества (из Общих настроек или услуги) -->
                    <?php
                    // Сначала проверяем, есть ли преимущества у текущей услуги
                    $service_advantages = get_field('преимущества_список');
                    $advantages_title = get_field('преимущества__заголовок') ?: 'Преимущества лечения в Дент-А-Мед';

                    // Если у услуги нет преимуществ, берем общие из настроек
                    if (empty($service_advantages)) {
                        $service_advantages = get_field('преимущества_список', 'option');
                        $advantages_title = get_field('преимущества__заголовок', 'option') ?: 'Преимущества лечения в Дент-А-Мед';
                    }

                    if ($service_advantages) : ?>
                        <section class="webest bg-blue2 pt-90 pb-100 mb-60 _0">
                            <div class="wrap">
                                <h2 class="fz40 bold mb-40">
                                    <?php if (get_field('преимущества_заголовок')) { ?><?php the_field('преимущества_заголовок'); ?><?php } else { ?><?php echo esc_html($advantages_title); ?><?php } ?>
                                </h2>
                                <div class="webest-row grid grid-col-2 gap-30 _2">
                                    <?php
                                    $advantage_count = 0;
                                    foreach ($service_advantages as $advantage) :
                                        $advantage_count++;

                                        // Проверяем структуру массива (может быть из ACF поля услуги или из настроек)
                                        $advantage_image = '';
                                        $advantage_text = '';

                                        if (is_array($advantage)) {
                                            // Если это массив из ACF (стандартная структура)
                                            if (isset($advantage['изображение'])) {
                                                $advantage_image = $advantage['изображение'];
                                            }
                                            if (isset($advantage['текст'])) {
                                                $advantage_text = $advantage['текст'];
                                            }
                                        } else {
                                            // Если это простой массив (резервный вариант)
                                            $advantage_text = $advantage;
                                        }
                                    ?>
                                        <div class="webest-item bg-fff p-30 round-25 border60 flex gap-10"
                                            <?php if (!empty($advantage_image)) :
                                                // Проверяем, является ли изображение массивом или строкой
                                                $image_url = is_array($advantage_image) ? ($advantage_image['url'] ?? '') : $advantage_image;
                                                if (!empty($image_url)) : ?>style="background-image: url(<?php echo esc_url($image_url); ?>)" <?php endif;
                                                                                                                                        endif; ?>>
                                            <div class="left" style="max-width: 400px">
                                                <div class="num bg-blue round-full flex aic jcc fff fz18 fw900 mb-35"><?php echo $advantage_count; ?></div>
                                                <div class="txt fz18 fw500">
                                                    <!--?php echo $advantage_text; ?-->
                                                    <?php echo str_replace('.', '', $advantage_text); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="wrap">

                    <!-- Цены -->
                    <?php
                    $prices = get_prices_for_current_page();

                    if ($prices !== false) :
                    ?>
                        <section id="price" class="service-price mb-60">
                            <h2 class="name-box fz40 bold mb-30">
                                <?php if (get_field('заголовок_цен')): ?>
                                    <?php the_field('заголовок_цен'); ?>
                                <?php else: ?>
                                    Цены на <?php the_title(); ?> в Дент-А-Мед
                                <?php endif; ?>
                            </h2>

                            <?php
                            // Определяем тип данных: новая система (из прайса) или старая (резерв)
                            $is_new_system = isset($prices[0]['type']); // Если есть поле 'type' - это из прайса

                            if ($is_new_system) :
                                // НОВАЯ СИСТЕМА (из общего прайса) - для всех страниц
                            ?>
                                <?php foreach ($prices as $price_item) : ?>
                                    <?php if ($price_item['type'] == 'subgroup' && !empty($price_item['title'])) : ?>
                                        <div class="service-price-table bg-blue2 round-25 fz16 fw500 mb-30">
                                            <div class="fz20 bold mt-15 ml-15 mb-20"><?php echo esc_html($price_item['title']); ?></div>
                                            <div class="subgroup-content">
                                                <!-- <?php echo apply_filters('the_content', $price_item['content']); ?> -->

                                                <?php echo add_offer_microdata_to_price_table(
                                                    apply_filters('the_content', $price_item['content'])
                                                ); ?>


                                            </div>
                                        </div>
                                    <?php elseif ($price_item['type'] == 'group') : ?>
                                        <div class="price-group-content mb-30">
                                            <div class="service-price-table bg-blue2 round-25 fz16 fw500">
                                                <!-- <?php echo apply_filters('the_content', $price_item['content']); ?> -->

                                                <?php echo add_offer_microdata_to_price_table(
                                                    apply_filters('the_content', $price_item['content'])
                                                ); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                            <?php else:
                                // РЕЗЕРВНЫЙ ВАРИАНТ (старые поля ACF) - только если не нашли в прайсе
                            ?>
                                <div class="service-price-table bg-blue2 round-25">
                                    <?php foreach ($prices as $price) : ?>
                                        <div class="tr flex aic jcsb fxww gap-10 fz16 fw500">
                                            <span class="fxg block"><?php echo esc_html($price['услуга']); ?></span>
                                            <span class="right flex aic gap-15">
                                                <?php if (!empty($price['старая_цена'])) : ?>
                                                    <span class="price-old"><?php echo esc_html($price['старая_цена']); ?></span>
                                                <?php endif; ?>
                                                <span class="bold blue"><?php echo esc_html($price['цена']); ?></span>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>
                    <?php endif; ?>


                    <?php
                    $current_service_id = get_the_ID();

                    $videodoctor_posts = get_posts([
                        'post_type'      => 'video',
                        'post_status'    => 'publish',
                        'posts_per_page' => -1,
                        'orderby'        => 'menu_order',
                        'order'          => 'ASC',
                        'meta_query'     => [
                            [
                                'key'     => 'в_каких_услугах_показывать',
                                'value'   => '"' . $current_service_id . '"',
                                'compare' => 'LIKE',
                            ]
                        ]
                    ]);

                    if ($videodoctor_posts): ?>
                        <div class="wrap">
                            <section class="video-doctor mb-90">
                                <div class="fz40 bold mb-30">Видео с врачом</div>
                                <!-- <div class="blog-category grid grid-col-4 gap-30"> -->
                                <div class="blog-category blog-category-slider slider">
                                    <?php foreach ($videodoctor_posts as $post): setup_postdata($post);
                                        $countvideo++; ?>
                                        <div class="slide">
                                            <?php include(TEMPLATEPATH . '/inc/video-loop-popup.php'); ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        </div>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>

                    <!-- Что включает в себя -->
                    <?php if ($includes) : ?>
                        <div class="accordion last mb-50">
                            <?php $counter = 0; ?>
                            <?php foreach ($includes as $include) : ?>
                                <div class="accordion-item oh round-30 bg-blue2 mb-12 <?php echo $counter === 0 ? 'active' : ''; ?>">
                                    <h2 class="title fz24 bold p-30 flex aic jcsb gap-10 pointer">
                                        <?php echo esc_html($include['заголовок']); ?>
                                        <div class="arrow-plus fxs"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/plus.svg'></i></div>
                                    </h2>
                                    <div class="txt text fz18 lh150 hide p-30 pt-0  flex vert gap-10" <?php echo $counter === 0 ? 'style="display:block"' : ''; ?>>
                                        <div class="flex vert gap-15">
                                            <?php echo wp_kses_post($include['текст']); ?>
                                        </div>
                                    </div>
                                </div>
                                <?php $counter++; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>
                <?php if (!$is_child) : ?>
                    <!-- Преимущества (из Общих настроек или услуги) -->
                    <?php
                    // Сначала проверяем, есть ли преимущества у текущей услуги
                    $service_advantages = get_field('преимущества_список');
                    $advantages_title = get_field('преимущества__заголовок') ?: 'Преимущества лечения в Дент-А-Мед';

                    // Если у услуги нет преимуществ, берем общие из настроек
                    if (empty($service_advantages)) {
                        $service_advantages = get_field('преимущества_список', 'option');
                        $advantages_title = get_field('преимущества__заголовок', 'option') ?: 'Преимущества лечения в Дент-А-Мед';
                    }

                    if ($service_advantages) : ?>
                        <section class="webest bg-blue2 pt-90 pb-100 mb-60 _00">
                            <div class="wrap">
                                <h2 class="fz40 bold mb-40">
                                    <?php if (get_field('преимущества_заголовок')) { ?><?php the_field('преимущества_заголовок'); ?><?php } else { ?><?php echo esc_html($advantages_title); ?><?php } ?>
                                </h2>
                                <div class="webest-row grid grid-col-2 gap-30 _1">
                                    <?php
                                    $advantage_count = 0;
                                    foreach ($service_advantages as $advantage) :
                                        $advantage_count++;

                                        // Проверяем структуру массива (может быть из ACF поля услуги или из настроек)
                                        $advantage_image = '';
                                        $advantage_text = '';

                                        if (is_array($advantage)) {
                                            // Если это массив из ACF (стандартная структура)
                                            if (isset($advantage['изображение'])) {
                                                $advantage_image = $advantage['изображение'];
                                            }
                                            if (isset($advantage['текст'])) {
                                                $advantage_text = $advantage['текст'];
                                            }
                                        } else {
                                            // Если это простой массив (резервный вариант)
                                            $advantage_text = $advantage;
                                        }
                                    ?>
                                        <div class="webest-item bg-fff p-30 round-25 border60 flex gap-10"
                                            <?php if (!empty($advantage_image)) :
                                                // Проверяем, является ли изображение массивом или строкой
                                                $image_url = is_array($advantage_image) ? ($advantage_image['url'] ?? '') : $advantage_image;
                                                if (!empty($image_url)) : ?>style="background-image: url(<?php echo esc_url($image_url); ?>)" <?php endif;
                                                                                                                                        endif; ?>>
                                            <div class="left" style="max-width: 400px">
                                                <div class="num bg-blue round-full flex aic jcc fff fz18 fw900 mb-35"><?php echo $advantage_count; ?></div>
                                                <div class="txt fz18 fw500">
                                                    <!-- ?php echo $advantage_text; ? -->
                                                    <?php echo str_replace('.', '', $advantage_text); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>
                <?php endif; ?>



                <div class="wrap">

                    <!-- Наши работы -->
                    <section id="works" class="work mb-60">
                        <div class="name-box flex aic gap-10 mb-45">
                            <div class="fz40 bold fxg">Наши работы</div>
                            <a href="<?php echo get_category_link(7); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                                Все работы
                                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                            </a>
                        </div>
                        <div class="work-row-slider slider">
                            <?php
                            // Получаем работы из поля ACF или последние 6
                            $works = get_field('наши_работы_список');
                            $works_query = null;

                            if (!$works || empty($works)) {
                                // Если не заполнено в ACF - выводим последние 6 работ
                                $works_query = new WP_Query(array(
                                    'post_type' => 'portfolio',
                                    'posts_per_page' => 6,
                                    'orderby' => 'date',
                                    'order' => 'DESC',
                                    'post_status' => 'publish'
                                ));
                                $works = $works_query->have_posts() ? $works_query : false;
                            }

                            if ($works) :
                                if (is_a($works, 'WP_Query')) {
                                    // Это WP_Query объект (резервный вывод)
                                    while ($works->have_posts()) : $works->the_post();
                                        echo '<div class="slide">';
                                        get_template_part('inc/work-loop');
                                        echo '</div>';
                                    endwhile;
                                    wp_reset_postdata();
                                } else {
                                    // Это массив объектов из ACF relationship
                                    foreach ($works as $work) :
                                        $args = array('work_id' => $work->ID);
                                        echo '<div class="slide">';
                                        get_template_part('inc/work-loop', null, $args);
                                        echo '</div>';
                                    endforeach;
                                }
                            endif;
                            ?>
                        </div>
                    </section>
                    <!-- Врачи -->
                    <section id="doctors" class="staff mb-60">
                        <div class="name-box flex aic gap-10 mb-45">
                            <h2 class="fz40 bold fxg"><?php if (get_field('заголовок_блока_врачей')) { ?><?php the_field('заголовок_блока_врачей'); ?><?php } else { ?>Врачи<?php } ?></h2>
                            <a href="<?php echo get_category_link(6); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                                Все врачи
                                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                            </a>
                        </div>
                        <div class="staff-slider slider">
                            <?php
                            // Получаем врачей из поля ACF или последние 6
                            $doctors = get_field('врачи_список');
                            $doctors_query = null;

                            if (!$doctors || empty($doctors)) {
                                // Если не заполнено в ACF - выводим последние 6 врачей
                                $doctors_query = new WP_Query(array(
                                    'post_type' => 'doctor',
                                    'posts_per_page' => 6,
                                    'orderby' => 'menu_order',
                                    'order' => 'ASC',
                                    'post_status' => 'publish'
                                ));
                                $doctors = $doctors_query->have_posts() ? $doctors_query : false;
                            }

                            if ($doctors) :
                                if (is_a($doctors, 'WP_Query')) {
                                    // Это WP_Query объект (резервный вывод)
                                    while ($doctors->have_posts()) : $doctors->the_post();
                                        echo '<div class="slide">';
                                        get_template_part('inc/doctor-loop');
                                        echo '</div>';
                                    endwhile;
                                    wp_reset_postdata();
                                } else {
                                    // Это массив объектов из ACF relationship
                                    foreach ($doctors as $doctor) :
                                        $args = array('doctor_id' => $doctor->ID);
                                        echo '<div class="slide">';
                                        get_template_part('inc/doctor-loop', null, $args);
                                        echo '</div>';
                                    endforeach;
                                }
                            endif;
                            ?>
                        </div>
                    </section>

                    <!-- FAQ -->
                    <?php if ($faqs) : ?>
                        <h2 id="faq" class="fz40 bold mb-30">Часто задаваемые вопросы</h2>
                        <div class="accordion last mb-80">
                            <?php $counter = 0; ?>
                            <?php foreach ($faqs as $faq) : ?>
                                <div class="accordion-item oh round-30 bg-blue2 mb-12 <?php echo $counter === 0 ? 'active' : ''; ?>">
                                    <h3 class="title fz24 bold p-30 flex aic jcsb gap-10 pointer">
                                        <?php echo esc_html($faq['вопрос']); ?>
                                        <div class="arrow-plus fxs"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/drop2.svg'></i></div>
                                    </h3>
                                    <div class="txt text fz18 lh150 hide p-30 pt-0 gap-10" <?php echo $counter === 0 ? 'style="display:block"' : ''; ?>>
                                        <div class="flex vert gap-15">
                                            <?php echo wp_kses_post($faq['ответ']); ?>
                                        </div>
                                    </div>
                                </div>
                                <?php $counter++; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>




                    <!-- Статья проверена врачом -->
                    <?php if ($checked_doctor) :
                        $doctor = $checked_doctor[0];
                        $doctor_image = get_the_post_thumbnail_url($doctor->ID, 'prove');
                        $position = get_field('должность', $doctor->ID);
                        $experience = get_field('стаж_работы', $doctor->ID);
                    ?>
                        <div class="fz40 bold mb-30">Статья проверена врачом</div>
                        <div class="prove flex gap-30 mb-80">
                            <?php if ($doctor_image) : ?>
                                <div class="thumb fxs"><img src="<?php echo esc_url($doctor_image); ?>" alt="<?php echo esc_attr($doctor->post_title);
                                                                                                                echo ', ' . esc_html($position); ?>"></div>
                            <?php endif; ?>
                            <div class="info flex vert gap-10">
                                <div class="fxg">
                                    <div class="fz24 fw600 lh150"><?php echo esc_html($doctor->post_title); ?></div>
                                    <?php if ($position) : ?>
                                        <div class="fz16 fw500 gray85 mb-8"><?php echo esc_html($position); ?></div>
                                    <?php endif; ?>
                                    <?php if ($experience) : ?>
                                        <div class="fz16 fxg">Стаж работы: <span class="bold"><?php echo esc_html($experience); ?></span></div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex">
                                    <a href="<?php echo get_permalink($doctor->ID); ?>" class="btn btn-boder btn-50 flex aic jcc fz16 fw600">Подробнее о враче</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Акции -->
                    <section id="sales" class="home-sale mb-60">
                        <div class="name-box flex aic gap-10 mb-35">
                            <div class="fz40 bold fxg">Акции стоматологии</div>
                            <a href="<?php echo get_post_type_archive_link('sale'); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                                Все акции
                                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                            </a>
                        </div>

                        <div class="home-sale-slider slider">
                            <?php
                            $current_service_id = get_the_ID();
                            $sales_query = null;

                            // 1. Акции, выбранные вручную в самой услуге (поле «Акции список») — приоритет
                            $own_sales = get_field('акции_список', $current_service_id);
                            if (!empty($own_sales)) {
                                $own_ids = array_map(function ($s) {
                                    return is_object($s) ? $s->ID : (int) $s;
                                }, $own_sales);
                                $sales_query = new WP_Query(array(
                                    'post_type'      => 'sale',
                                    'post__in'       => $own_ids,
                                    'orderby'        => 'post__in',
                                    'posts_per_page' => -1,
                                    'post_status'    => 'publish',
                                ));
                            }

                            // 2. Акции, привязанные к услуге или к любому её родительскому разделу
                            if ((!$sales_query || !$sales_query->have_posts()) && get_post_type($current_service_id) === 'services') {
                                $service_ids = array_merge(array($current_service_id), get_post_ancestors($current_service_id));
                                $meta_query  = array('relation' => 'OR');
                                foreach ($service_ids as $sid) {
                                    $meta_query[] = array(
                                        'key'     => 'список_услуг_в_которых_показывается_акция',
                                        'value'   => '"' . $sid . '"',
                                        'compare' => 'LIKE'
                                    );
                                }
                                $sales_query = new WP_Query(array(
                                    'post_type'      => 'sale',
                                    'posts_per_page' => 6,
                                    'orderby'        => 'date',
                                    'order'          => 'DESC',
                                    'post_status'    => 'publish',
                                    'meta_query'     => $meta_query
                                ));
                            }

                            // 3. Если для текущей услуги акций нет — показываем последние
                            if (!$sales_query || !$sales_query->have_posts()) {
                                $sales_query = new WP_Query(array(
                                    'post_type'      => 'sale',
                                    'posts_per_page' => 6,
                                    'orderby'        => 'date',
                                    'order'          => 'DESC',
                                    'post_status'    => 'publish'
                                ));
                            }

                            if ($sales_query->have_posts()) :
                                while ($sales_query->have_posts()) : $sales_query->the_post();
                                    echo '<div class="slide">';
                                    get_template_part('inc/sale-loop');
                                    echo '</div>';
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </section>



                    <!-- Отзывы -->
                    <section id="reviews" class="reviews mb-80">
                        <div class="name-box flex aic gap-10 mb-45">
                            <div class="fz40 bold fxg">Отзывы пациентов</div>
                            <a href="<?php print get_page_link(326); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                                Все отзывы
                                <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                            </a>
                        </div>
                        <div class="reviews-row grid grid-col-3 gap-30 block_992">
                            <?php
                            // Показываем 2 отзыва + кнопку
                            $review_ids = array();

                            // 1. Отзывы, выбранные вручную в услуге (ACF отзывы_список)
                            $reviews = get_field('отзывы_список');
                            if (!empty($reviews)) {
                                foreach ($reviews as $review) {
                                    $review_ids[] = is_object($review) ? $review->ID : (int) $review;
                                }
                            }

                            $video_meta = array(
                                'key'     => 'код_видео',
                                'value'   => '',
                                'compare' => '!=',
                            );

                            // 2. Отзывы, у которых в поле «в_каких_услугах_показывать_в_блоке_отзывы»
                            //    отмечена эта услуга или любой её родительский раздел (сначала видео)
                            if (empty($review_ids)) {
                                $service_ids  = array_merge(array(get_the_ID()), get_post_ancestors(get_the_ID()));
                                $service_meta = array('relation' => 'OR');
                                foreach ($service_ids as $sid) {
                                    $service_meta[] = array(
                                        'key'     => 'в_каких_услугах_показывать_в_блоке_отзывы',
                                        'value'   => '"' . $sid . '"',
                                        'compare' => 'LIKE'
                                    );
                                }
                                $linked_ids = get_posts(array(
                                    'post_type'      => 'reviews',
                                    'posts_per_page' => -1,
                                    'post_status'    => 'publish',
                                    'orderby'        => 'date',
                                    'order'          => 'DESC',
                                    'fields'         => 'ids',
                                    'meta_query'     => $service_meta
                                ));
                                if ($linked_ids) {
                                    $linked_video = get_posts(array(
                                        'post_type'      => 'reviews',
                                        'posts_per_page' => -1,
                                        'post_status'    => 'publish',
                                        'fields'         => 'ids',
                                        'post__in'       => $linked_ids,
                                        'orderby'        => 'post__in',
                                        'meta_query'     => array($video_meta)
                                    ));
                                    $review_ids = array_values(array_unique(array_merge($linked_video, $linked_ids)));
                                }
                            }

                            // 3. Иначе — последние видеоотзывы, затем последние текстовые
                            if (empty($review_ids)) {
                                $review_ids = get_posts(array(
                                    'post_type'      => 'reviews',
                                    'posts_per_page' => 2,
                                    'post_status'    => 'publish',
                                    'orderby'        => 'date',
                                    'order'          => 'DESC',
                                    'fields'         => 'ids',
                                    'meta_query'     => array($video_meta)
                                ));
                                if (count($review_ids) < 2) {
                                    $review_ids = array_merge($review_ids, get_posts(array(
                                        'post_type'      => 'reviews',
                                        'posts_per_page' => 2 - count($review_ids),
                                        'post_status'    => 'publish',
                                        'orderby'        => 'date',
                                        'order'          => 'DESC',
                                        'fields'         => 'ids',
                                        'post__not_in'   => $review_ids ? $review_ids : array(0)
                                    )));
                                }
                            }

                            $video_popups = '';
                            foreach (array_slice($review_ids, 0, 2) as $i => $review_id) :
                                $review_video = get_field('код_видео', $review_id);
                                echo '<div class="slide">';
                                if (!empty($review_video)) {
                                    $popup_id = 'popup-videoreview-service-' . ($i + 1);

                                    $review_image     = get_field('изображение_видео', $review_id);
                                    $review_image_id  = is_array($review_image) ? ($review_image['ID'] ?? 0) : (is_numeric($review_image) ? (int) $review_image : 0);
                            ?>
                                    <a href="#<?php echo esc_attr($popup_id); ?>" class="thumb img-full posr pic-shadow block js_open_popup oh round-20 h-full">
                                        <?php
                                        if ($review_image_id) {
                                            echo wp_get_attachment_image($review_image_id, 'about');
                                        } elseif (is_string($review_image) && $review_image !== '') {
                                            echo '<img src="' . esc_url($review_image) . '" alt="">';
                                        } elseif (has_post_thumbnail($review_id)) {
                                            echo get_the_post_thumbnail($review_id, 'about');
                                        }
                                        ?>
                                        <span class="play-icon block absolute z-2"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/play2.svg'></i></span>
                                    </a>
                            <?php
                                    $video_popups .= '<div class="popup popup-video fixed z-31 p-40 round-25 tr" id="' . esc_attr($popup_id) . '">'
                                        . '<div class="popup-iframe posr w-full oh round-25">' . html_entity_decode($review_video) . '</div></div>';
                                } else {
                                    get_template_part('inc/review-loop', null, array('review_id' => $review_id));
                                }
                                echo '</div>';
                            endforeach;
                            ?>

                            <!-- Кнопка оставить отзыв -->
                            <div class="set">
                                <div class="reviews-add cover round-25 p-45 fff flex ais jcsb vert gap-10 h-full" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/bg-reviews.jpg)">
                                    <div class="fz32 fw600">Нам важно ваше мнение!</div>
                                    <a href="<?php print get_page_link(326); ?>#add" class="btn btn-fff fz16 fw600 flex aic jcc">Оставить отзыв</a>
                                </div>
                            </div>
                        </div>
                    </section>
                    <?php echo $video_popups; ?>

                    <?php
                    // Блок "Похожие статьи"
                    $similar_posts = get_field('полезная_информация');
                    if (!$similar_posts) {
                        $similar_posts = get_field('похожие_статьи');
                    }

                    if (!$similar_posts || empty($similar_posts)) {
                        // Если не заполнено, выводим последние статьи из рубрики «Статьи» (ID 9, включая подрубрики)
                        $args = array(
                            'post_type' => 'post',
                            'posts_per_page' => 4,
                            'cat' => 9,
                            'post_status' => 'publish'
                        );

                        $similar_posts = get_posts($args);
                    }

                    if ($similar_posts && !empty($similar_posts)) : ?>

                        <section class="last-blog mb-140">
                            <div class="name-box flex aic gap-10 mb-45">
                                <div class="fz40 bold fxg">Полезная информация</div>
                                <a href="<?php echo get_category_link(9); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                                    Все статьи
                                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                                </a>
                            </div>
                            <div class="last-blog-slider slider">
                                <?php foreach ($similar_posts as $similar_post) :
                                    $similar_id = $similar_post->ID;
                                    $similar_title = get_the_title($similar_id);
                                    $similar_excerpt = get_the_excerpt($similar_id);
                                    $similar_date = get_the_date('', $similar_id);
                                    $similar_image = get_the_post_thumbnail_url($similar_id, 'blog');
                                ?>
                                    <div class="slide">
                                        <?php get_template_part('inc/blog-loop', null, array(
                                            'post_id' => $similar_id,
                                            'title' => $similar_title,
                                            'excerpt' => $similar_excerpt,
                                            'date' => $similar_date,
                                            'image' => $similar_image,
                                            'show_button' => true
                                        )); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>
                </div>


                <!-- Другие услуги - только для дочерних страниц -->
                <?php if ($is_child) : ?>
                    <section class="subservices bg-blue2 pt-60 pb-60 mb-60">
                        <div class="wrap">
                            <?php
                            // Получаем другие дочерние услуги, принадлежащие тому же родителю
                            $sibling_services = get_posts(array(
                                'post_parent' => $parent_id,
                                'post_type' => 'services',
                                'post_status' => 'publish',
                                'posts_per_page' => -1,
                                'orderby' => 'menu_order',
                                'order' => 'ASC',
                                'post__not_in' => array($current_post_id) // Исключаем текущую страницу
                            ));

                            if ($sibling_services) : ?>
                                <div class="fz40 bold mb-40">
                                    <?php
                                    // Проверяем ACF поле
                                    $custom_title = get_field('заголовок_для_блока_другие_услуги');

                                    if ($custom_title) {
                                        // Если поле заполнено - выводим его
                                        echo esc_html($custom_title);
                                    } else {
                                        // Если поле не заполнено - определяем заголовок по parent_id
                                        $parent_id = wp_get_post_parent_id(get_the_ID());

                                        $titles = array(
                                            197 => 'Другие услуги',
                                            200 => 'Другие услуги',
                                            194 => 'Другие услуги',
                                            195 => 'Другие услуги',
                                            193 => 'Другие услуги',
                                            10 => 'Другие услуги'
                                        );

                                        // Используем заголовок из массива или дефолтный
                                        echo esc_html($titles[$parent_id] ?? 'Другие услуги по лечению зубов');
                                    }
                                    ?>
                                </div>
                                <ul class="service-list grid grid-col-4 gap-30 fz20 bold">
                                    <?php foreach ($sibling_services as $sibling_service) :
                                        // Получаем ACF поля для других услуг
                                        $sibling_icon = get_field('иконка_услуги', $sibling_service->ID);
                                        $sibling_title = get_field('заголовок_услуги', $sibling_service->ID) ?: $sibling_service->post_title;

                                        // Формируем URL для картинки
                                        $image_url = '';
                                        if ($sibling_icon) {
                                            if (is_array($sibling_icon) && isset($sibling_icon['url'])) {
                                                $image_url = $sibling_icon['url'];
                                            } elseif (is_string($sibling_icon)) {
                                                $image_url = $sibling_icon;
                                            }
                                        }
                                    ?>
                                        <li class="block">
                                            <a href="<?php echo get_permalink($sibling_service->ID); ?>" class="service-home-item posr flex aic def round-30 oh p-30 cover" style="height: 108px;<?php echo $image_url ? ' background-image: url(' . esc_url($image_url) . ');' : ''; ?>">
                                                <span class="name tr flex aic jcsb gap-20 w-full posr z-3">
                                                    <?php echo esc_html($sibling_title); ?>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/images/arrow-service.svg" width="36" height="36" alt="Открыть <?php echo esc_attr($sibling_title); ?>">
                                                </span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; // Конец условия для дочерних страниц 
                ?>


                <div class="wrap">



                    <!-- Лицензии из Общих настроек -->
                    <?php
                    $licenses = get_field('лицензии', 'option');
                    if ($licenses) :
                    ?>
                        <section class="document mb-140">
                            <div class="name-box flex aic gap-10 mb-45">
                                <div class="fz40 bold fxg">Лицензии</div>
                            </div>
                            <div class="document-row grid grid-col-4 gap-30 img-full">
                                <?php foreach ($licenses as $license) :
                                    $license_url = is_array($license) ? $license['url'] : $license;
                                    $license_alt = is_array($license) ? $license['alt'] : '';
                                ?>
                                    <a href="<?php echo esc_url($license_url); ?>" data-fancybox="imagesdocument" class="document-item posr zoom">
                                        <img src="<?php echo esc_url($license_url); ?>" alt="<?php echo esc_attr($license_alt); ?>">
                                        <span class="zoom-icon flex aic jcc bg-fff round-full absolute tr">
                                            <i data-svg='<?php echo get_template_directory_uri(); ?>/images/zoom2.svg'></i>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- Форма обратной связи -->
                    <?php include(TEMPLATEPATH . '/inc/feedback.php'); ?>
                </div>

        <?php endwhile;
endif; ?>

        <?php get_footer(); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                jQuery(document).ready(function($) {
                    // Плавный скролл по якорным ссылкам
                    $('.service-nav-link').on('click', function(e) {
                        e.preventDefault();

                        var targetId = $(this).attr('href');

                        // Проверяем, что это якорная ссылка (начинается с #)
                        if (targetId.indexOf('#') === 0) {
                            var targetElement = $(targetId);

                            if (targetElement.length) {
                                // Прокрутка с фиксированным отступом 50px от верха
                                $('html, body').animate({
                                    scrollTop: targetElement.offset().top - 50
                                }, 800);
                            }
                        }
                    });
                });
            });
        </script>