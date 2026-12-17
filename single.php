<?php
get_header();
$post_id = get_the_ID();

$reviewer_ids = get_field('выберите_врача', $post_id);
$reviewer_id = 0;
if (!empty($reviewer_ids)) {
    $first_reviewer = is_array($reviewer_ids) ? reset($reviewer_ids) : $reviewer_ids;
    if (is_object($first_reviewer) && isset($first_reviewer->ID)) {
        $reviewer_id = (int) $first_reviewer->ID;
    } elseif (is_numeric($first_reviewer)) {
        $reviewer_id = (int) $first_reviewer;
    }
}
$reviewer_name = $reviewer_id ? get_the_title($reviewer_id) : 'Дент-А-Мед';
$reviewer_url = $reviewer_id ? get_permalink($reviewer_id) : '';
?>
<div class="first-screen-post cover posr mb-45" style="background-image: url(<?php
                                                                                $thumb_id = get_post_thumbnail_id();
                                                                                $thumb_url = wp_get_attachment_image_src($thumb_id, 'hero', false);
                                                                                echo $thumb_url[0];
                                                                                ?>)">
    <div class="first-screen-post-bg absolute w-full h-full start"></div>
    <div class="wrap posr z-2">
        <h1 class="fz52 bold"><?php the_title(); ?></h1>
        <div class="post-meta flex aic fxww gap-15 fz16 fw500 mt-20">
            <span>Автор: <?php if ($reviewer_url) : ?><a href="<?php echo esc_url($reviewer_url); ?>" class="blue"><?php echo esc_html($reviewer_name); ?></a><?php else : ?><?php echo esc_html($reviewer_name); ?><?php endif; ?></span>
            <span>Опубликовано: <?php echo esc_html(get_the_date('j F Y', $post_id)); ?></span>
            <span>Обновлено: <?php echo esc_html(get_the_modified_date('j F Y', $post_id)); ?></span>
        </div>
        <?php if (get_field('текст_для_первого_экрана')) { ?>
            <div class="text fz20 fw500 mt-40">
                <?php the_field('текст_для_первого_экрана'); ?>
            </div>
        <?php } ?>
    </div>
