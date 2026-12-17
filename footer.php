<?php

/** * The template for displaying the footer. * * Contains the closing of the id=main div and all content * after. Calls sidebar-footer.php for bottom widgets. * * @package WordPress * @subpackage Twenty_Ten * @since Twenty Ten 1.0 */ ?>
</div>
<!-- page_inner -->
<footer class="footer">
    <div class=" bg-blue2 pt-60 pb-60">
        <div class="footer-top wrap  flex gap-20 jcsb">
            <div class="footer-col-1  flex vert ais gap-25" style="max-width: 380px;">
                <a href="<?php echo home_url('/'); ?>" class="footer-logo dib">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/logo_rus_denta.svg" alt="">
                </a>
                <div class="fz16 lh190">
                    <?php the_field('copy', 'option'); ?>
                </div>
                <div class="fz16"><?php the_field('лицензия', 'option'); ?></div>
                <div class="fz16"><?php the_field('inn', 'option'); ?></div>
            </div>
            <div class="footer-col-2 flex">
                <div class="footer-menu fz15">
                    <div class="name fz20 bold mb-30">Услуги</div>
                    <ul>

                        <li><a href="<?php print get_page_link(975); ?>">Консультация стоматолога</a></li>
                        <li><a href="<?php print get_page_link(10); ?>">Лечение зубов</a></li>
                        <li><a href="<?php print get_page_link(193); ?>">Имплантация зубов</a></li>
                        <li><a href="<?php print get_page_link(200); ?>">Профессиональная чистка зубов</a></li>
                        <li><a href="<?php print get_page_link(198); ?>">Хирургическая стоматология</a></li>
                        <li><a href="<?php print get_page_link(195); ?>">Протезирование зубов</a></li>
                        <li><a href="<?php print get_page_link(194); ?>">Виниры</a></li>
                        <li><a href="<?php print get_page_link(197); ?>">Исправление прикуса</a></li>
                        <li><a href="<?php print get_page_link(199); ?>">Отбеливание зубов</a></li>
                        <li><a href="<?php print get_page_link(201); ?>">Реставрация зубов</a></li>
                        <li><a href="<?php print get_page_link(202); ?>">Диагностика</a></li>
                    </ul>
                </div>
                <div class="footer-menu fz15">
                    <div class="name fz20 bold mb-30">Информация</div>
                    <ul>
                        <li><a href="<?php print get_page_link(226); ?>">О клинике</a></li>
                        <li><a href="<?php echo get_category_link(6); ?>">Врачи</a></li>
                        <li><a href="<?php print get_page_link(125); ?>">Цены</a></li>
                        <li><a href="<?php echo get_category_link(5); ?>">Акции</a></li>
                        <li><a href="<?php print get_page_link(326); ?>">Отзывы</a></li>
                        <li><a href="<?php print get_page_link(127); ?>">Контакты</a></li>
                        <li><a href="<?php echo get_category_link(18); ?>">Новости</a></li>
                        <li><a href="<?php echo get_category_link(9); ?>">Статьи</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-col-3 posr">
                <div class="mb-20">
                    <?php $phone = get_field('телефон', 'option'); ?>
                    <a href="tel:<?php echo preg_replace('/(?!^\+)\D+/', '', $phone); ?>" class="fz24 bold blue"><?php the_field('телефон', 'option'); ?></a>
                </div>
                <div class="mb-30">
                    <a href="mailto:<?php the_field('email', 'option'); ?>" class="fz16 bold blue"><?php the_field('email', 'option'); ?></a>
                </div>
                <div class="mb-15 flex aic gap-15 fz16 lh130">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/adres.svg" alt=""> <?php the_field('адрес', 'option'); ?>
                </div>
                <div class="mb-45 flex aic gap-15 fz16 lh130">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/time.svg" alt=""> <?php the_field('время_работы', 'option'); ?>
                </div>
                <div class="mb-50 flex">
                    <a href="#order" class="btn btn-blue flex aic jcc fz16 fw600 js_open_popup">Записаться на прием</a>
                </div>
                <div class="footer-social flex gap-10">
                    <?php if (get_field('telegram', 'option')) { ?>
                        <a href="<?php the_field('telegram', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/telegram.svg" alt=""></a>
                    <?php } ?>
                    <!-- <?php if (get_field('whatsapp', 'option')) { ?>
                        <a href="<?php the_field('whatsapp', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/whatsapp.svg" alt=""></a>
                    <?php } ?> -->
                    <?php if (get_field('max', 'option')) { ?>
                        <a href="<?php the_field('max', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/max.svg" alt=""></a>
                    <?php } ?>
                </div>
                <div class="fz16 fw500 mt-20 mb-10">Мы в соц. сетях</div>
                <div class="footer-social-2 flex gap-10">
                    <?php if (get_field('телеграм_соц', 'option')) { ?>
                        <a href="<?php the_field('телеграм_соц', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/telegram.svg" alt=""></a>
                    <?php } ?>
                    <?php if (get_field('инстаграмм', 'option')) { ?>
                        <a href="<?php the_field('инстаграмм', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/instagram.svg" alt=""></a>
                    <?php } ?>
                    <?php if (get_field('вконтакте', 'option')) { ?>
                        <a href="<?php the_field('вконтакте', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/vk22.svg" alt=""></a>
                    <?php } ?>
                    <?php if (get_field('одноклассники', 'option')) { ?>
                        <a href="<?php the_field('одноклассники', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/ok22.svg" alt=""></a>
                    <?php } ?>
                    <?php if (get_field('дзен', 'option')) { ?>
                        <a href="<?php the_field('дзен', 'option'); ?>" target="_blank" class="block social-link"><img src="<?php echo get_template_directory_uri(); ?>/images/social/dzen22.svg" alt=""></a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="wrap">
            <div class="footer__warning">
                <div>Имеются противопоказания. Необходимо проконсультироваться со специалистом</div>
            </div>
        </div>
        <p class="text-center mt-100 mb-20 fz16 fw500">
            Разработка и продвижение сайта - <a href="https://medipromo.ru">medipromo.ru</a>
        </p>
    </div>
</footer>
</div>
<div class="mobile-fixed-button w-full fixed z-10 bg-fff hide grid_992 grid-col-2 gap-10 pt-10 pb-10 pr-15 pl-15">
    <a href="tel:<?php echo preg_replace('/(?!^\+)\D+/', '', $phone); ?>" class="flex aic jcc gap-10 fz14 fff fw600 round-45 bg-red pt-10 pb-10">
        <span class="icon fxs block"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/tel.svg'></i></span>Позвонить
    </a>
    <a href="#order" class="flex aic jcc gap-10 fz14 fff fw600 round-45 bg-blue pt-10 pb-10 js_open_popup">
        <span class="icon fxs block"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/order.svg'></i></span>Записаться
    </a>
</div>
<div class="panel fixed start w-full z-30 bg-fff hide flex_992 vert tr">
    <div class="panel-top flex aic gap-5 jcsb fxs">
        <div class="logotip"><img src="<?php echo get_template_directory_uri(); ?>/images/logo-m.svg" alt=""></div>
        <div class="right flex aic gap-10">
            <div class="panel-social flex gap-5">
                <?php if (get_field('telegram', 'option')) { ?>
                    <a href="<?php the_field('telegram', 'option'); ?>" target="_blank" class="block"><img src="<?php echo get_template_directory_uri(); ?>/images/social/telegram.svg" alt=""></a>
                <?php } ?>
                <?php if (get_field('whatsapp', 'option')) { ?>
                    <a href="<?php the_field('whatsapp', 'option'); ?>" target="_blank" class="block"><img src="<?php echo get_template_directory_uri(); ?>/images/social/whatsapp.svg" alt=""></a>
                <?php } ?>
                <?php if (get_field('max', 'option')) { ?>
                    <a href="<?php the_field('max', 'option'); ?>" target="_blank" class="block"><img src="<?php echo get_template_directory_uri(); ?>/images/social/max.svg" alt=""></a>
                <?php } ?>
            </div>
            <a href="#order" class="btn btn-blue flex aic jcc fz14 fw600 js_open_popup">Записаться</a>
            <div class="panel-close pointer"><img src="<?php echo get_template_directory_uri(); ?>/images/close.svg" alt=""></div>
        </div>
    </div>
    <div class="panel-slogan pt-10 pb-10 center fz14 fw600 blue fxs" style="background-color: #F0F5FB;">Улыбайтесь с нами по-настоящему</div>
    <form class="panel-search posr w-full oh  round-60 mb-10 fxs" role="search" method="get" id="searchform" action="<?php echo home_url('/') ?>">
        <input class="w-full f1 fz15 lh130 def round-60" type="text" placeholder="Поиск по сайту..." name="s" id="s">
        <button class="flex aic jcc absolute z-2 h-full round-60"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/search.svg'></i></button>
    </form>
    <div class="panel-menu fz14 fxg" data-services-url="<?php echo get_post_type_archive_link('services'); ?>"></div>
    <div class="panel-bottom bg-blue2">
        <p class="mb-3"><a href="tel:<?php echo preg_replace('/(?!^\+)\D+/', '', $phone); ?>" class="fz20 bold blue"><?php the_field('телефон', 'option'); ?></a></p>
        <p class="fz12 lh130 mb-9"><?php the_field('время_работы', 'option'); ?></p>
        <div class="panel-contact-field flex aic gap-15">
            <img src="<?php echo get_template_directory_uri(); ?>/images/contact-adres.svg" width="35" height="35" alt="">
            <div class="txt">
                <p><?php the_field('адрес', 'option'); ?></p>
            </div>
        </div>
    </div>
</div>
<div class="popup-bg fixed start w-full h-full z-20 tr" style="background-color: rgba(0, 0, 0, 0.4)"></div>
<div class="popup-form fixed z-31 p-40 round-25 w-full tr" id="order">
    <div class="popup-close absolute bg-fff round-full flex aic jcc pointer">
        <i data-svg='<?php echo get_template_directory_uri(); ?>/images/close.svg'></i>
    </div>
    <dt class="popup-form-name fz36 bold center mb-30">
        Запишитесь на <br> <span class="blue">бесплатную</span> консультацию
    </dt>
    <div class="popup-form-txt fz20 fw500 center mb-25 pb-3 w-full mc" style="max-width: 495px">Позвоните нам или оставьте заявку — мы перезвоним в течение 5 минут</div>
    <div class="popup-form-container mc w-full" style="max-width: 420px">
        <?php echo apply_shortcodes('[contact-form-7 id="ed5beb5" title="Попап форма"]'); ?>
    </div>
</div>
<div class="cookies fixed z-30 w-full hide p-30">
    <div class="wrap flex aic jcc gap-20">
        <div class="txt fz20 fw500 w-full" style="max-width: 694px;">
            Мы используем cookies для улучшения работы сайта. <br> Продолжая пользоваться сайтом, вы даёте согласие на использование файлов cookies.
        </div>
        <button class="cookies-button btn btn-blue btn-60 flex aic jcc fz16 fw600 fxs">Принять и закрыть</button>
    </div>
</div>
<?php wp_footer(); ?>
<script defer src="<?php echo dm_asset('js/slick.min.js'); ?>"></script>
<script defer src="<?php echo dm_asset('js/jquery.fancybox.min.js'); ?>"></script>
<script defer src="<?php echo dm_asset('js/jquery.maskedinput.min.js'); ?>"></script>
<script defer src="<?php echo dm_asset('js/splitpic.js'); ?>"></script>
<script defer src="<?php echo dm_asset('js/init.js'); ?>"></script>
<?php if (is_singular('services')) : ?>
    <script defer src="<?php echo dm_asset('js/service-list.js'); ?>"></script>
<?php endif; ?>
<link rel="stylesheet" href="<?php echo dm_asset('css/splitpic.css'); ?>">
<link rel="stylesheet" href="<?php echo dm_asset('css/jquery.fancybox.min.css'); ?>">

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        $(document).ready(function() {
            // Проверяем, не принял ли пользователь уже куки
            if (!localStorage.getItem('cookiesAccepted')) {
                // Показываем баннер с анимацией
                $('.cookies').addClass('active').slideDown(300);
            }

            // Обработчик клика по кнопке
            $('.cookies-button').on('click', function() {
                // Сохраняем в localStorage, что пользователь принял куки
                localStorage.setItem('cookiesAccepted', 'true');

                // Скрываем баннер с анимацией
                $('.cookies').slideUp(300, function() {
                    $(this).removeClass('active');
                });
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        wrapTablesInScroll();
    });

    function wrapTablesInScroll() {
        // Находим все блоки с классом .text или .article-text
        const textBlocks = document.querySelectorAll('.text, .article-text');

        textBlocks.forEach(function(textBlock) {
            // Находим все таблицы внутри текущего блока .text
            const tables = textBlock.querySelectorAll('table');

            tables.forEach(function(table) {
                const parent = table.parentElement;

                // Проверяем, есть ли у родителя уже скролл-обёртка
                const isAlreadyWrapped = parent && (
                    parent.classList.contains('table-scroll') ||
                    parent.style.overflowX === 'auto' ||
                    parent.getAttribute('style')?.includes('overflow-x: auto')
                );

                // Также проверяем, не находится ли таблица внутри какого-либо родителя с overflow-x: auto
                let ancestor = table.parentElement;
                let hasScrollableAncestor = false;

                while (ancestor && ancestor !== textBlock) {
                    const style = window.getComputedStyle(ancestor);
                    if (style.overflowX === 'auto' || style.overflowX === 'scroll') {
                        hasScrollableAncestor = true;
                        break;
                    }
                    ancestor = ancestor.parentElement;
                }

                // Если таблица уже имеет подходящую обёртку — пропускаем
                if (!isAlreadyWrapped && !hasScrollableAncestor) {
                    // Создаем обертку
                    const wrapper = document.createElement('div');
                    wrapper.className = 'table-scroll';
                    wrapper.style.width = '100%';
                    wrapper.style.overflowX = 'auto';
                    wrapper.style.webkitOverflowScrolling = 'touch';

                    // Заменяем таблицу на обертку с таблицей внутри
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
            });
        });
    }
</script>
<div id="medflexRoundWidgetData" data-src="https://booking.medflex.ru?user=3775d351720fa35d624aeb21134a2fa2&isRoundWidget=true"></div>
<script defer src="https://booking.medflex.ru/components/round/round_widget_button.js" charset="utf-8"></script>

<style>
    .medflex-round-widget__button {
        display: none;
    }
</style>

<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m, e, t, r, i, k, a) {
        m[i] = m[i] || function() {
            (m[i].a = m[i].a || []).push(arguments)
        };
        m[i].l = 1 * new Date();
        for (var j = 0; j < document.scripts.length; j++) {
            if (document.scripts[j].src === r) {
                return;
            }
        }
        k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
    })(window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js?id=104960859', 'ym');

    ym(104960859, 'init', {
        ssr: true,
        webvisor: true,
        clickmap: true,
        ecommerce: "dataLayer",
        accurateTrackBounce: true,
        trackLinks: true
    });
</script>
<noscript>
    <div><img src="https://mc.yandex.ru/watch/104960859" style="position:absolute; left:-9999px;" alt="" /></div>
</noscript>
<!-- /Yandex.Metrika counter -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.addEventListener('wpcf7mailsent', function(event) {

            if (event.detail.contactFormId == '353') {

                if (typeof ym !== 'undefined') {
                    ym(104960859, 'reachGoal', 'konsult');
                }

            }

        });

    });



    /*// Ждем полной загрузки DOM
    document.addEventListener('DOMContentLoaded', function() {
        // Обработчик для всех форм CF7
        document.addEventListener('wpcf7mailsent', function(event) {
            console.log('Form ID:', event.detail.contactFormId);
            
            // Для формы с ID 6
            if (event.detail.contactFormId == '353') {
                console.log('Triggering YM goal: konsult');
                
                // Несколько способов вызова
                if (typeof ym !== 'undefined') {
                    // Способ 1
                    ym(104960859, 'reachGoal', 'konsult');
                    
                    // Способ 2 (альтернативный)
                    if (window.ym && window.ym[104960859]) {
                        window.ym[104960859].reachGoal('konsult');
                    }
                    
                    console.log('YM goal sent');
                } else {
                    console.warn('YM not loaded, retrying...');
                    setTimeout(function() {
                        if (typeof ym !== 'undefined') {
                            ym(104960859, 'reachGoal', 'konsult');
                        }
                    }, 1000);
                }
            }
        });
    });*/
</script>


<!-- UIS -->
<script type="text/javascript" async src="https://app.uiscom.ru/static/cs.min.js?k=CuN5ar1zwYRWbMuMVu88lP2i1bgt0zf1"></script>
<!-- UIS -->


</body>

</html>