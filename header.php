<?php

/** * The Header for our theme. * * Displays all of the <head> section and everything up till
<div id="main">
 * * @package WordPress * @subpackage Twenty_Ten * @since Twenty Ten 1.0 */ ?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta http-equiv="content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php wp_title("", true); ?>
    </title>
    <?php wp_head(); ?>
    <!--?php if (is_singular()) wp_enqueue_script('comment-reply'); ?-->
    <?php if (is_singular() && comments_open() && get_option('thread_comments')) wp_enqueue_script('comment-reply'); ?>
    <?php
    // Исправленная версия
    $style_path = get_stylesheet_directory() . '/css/style.css';

    // Проверяем существование файла
    if (file_exists($style_path)) {
        $style_version = filemtime($style_path);
    } else {
        // Если файл не найден, используем текущее время или версию темы
        $style_version = wp_get_theme()->get('Version');
    }
    ?>

    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/fonts/stylesheet.css?ver=<?php echo $style_version; ?>">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/style.css?ver=<?php echo $style_version; ?>">
</head>

<body <?php body_class(); ?>>
    <div id="page" class="flex vert posr">
        <div class="page_inner fxg">
            <header class="header w-full black pt-20 pb-20 z-10 bg-fff">
                <div class="wrap flex aic jcsb gap-10">
                    <a href="<?php echo home_url('/'); ?>" class="logo"><img src="<?php echo get_template_directory_uri(); ?>/images/logo_rus_denta.svg" alt="Стоматологическая клиника Дент-А-Мед г. Сочи"></a>
                    <div class="header-txt fz16 fw600 blue">Улыбайтесь с нами
                        <br> по-настоящему
                    </div>
                    <div class="header-adres flex aic gap-15 fz16 fw600 lh130 black hide_992">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/loc.svg" alt=""> <?php the_field('адрес', 'option'); ?>
                    </div>
                    <div class="header-phone fz13 lh130 fxs hide_992">
                        <p>

                            <?php $phone = get_field('телефон', 'option'); ?>

                        <p>
                            <a href="tel:<?php echo preg_replace('/(?!^\+)\D+/', '', $phone); ?>" class="fz24 blue bold">
                                <?php echo esc_html($phone); ?>
                            </a>
                        </p>

                        <!-- <a href="tel:<?php the_field('телефон', 'option'); ?>" class="fz24 blue bold"><?php the_field('телефон', 'option'); ?></a> -->
                        </p>
                        <p><?php the_field('время_работы', 'option'); ?></p>
                    </div>
                    <div class="header-social flex aic gap-10">
                        <?php if (get_field('telegram', 'option')) { ?>
                            <a href="<?php the_field('telegram', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/telegram.svg" alt=""></a>
                        <?php } ?>
                        <!-- <?php if (get_field('whatsapp', 'option')) { ?>
                        <a href="<?php the_field('whatsapp', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/whatsapp.svg" alt=""></a>
                        <?php } ?> -->
                        <?php if (get_field('max', 'option')) { ?>
                            <a href="<?php the_field('max', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/max.svg" alt=""></a>
                        <?php } ?>
                        <div class="hide flex_992">
                            <div class="open-menu ml-10"><img src="<?php echo get_template_directory_uri(); ?>/images/menu-mobile.svg" alt=""></div>
                        </div>
                    </div>
                    <!-- <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 hide_992 js_open_popup">Записаться на прием</a> -->
                    <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 hide_992 js_open_popup">Записаться на прием</a>
                </div>
                <div class="header-mobile hide flex_992 aic jcsb w-full pl-20 pr-20 pt-10 mt-10">
                    <a href="tel:<?php echo preg_replace('/(?!^\+)\D+/', '', $phone); ?>" class="fz14 blue bold"><?php the_field('телефон', 'option'); ?></a>
                    <!-- <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 js_open_popup">Записаться на прием</a> -->
                    <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 js_open_popup">Записаться на прием</a>
                </div>
            </header>
            <div class="main-menu-box bg-blue pt-20 pb-20 posr mb-40 hide_992">
                <div class="wrap flex aic gap-50">
                    <div class="main-menu fz15 fw600 lh130 fxg">
                        <ul class="flex jcsb aic gap-10 w-full">
                            <li class="block posr">
                                <a href="" class="open-menu-service flex aic gap-8 fff round-30"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/menu.svg'></i>Услуги</a>
                            </li>
                            <li class="block posr"><a href="<?php print get_category_link(6); ?>" class="fff flex p-10">Врачи</a></li>
                            <li class="block posr"><a href="<?php print get_page_link(125); ?>" class="fff flex p-10">Цены</a></li>
                            <li class="block posr"><a href="<?php print get_category_link(5); ?>" class="fff flex p-10">Акции</a></li>
                            <li class="block posr drop"><span class="flex aic gap-10 fff p-10">О нас <i data-svg='<?php echo get_template_directory_uri(); ?>/images/drop.svg'></i></span>
                                <ul class="absolute flex vert gap-10 bg-blue z-10 p-20 hide">
                                    <li class="block"><a href="<?php print get_page_link(226); ?>" class="fff">О клинике</a></li>
                                    <li class="block"><a href="<?php print get_page_link(326); ?>" class="fff">Отзывы</a></li>
                                    <li class="block"><a href="<?php print get_page_link(399); ?>" class="fff">Фотогалерея </a></li>
                                    <li class="block"><a href="<?php echo get_category_link(18); ?>" class="fff">Новости</a></li>
                                    <li class="block"><a href="<?php print get_page_link(393); ?>" class="fff">Вакансии </a></li>
                                    <li class="block"><a href="<?php print get_page_link(395); ?>" class="fff">Сведения о медицинской организации </a></li>
                                    <li class="block"><a href="<?php print get_page_link(328); ?>" class="fff">Лицензии</a></li>
                                    <li class="block"><a href="<?php print get_page_link(3); ?>" class="fff">Правовая информация</a></li>
                                    <li class="block"><a href="<?php print get_page_link(3197); ?>" class="fff">Согласие на обработку персональных данных</a></li>
                                    <li class="block"><a href="<?php print get_page_link(1238); ?>" class="fff">Политика конфиденциальности</a></li>
                                    <li class="block"><a href="<?php print get_page_link(3244); ?>" class="fff">Согласие на распространение персональных данных</a></li>
                                    <li class="block"><a href="<?php print get_page_link(3204); ?>" class="fff">Согласие на получение рекламно-информационных сообщений</a></li>
                                </ul>
                            </li>
                            <li class="block posr drop"><span class="flex aic gap-10 fff p-10">Пациентам <i data-svg='<?php echo get_template_directory_uri(); ?>/images/drop.svg'></i></span>
                                <ul class="absolute flex vert gap-10 bg-blue z-10 p-20 hide">
                                    <li class="block"><a href="<?php echo get_category_link(7); ?>" class="fff">Наши работы</a></li>
                                    <li class="block"><a href="<?php echo get_category_link(19); ?>" class="fff">Видео</a></li>
                                    <li class="block"><a href="<?php echo get_category_link(9); ?>" class="fff">Статьи</a></li>
                                </ul>
                            </li>
                            <li class="block posr"><a href="<?php print get_page_link(127); ?>" class="fff flex p-10">Контакты</a></li>
                        </ul>
                    </div>
                    <form class="posr search-form posr fxs oh  round-60" role="search" method="get" id="searchform" action="<?php echo home_url('/') ?>" style="width: 402px">
                        <input class="w-full f1 fz15 lh130 def" name="s" id="s" type="text" placeholder="Поиск по сайту...">
                        <button class="flex aic jcc absolute z-2 h-full round-60"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/search.svg'></i></button>
                    </form>
                </div>
                <div class="menu-service absolute z-10 w-full bg-fff pt-30 pb-30 hide">
                    <div class="wrap">
                        <div class="menu-service-row grid grid-col-4 mb-50">
                            <?php display_header_services_menu(); ?>
                        </div>
                        <!-- <div class="flex jcfe">
                            <a href="" class="flex aic gap-15 fz15 def lh130 fxs hide_767">
                                Все услуги
                                <i data-svg='<?php // echo get_template_directory_uri(); 
                                                ?>/images/arrow-right.svg'></i>
                            </a>
                        </div> -->
                    </div>
                </div>
            </div>
            <?php
            // Проверяем, что это НЕ главная страница
            if (! is_front_page()) : ?>
                <div class="bcream fz14 def mb-40">
                    <div class="wrap">
                        <?php
                        if (function_exists('yoast_breadcrumb')) {
                            yoast_breadcrumb('', '');
                        }
                        ?>
                    </div>
                </div>
            <?php endif; ?>