</div>
<div class="wrap">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="article">
                <div class="article-text fz16 lh190 flex vert gap-20 last mb-30">
                    <?php if (!in_category(18)) : ?>
                        <div class="fz40 bold mb-35">Содержание</div>
                        <div class="article-nav bg-blue2 blue round-20 p-20"></div>
                    <?php endif; ?>
                    <?php the_content(); ?>

                    <?php
                    // Блок "Важно знать"
                    $important_info = get_field('важно_знать');
                    if ($important_info) : ?>
                        <div class="vagno fff round-25">
                            <div class="fz32 fw600 mb-25">Важно знать</div>
                            <?php echo $important_info; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="meta flex aic fxww gap-10 mb-60">
                    <div class="meta-item flex aic gap-10 fz16 fw500 gray85 round-60 bg-blue2">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/date.svg" alt="">
                        Дата публикации: <?php echo get_the_date(); ?>
                    </div>
                </div>
            </article>
    <?php endwhile;
    endif;
    wp_reset_postdata(); ?>

    <?php
    // Блок "Кем проверено"
    $checked_doctor = get_field('выберите_врача');
    if ($checked_doctor) :
        // Проверяем формат - поле может вернуть массив или объект
        if (is_array($checked_doctor) && !empty($checked_doctor)) {
            $doctor = $checked_doctor[0];
            $doctor_id = $doctor->ID;
        } elseif (is_object($checked_doctor)) {
            $doctor_id = $checked_doctor->ID;
        } else {
            // Если это просто ID
            $doctor_id = $checked_doctor;
        }

        // Получаем данные врача
        $doctor_name = get_the_title($doctor_id);
        $doctor_position = get_field('должность', $doctor_id);
        $doctor_experience = get_field('стаж_работы', $doctor_id);
        $fid_year = get_field('fid_year', $doctor_id);
        $experience = $doctor_experience ?: $fid_year;

        // Получаем изображение врача через ACF или featured image
        $doctor_image = get_field('изображение_врача', $doctor_id); // если есть ACF поле для изображения

        if (!$doctor_image && has_post_thumbnail($doctor_id)) {
            // Используем featured image если нет ACF поля
            $image_id = get_post_thumbnail_id($doctor_id);
            $doctor_image = array(
                'ID' => $image_id,
                'url' => get_the_post_thumbnail_url($doctor_id, 'prove'),
                'alt' => $doctor_name,
                'sizes' => array(
                    'prove' => get_the_post_thumbnail_url($doctor_id, 'prove'),
                    'thumbnail' => get_the_post_thumbnail_url($doctor_id, 'thumbnail')
                )
            );
        }
    ?>
        <div class="fz40 bold mb-30">Статья проверена врачом</div>
        <div class="prove flex gap-30 mb-80">
            <?php if ($doctor_image) : ?>
                <div class="thumb fxs">
                    <img width="176" height="179" src="<?php echo esc_url($doctor_image['sizes']['prove']); ?>" class="round-25" alt="<?php echo esc_attr($doctor_image['alt'] . ', ' . $doctor_position); ?>" decoding="async">
                </div>
            <?php endif; ?>
            <div class="info flex vert gap-10">
                <div class="fxg">
                    <div class="fz24 fw600 lh150"><?php echo $doctor_name; ?></div>
                    <?php if ($doctor_position) : ?>
                        <div class="fz16 fw500 gray85 mb-8"><?php echo $doctor_position; ?></div>
                    <?php endif; ?>
                    <?php if ($experience) : ?>
                        <div class="fz16 fxg">Стаж работы: <span class="bold"><?php echo $experience; ?></span></div>
                    <?php endif; ?>
                </div>
                <div class="flex">
                    <a href="<?php echo get_permalink($doctor_id); ?>" class="btn btn-boder btn-50 flex aic jcc fz16 fw600">Подробнее о враче</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php
    // Блок "Часто задаваемые вопросы"
    $faq_items = get_field('faq');
    if ($faq_items) : ?>
        <h2 class="fz40 bold mb-30">Часто задаваемые вопросы</h2>
        <div class="accordion last mb-80">


            <?php $counter = 0; ?>
            <?php foreach ($faq_items as $index => $faq) : ?>
                <div class="accordion-item oh round-30 bg-blue2 mb-12 <?php echo $counter === 0 ? 'active' : ''; ?>">
                    <h3 class="title fz24 bold p-30 flex aic jcsb gap-10 pointer">
                        <?php echo esc_html($faq['вопрос']); ?>
                        <div class="arrow-plus fxs"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/drop2.svg'></i></div>
                    </h3>
                    <div class="txt fz18 lh150 hide" <?php echo $counter === 0 ? 'style="display:block"' : ''; ?>>
                        <?php echo wpautop($faq['ответ']); ?>
                    </div>
                </div>
                <?php $counter++; ?>
            <?php endforeach; ?>


        </div>
    <?php endif; ?>

    <?php
    // Блок "Врачи стоматологии" - если заполнено
    $doctors_list = get_field('врачи_список');
    if ($doctors_list && !empty($doctors_list)) : ?>
        <section class="staff mb-80">
            <div class="name-box flex aic gap-10 mb-45">
                <div class="fz40 bold fxg">Врачи стоматологии</div>
                <a href="<?php echo get_category_link(6); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                    Все врачи
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                </a>
            </div>
            <div class="staff-row grid grid-col-3 gap-30 block_992">
                <?php
                // Ограничиваем вывод 3 врачами
                $doctors_display = array_slice($doctors_list, 0, 3);
                foreach ($doctors_display as $doctor) :
                    get_template_part('inc/doctor-loop', null, array(
                        'doctor_id' => $doctor->ID,
                        'size' => 'doctor',
                        'show_buttons' => true
                    ));
                endforeach;
                ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    // Блок "Наши работы"
    $works_list = get_field('наши_работы_список');
    if ($works_list && !empty($works_list)) {
        $works_to_display = $works_list;
    } else {
        // Если не заполнено, выводим последние 8 работ
        $works_args = array(
            'post_type' => 'portfolio',
            'posts_per_page' => 8,
            'post_status' => 'publish'
        );
        $works_to_display = get_posts($works_args);
    }

    if ($works_to_display && !empty($works_to_display)) : ?>
        <section class="work mb-80">
            <div class="name-box flex aic gap-10 mb-45">
                <div class="fz40 bold fxg">Наши работы</div>
                <a href="<?php echo get_category_link(7); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                    Все работы
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                </a>
            </div>
            <div class="work-row grid grid-col-4 gap-30 block_992">
                <?php
                foreach ($works_to_display as $work) :
                    get_template_part('inc/work-loop', null, array(
                        'work_id' => $work->ID,
                        'size' => 'work',
                        'show_content' => true
                    ));
                endforeach;
                ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    // Блок "Акции стоматологии"
    $sales_list = get_field('акции_список');
    if ($sales_list && !empty($sales_list)) {
        $sales_to_display = $sales_list;
    } else {
        // Если не заполнено, выводим последние 8 акций
        $sales_args = array(
            'post_type' => 'sale',
            'posts_per_page' => 8,
            'post_status' => 'publish'
        );
        $sales_to_display = get_posts($sales_args);
    }

    if ($sales_to_display && !empty($sales_to_display)) : ?>
        <section class="home-sale mb-100">
            <div class="name-box flex aic gap-10 mb-35">
                <div class="fz40 bold fxg">Акции стоматологии</div>
                <a href="<?php echo get_category_link(5); ?>" class="flex aic gap-15 fz15 def lh130 fxs">
                    Все акции
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/arrow-right.svg'></i>
                </a>
            </div>
            <div class="home-sale-slider slider">
                <?php
                // Ограничиваем вывод 4 акциями для слайдера
                $sales_slider = array_slice($sales_to_display, 0, 4);
                foreach ($sales_slider as $sale) :
                    $sale_id = $sale->ID;
                    // Используем sale-loop.php 
                ?>
                    <div class="slide">
                        <?php get_template_part('inc/sale-loop', null, array(
                            'sale_id' => $sale_id,
                            'size' => 'sale',
                            'show_buttons' => true
                        )); ?>
                    </div>
                <?php
                    wp_reset_postdata();
                endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php
