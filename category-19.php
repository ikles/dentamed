<?php get_header(); ?>

<?php
$current_category = get_queried_object();
$current_category_id = isset($current_category->term_id) ? (int) $current_category->term_id : 0;

/**
 * Получаем все используемые значения поля spec в записях текущей категории.
 */
$used_specs = array();

$filter_query = new WP_Query(array(
    'post_type'              => 'video',
    'posts_per_page'         => -1,
    'post_status'            => 'publish',
    'fields'                 => 'ids',
    'ignore_sticky_posts'    => true,
    'no_found_rows'          => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
    'cat'                    => $current_category_id,
));

if ($filter_query->have_posts()) {
    foreach ($filter_query->posts as $video_id) {
        $video_specs = get_field('spec', $video_id);

        if (!empty($video_specs) && is_array($video_specs)) {
            foreach ($video_specs as $spec_value) {
                $used_specs[$spec_value] = $spec_value;
            }
        }
    }
}
wp_reset_postdata();

/**
 * Получаем choices из ACF-поля spec и оставляем только те, которые реально есть в записях.
 */
$spec_choices = array();
$field_object = get_field_object('spec');

if (!empty($field_object['choices']) && is_array($field_object['choices'])) {
    foreach ($field_object['choices'] as $value => $label) {
        if (isset($used_specs[$value])) {
            $spec_choices[$value] = $label;
        }
    }
}

/**
 * Видео отзывы — записи типа reviews с заполненным полем "код_видео".
 */
$video_reviews_query = new WP_Query(array(
    'post_type'      => 'reviews',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_key'       => 'дата',
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
    'meta_query'     => array(
        array(
            'key'     => 'код_видео',
            'value'   => '',
            'compare' => '!=',
        ),
    ),
));

$has_video_reviews = $video_reviews_query->have_posts();
?>

