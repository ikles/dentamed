<?php get_header(); ?>
<div class="wrap">

    <h1 class="fz40 bold mb-25"><?php echo single_cat_title(); ?></h1>

    <?php
    // Получаем все возможные значения фильтра для кнопок
    $filter_options = array(
        'all' => 'Все работы',
        'hirurg' => 'Хирургическая стоматология',
        'implant' => 'Имплантация',
        'ortodont' => 'Ортодонтия',
        'vinir' => 'Виниры',
        'lechzub' => 'Лечение зубов',
        'protez' => 'Протезирование зубов',
        'prikus' => 'Исправление прикуса',
        'restavracia' => 'Реставрация'
    );

    // Преобразуем русские названия в значения полей ACF
    $filter_to_acf_value = array(
        'hirurg' => 'var1',
        'implant' => 'var2',
        'ortodont' => 'var3',
        'vinir' => 'var4',
        'lechzub' => 'var5',
        'protez' => 'var6',
        'prikus' => 'var7',
        'restavracia' => 'var8'
    );
    ?>

    <div class="work-filter flex fxww gap-10 fz14 bold lh130 mb-45">
        <button date-filter="all" class="work-filter-button border38 fz14 bold round-30 fff bg-76 active">Все работы</button>
        <button date-filter="hirurg" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Хирургическая стоматология</button>
        <button date-filter="implant" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Имплантация</button>
        <button date-filter="ortodont" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Ортодонтия</button>
        <button date-filter="vinir" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Виниры</button>
        <button date-filter="lechzub" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Лечение зубов</button>
        <button date-filter="protez" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Протезирование зубов</button>
        <button date-filter="prikus" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Исправление прикуса</button>
        <button date-filter="restavracia" class="work-filter-button border38 fz14 bold round-30 blue bg-fff">Реставрация</button>
    </div>

    <?php
    // Подготавливаем запрос для работ
    $work_args = array(
        'post_type' => 'portfolio',
        'posts_per_page' => -1, // Все работы
        'post_status' => 'publish',
    );

    $all_works = new WP_Query($work_args);

    if ($all_works->have_posts()) : ?>
        <div class="work mb-140">
            <div class="work-category grid grid-col-4 gap-30 mb-45">
                <?php
                while ($all_works->have_posts()) : $all_works->the_post();
                    $work_id = get_the_ID();

                    // Получаем данные работы
                    $treatment_time = get_field('срок_лечение', $work_id);
                    $treatment_methods = get_field('метод_лечения', $work_id);
                    $filter_values = get_field('workfilter', $work_id);
                    $photo_before = get_field('фото_до', $work_id);
                    $photo_after = get_field('фото_после', $work_id);

                    // Определяем CSS классы для фильтрации
                    $filter_classes = array();
                    if ($filter_values && is_array($filter_values)) {
                        foreach ($filter_values as $acf_value) {
                            // Находим соответствующий ключ фильтра
                            $filter_key = array_search($acf_value, $filter_to_acf_value);
                            if ($filter_key) {
                                $filter_classes[] = 'filter-' . $filter_key;
                            }
                        }
                    }

                    // Если есть хотя бы один метод лечения, создаем описание
                    $work_description = '';
                    if ($treatment_methods && is_array($treatment_methods)) {
                        $method_names = array();
                        foreach ($treatment_methods as $method) {
                            $method_names[] = $method->post_title;
                        }
                        $work_description = 'Проведенная работа: ' . implode(', ', $method_names);
                    }
                ?>

                    <div class="work-item oh round-25 <?php echo implode(' ', $filter_classes); ?> flex vert">
                        <div class="images posr oh">
                            <?php if ($photo_before && $photo_after) : ?>
                                <div class="splitpic splitpic-horizontal" data-orientation="horizontal">
                                    <div class="splitpic-images" data-start-percent="0">
                                        <div class="splitpic-image splitpic-right-image">
                                            <div>
                                                <img src="<?php echo esc_url($photo_before['sizes']['worksingle']); ?>"
                                                    alt="<?php echo esc_attr($photo_before['alt'] ?: 'Фото до лечения'); ?>">
                                            </div>
                                        </div>
                                        <div class="splitpic-image splitpic-left-image">
                                            <div>
                                                <img src="<?php echo esc_url($photo_after['sizes']['worksingle']); ?>"
                                                    alt="<?php echo esc_attr($photo_after['alt'] ?: 'Фото после лечения'); ?>">
                                            </div>
                                        </div>
                                        <div class="splitpic-bar"></div>
                                        <div class="splitpic-info absolute h-full z-3"></div>
                                    </div>
                                </div>
                            <?php elseif (has_post_thumbnail()) : ?>
                                <div class="single-image">
                                    <?php the_post_thumbnail('worksingle', array('class' => 'w-full h-auto')); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="info bg-blue2 p-30 fxg flex vert">
                            <?php if ($treatment_time) : ?>
                                <div class="time dif aic gap-10 fz15 fw600 gray85 bg-fff round-60 mb-15">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/clock.svg" alt="Время">
                                    Срок лечения: <?php echo esc_html($treatment_time); ?>
                                </div>
                            <?php endif; ?>

                            <div class="title fz18 fw600 def lh160 fxg mb-35">
                                <a href="<?php the_permalink(); ?>" class="def"><?php the_title(); ?></a>
                            </div>

                            <div class="more flex">
                                <a href="<?php the_permalink(); ?>" class="btn btn-boder flex aic jcc fz16 fw600">Подробнее</a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            </div>
        </div>

    <?php
        wp_reset_postdata();
    else : ?>
    <?php endif; ?>

    <?php include(TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $(document).ready(function() {
            // Инициализация фильтра
            function initFilter() {
                // Проверяем наличие элементов для каждого фильтра и скрываем кнопки если элементов нет
                $('.work-filter-button').each(function() {
                    var filterValue = $(this).attr('date-filter');

                    if (filterValue !== 'all') {
                        // Проверяем есть ли элементы с таким фильтром
                        var hasElements = $('.work-item.filter-' + filterValue).length > 0;

                        // Если элементов нет - скрываем кнопку
                        if (!hasElements) {
                            $(this).hide();
                        } else {
                            $(this).show();
                        }
                    }
                });

                // Обработчик клика на кнопки фильтра
                $('.work-filter-button').on('click', function() {
                    var filterValue = $(this).attr('date-filter');

                    // Убираем активный класс у всех кнопок
                    $('.work-filter-button').removeClass('active fff bg-76').addClass('blue bg-fff');

                    // Добавляем активный класс нажатой кнопке
                    $(this).removeClass('blue bg-fff').addClass('active fff bg-76');

                    // Показываем все элементы если выбран "Все работы"
                    if (filterValue === 'all') {
                        $('.work-item').fadeIn(300);
                    } else {
                        // Скрываем все элементы
                        $('.work-item').hide();

                        // Показываем только элементы с нужным классом фильтра
                        $('.work-item.filter-' + filterValue).fadeIn(300);
                    }
                });
            }

            // Вызываем инициализацию при загрузке страницы
            initFilter();
        });
    });
</script>