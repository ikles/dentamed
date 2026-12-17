<?php get_header(); ?>
<div class="wrap">
    <div class="bcream fz14 lh130 mb-45">
        <?php
        if (function_exists('yoast_breadcrumb')) {
            yoast_breadcrumb('', '');
        }
        ?>
    </div>
    
    <h1 class="fz40 bold mb-25"><?php echo single_cat_title(); ?></h1>
    
    
    
<?php
$parent_cat_id = 9; // ID родительской рубрики

// Получаем дочерние категории
$child_categories = get_categories(array(
    'parent' => $parent_cat_id,
    'hide_empty' => true, // Показываем только непустые
    'orderby' => 'name',
    'order' => 'ASC'
));

// Получаем текущую категорию
$current_cat_id = get_queried_object_id();
?>

    <div class="work-filter flex fxww gap-10 fz14 bold lh130 mb-45">
        <?php if ($child_categories) : ?>
            <?php foreach ($child_categories as $category) : ?>
                <?php
                // Проверяем, является ли текущая категория активной
                $is_active = ($current_cat_id == $category->term_id) ? ' fff bg-76' : '';
                ?>
                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" 
                   class="work-filter-button border38 fz14 bold round-30 blue bg-fff <?php echo esc_attr($is_active); ?>">
                   <?php echo esc_html($category->name); ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="mb-140">
        <div class="blog-category  grid grid-col-3 gap-30">
            <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
            <?php include (TEMPLATEPATH . '/inc/blog-loop.php'); ?>
            <?php endwhile; endif; ?>
            <?php wp_reset_query(); ?>
        </div>
    </div>
    
   <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>

<?php get_footer(); ?>