<div class="wrap">
    <h1 class="fz40 bold mb-25"><?php echo single_cat_title('', false); ?></h1>

    <?php if (!empty($spec_choices) || $has_video_reviews) : ?>
        <div class="work-filter flex fxww gap-10 fz14 bold lh130 mb-45" data-video-filter>
            <button type="button"
                class="work-filter-button border38 fz14 bold round-30 blue bg-fff fff bg-76"
                data-filter="all">
                Все Видео
            </button>

            <?php foreach ($spec_choices as $spec_value => $spec_label) : ?>
                <button type="button"
                    class="work-filter-button border38 fz14 bold round-30 blue bg-fff"
                    data-filter="<?php echo esc_attr($spec_value); ?>">
                    <?php echo esc_html($spec_label); ?>
                </button>
            <?php endforeach; ?>

            <?php if ($has_video_reviews) : ?>
                <button type="button"
                    class="work-filter-button border38 fz14 bold round-30 blue bg-fff"
                    data-filter="videoreviews">
                    Видеоотзывы
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="mb-140">
        <div class="blog-category grid grid-col-4 gap-30" data-video-grid>
            <?php
            $videos_query = new WP_Query(array(
                'post_type'      => 'video',
                'posts_per_page' => -1,
                'cat'            => $current_category_id,
            ));
            ?><?php if ($videos_query->have_posts()) : ?>
            <?php while ($videos_query->have_posts()) : $videos_query->the_post(); ?>
                <?php
                $video_specs = get_field('spec');
                $data_specs = '';

                if (!empty($video_specs) && is_array($video_specs)) {
                    $data_specs = implode(',', array_map('sanitize_key', $video_specs));
                }
                ?>

                <div class="video-item round-20 oh"
                    data-specs="<?php echo esc_attr($data_specs); ?>"
                    style="background: linear-gradient(180deg, rgba(242, 246, 250, 0.00) 28.92%, #F2F6FA 56.17%);">
                    <div class="thumb img-full posr pic-shadow">
                        <a href="<?php the_permalink(); ?>" class="block">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('blog'); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url($args['image'] ?? ''); ?>" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                        </a>
                        <span class="play-icon block absolute z-2"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/play2.svg'></i></span>
                    </div>
                    <div class="title fz18 fw600 lh150 pt-15 pb-30 pl-25 pr-25">
                        <a href="<?php the_permalink(); ?>" class="def"><?php the_title(); ?></a>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>

        <?php
        /**
         * Видео отзывы — выводим в этой же сетке по шаблону video-item, видео в попапе.
         */
        if ($has_video_reviews) :
            $review_counter = 1;

            while ($video_reviews_query->have_posts()) : $video_reviews_query->the_post();
                $review_id    = get_the_ID();
                $review_video = get_field('код_видео', $review_id);

                if (empty($review_video)) {
                    continue;
                }

                // Превью видео
                $review_image     = get_field('изображение_видео', $review_id);
                $review_image_url = '';

                if (is_array($review_image) && isset($review_image['ID'])) {
                    $review_thumb = wp_get_attachment_image_src($review_image['ID'], 'blog');
                    if ($review_thumb) {
                        $review_image_url = $review_thumb[0];
                    }
                } elseif (is_numeric($review_image)) {
                    $review_thumb = wp_get_attachment_image_src($review_image, 'blog');
                    if ($review_thumb) {
                        $review_image_url = $review_thumb[0];
                    }
                } elseif (is_string($review_image) && $review_image !== '') {
                    $review_image_url = $review_image;
                }

                $review_author = get_field('автор', $review_id);
                $review_title  = get_the_title($review_id);

                if (empty($review_title) && !empty($review_author)) {
                    $review_title = $review_author;
                }
        ?>

                <div class="video-item round-20 oh"
                    data-specs="videoreviews"
                    data-video-review="1"
                    style="background: linear-gradient(180deg, rgba(242, 246, 250, 0.00) 28.92%, #F2F6FA 56.17%);">
                    <a href="#popup-videoreview-<?php echo esc_attr($review_counter); ?>" class="thumb img-full posr pic-shadow block js_open_popup">
                        <?php if (!empty($review_image_url)) : ?>
                            <img src="<?php echo esc_url($review_image_url); ?>" alt="<?php echo esc_attr($review_title); ?>">
                        <?php elseif (has_post_thumbnail($review_id)) : ?>
                            <?php echo get_the_post_thumbnail($review_id, 'blog'); ?>
                        <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/upload/thumb-video.jpg" alt="<?php echo esc_attr($review_title); ?>">
                        <?php endif; ?>
                        <span class="play-icon block absolute z-2"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/play2.svg'></i></span>
                    </a>
                    <div class="title fz18 fw600 lh150 pt-15 pb-30 pl-25 pr-25">
                        <a href="#popup-videoreview-<?php echo esc_attr($review_counter); ?>" class="def js_open_popup"><?php echo esc_html($review_title); ?></a>
                    </div>
                </div>

                <div class="popup popup-video fixed z-31 p-40 round-25 tr" id="popup-videoreview-<?php echo esc_attr($review_counter); ?>">
                    <div class="popup-iframe posr w-full oh round-25">
                        <?php echo html_entity_decode($review_video); ?>
                    </div>
                </div>

        <?php
                $review_counter++;
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
        </div>
    </div>

    <?php include TEMPLATEPATH . '/inc/feedback.php'; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterContainer = document.querySelector('[data-video-filter]');
        const grid = document.querySelector('[data-video-grid]');

        if (!filterContainer || !grid) {
            return;
        }

        const buttons = filterContainer.querySelectorAll('[data-filter]');
        const items = grid.querySelectorAll('[data-specs]');
        const pagination = document.querySelector('.wp-pagenavi');

        const applyFilter = function(filterValue) {
            let visibleCount = 0;

            items.forEach(function(item) {
                const specs = (item.dataset.specs || '')
                    .split(',')
                    .map(function(value) {
                        return value.trim();
                    })
                    .filter(Boolean);

                const isReview = item.hasAttribute('data-video-review');
                let isVisible;

                if (filterValue === 'videoreviews') {
                    isVisible = isReview;
                } else if (filterValue === 'all') {
                    isVisible = !isReview;
                } else {
                    isVisible = !isReview && specs.includes(filterValue);
                }

                item.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    visibleCount++;
                }
            });

            buttons.forEach(function(button) {
                const isActive = button.dataset.filter === filterValue;
                button.classList.toggle('fff', isActive);
                button.classList.toggle('bg-76', isActive);
            });

            if (pagination) {
                pagination.style.display = filterValue === 'all' ? '' : 'none';
            }

            grid.classList.toggle('is-empty', visibleCount === 0);
        };

        filterContainer.addEventListener('click', function(event) {
            const button = event.target.closest('[data-filter]');

            if (!button) {
                return;
            }

            event.preventDefault();
            applyFilter(button.dataset.filter);
        });

        // Стартовое состояние: видеоотзывы скрыты, пока не выбрана вкладка "Видеоотзывы".
        applyFilter('all');
    });
</script>

<?php get_footer(); ?>