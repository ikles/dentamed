<?php get_header(); ?>
<?php
$dentamed_query   = trim(get_search_query());
$dentamed_terms   = function_exists('dentamed_search_terms') ? dentamed_search_terms() : array();
$dentamed_total   = (int) $GLOBALS['wp_query']->found_posts;
?>
<div class="wrap">
    <h1 class="fz40 bold mb-15">Результаты поиска</h1>

    <?php if ($dentamed_query !== '') : ?>
    <div class="fz16 fw500 lh150 gray85 mb-35">
        По запросу «<span class="def bold"><?php echo esc_html($dentamed_query); ?></span>»
        <?php if ($dentamed_total > 0) : ?>
            найдено совпадений: <span class="def bold"><?php echo $dentamed_total; ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if (have_posts()) : ?>

    <div class="search-result flex vert gap-20 mb-60">
        <?php while (have_posts()) : the_post(); ?>
        <?php
        $dentamed_label     = function_exists('dentamed_search_type_label') ? dentamed_search_type_label() : '';
        $dentamed_priority  = function_exists('dentamed_search_is_priority') && dentamed_search_is_priority();
        $dentamed_snippets  = function_exists('dentamed_search_snippets') ? dentamed_search_snippets(null, 2) : array();
        ?>
        <div class="search-result-item bg-blue2 round-25 posr p-30<?php echo $dentamed_priority ? ' is-service' : ''; ?>">
            <a href="<?php the_permalink(); ?>" class="absolute start w-full h-full z-2" aria-label="<?php the_title_attribute(); ?>"></a>

            <div class="flex fxww aic gap-10 mb-15">
                <?php if ($dentamed_label !== '') : ?>
                <span class="search-result-type dib fz14 bold lh130 round-30 <?php echo $dentamed_priority ? 'fff bg-76' : 'blue bg-fff border38'; ?>"><?php echo esc_html($dentamed_label); ?></span>
                <?php endif; ?>
                <span class="fz14 fw500 lh130 gray85"><?php echo get_the_date('j F Y'); ?></span>
            </div>

            <div class="title fz24 fw600 lh150 mb-15">
                <a href="<?php the_permalink(); ?>" class="def posr z-3">
                    <?php
                    echo function_exists('dentamed_search_highlight')
                        ? dentamed_search_highlight(get_the_title(), $dentamed_terms)
                        : esc_html(get_the_title());
                    ?>
                </a>
            </div>

            <?php if (!empty($dentamed_snippets)) : ?>
            <div class="search-result-text fz16 fw500 lh160 flex vert gap-10 mb-20">
                <?php foreach ($dentamed_snippets as $dentamed_snippet) : ?>
                <p><?php echo $dentamed_snippet; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="more flex">
                <a href="<?php the_permalink(); ?>" class="btn btn-boder flex aic jcc fz16 fw600 posr z-3">Перейти</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="mb-60">
        <?php
        if (function_exists('wp_pagenavi')) {
            wp_pagenavi();
        } else {
            the_posts_pagination(array(
                'mid_size'  => 1,
                'prev_text' => 'Назад',
                'next_text' => 'Вперёд',
            ));
        }
        ?>
    </div>

    <?php else : ?>

    <div class="search-empty bg-blue2 round-25 p-40 mb-60">
        <div class="fz24 fw600 lh150 mb-15">Ничего не найдено</div>
        <div class="fz16 fw500 lh160 gray85 mb-25">
            Попробуйте изменить запрос или задать вопрос — мы подскажем нужную услугу.
        </div>
        <form class="search-empty-form posr search-form oh round-60 bg-fff" role="search" method="get" action="<?php echo home_url('/'); ?>">
            <input class="w-full f1 fz15 lh130 def" name="s" type="text" value="<?php echo esc_attr($dentamed_query); ?>" placeholder="Поиск по сайту...">
            <button class="flex aic jcc absolute z-2 h-full round-60"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/search.svg'></i></button>
        </form>
    </div>

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>

    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>