// Блок "Связанные услуги" - если заполнено
$related_services = get_field('связанные_услуги');
if ($related_services && !empty($related_services)) : ?>
    <div class="service-for-post-box bg-blue2 pt-50 pb-60 mb-80">
        <div class="service-for-post wrap">
            <div class="fz40 bold mb-40">Связанные услуги</div>
            <ul class="service-list grid grid-col-4 gap-30 fz20 bold">
                <?php
                // Ограничиваем вывод 8 услугами
                $services_display = array_slice($related_services, 0, 8);
                foreach ($services_display as $service) :
                    $service_id = $service->ID;

                    // Получаем данные из ACF полей услуги
                    $service_icon = get_field('иконка_услуги', $service_id);
                    $service_custom_title = get_field('заголовок_услуги', $service_id);

                    // Используем кастомный заголовок если есть, иначе обычный заголовок
                    $service_title = $service_custom_title ?: get_the_title($service_id);

                    // Получаем URL изображения
                    if ($service_icon && is_array($service_icon) && isset($service_icon['url'])) {
                        $bg_image = $service_icon['url'];
                    } else {
                        // Используем правильный размер изображения
                        $service_image = get_the_post_thumbnail_url($service_id, 'servicelist');
                        $bg_image = $service_image;
                    }
                ?>
                    <li class="block">
                        <a href="<?php echo get_permalink($service_id); ?>" class="service-home-item posr block def round-30 oh p-30 cover" style="background-image: url(<?php echo esc_url($bg_image); ?>); height: 108px;">
                            <span class="name tr flex aic jcsb gap-20 posr z-3 h-full">
                                <?php echo esc_html($service_title); ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/images/arrow-service.svg" width="36" height="36" alt="Открыть">
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
<div class="wrap">
    <?php
    // Блок "Похожие статьи"
    $similar_posts = get_field('похожие_статьи');

    if (!$similar_posts || empty($similar_posts)) {
        // Если не заполнено, выводим другие статьи из подкатегорий текущей статьи
        $categories = get_the_category($post_id);
        $category_ids = array();

        if ($categories) {
            foreach ($categories as $category) {
                $category_ids[] = $category->term_id;
            }
        }

        $args = array(
            'post_type' => 'post',
            'posts_per_page' => 4,
            'post__not_in' => array($post_id),
            'post_status' => 'publish'
        );

        if (!empty($category_ids)) {
            $args['category__in'] = $category_ids;
        }

        $similar_posts = get_posts($args);
    }

    if ($similar_posts && !empty($similar_posts)) : ?>

        <section class="last-blog mb-140">
            <div class="name-box flex aic gap-10 mb-45">
                <div class="fz40 bold fxg">Другие статьи</div>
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

    <?php include(TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>
<?php if (!in_category(18)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $(document).ready(function() {
                // Находим контейнер навигации
                var $navContainer = $('.article-nav');

                // Если контейнер навигации существует
                if ($navContainer.length) {
                    // Находим все заголовки h2 в статье
                    var $h2Headers = $('.article-text').find('h2');

                    // Если есть заголовки h2
                    if ($h2Headers.length > 0) {
                        // Создаем новый список для навигации
                        var $navList = $('<ul></ul>');

                        // Перебираем все заголовки h2
                        $h2Headers.each(function(index) {
                            var $h2 = $(this);
                            var h2Text = $h2.text();

                            // Создаем уникальный ID для якоря
                            var anchorId = 'section-' + (index + 1);

                            // Добавляем ID к заголовку
                            $h2.attr('id', anchorId);

                            // Создаем элемент навигации
                            var $navItem = $('<li></li>');
                            var $navLink = $('<a></a>', {
                                href: '#' + anchorId,
                                text: h2Text,
                                class: 'blue nav-link'
                            });

                            // Добавляем ссылку в элемент списка
                            $navItem.append($navLink);
                            // Добавляем элемент в список навигации
                            $navList.append($navItem);
                        });

                        // Очищаем старую навигацию и добавляем новую
                        $navContainer.find('ul').remove();
                        $navContainer.append($navList);
                    }
                }

                // Обработчик клика по ссылкам навигации (делегирование событий)
                $(document).on('click', '.article-nav a.nav-link', function(e) {
                    e.preventDefault();

                    var targetId = $(this).attr('href');
                    var $target = $(targetId);

                    if ($target.length) {
                        // Вычисляем позицию с учетом отступа 20px
                        var targetPosition = $target.offset().top - 20;

                        // Плавная прокрутка к цели
                        $('html, body').animate({
                            scrollTop: targetPosition
                        }, 800); // 800ms - скорость анимации
                    }
                });
            });
        });
    </script>
<?php endif; ?>