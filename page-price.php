<?php /* Template Name: Цены */ get_header(); ?>
<div class="wrap">
    <h1 class="fz40 bold mb-35"><?php the_title(); ?></h1>
    <div class="accordion last mb-100">
        
        <?php
        // Получаем данные из нового поля ACF
        $price_groups = get_field('pricelist');
        
        if ($price_groups && is_array($price_groups)) :
            foreach ($price_groups as $group) :
                $group_title = $group['группа_название'];
                $group_table = $group['группа_таблица'];
                $is_subgroup = $group['подгруппа'];
                $subgroups = $group['подгруппа_список'];
                
                // Пропускаем если нет названия группы
                if (empty($group_title)) continue;
        ?>
        
        <div class="accordion-item oh round-30 bg-blue2 mb-12">
            <!-- Название группы -->
            <div class="title fz24 bold p-30 flex aic jcsb gap-10 pointer">
                <?php echo esc_html($group_title); ?>
                <div class="arrow-plus fxs"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/drop2.svg'></i></div>
            </div>
            
            <div class="txt fz18 lh150 hide">
                <?php if ($is_subgroup && $subgroups && is_array($subgroups)) : ?>
                    <!-- Если есть подгруппы -->
                    <?php foreach ($subgroups as $subgroup) : 
                        $subgroup_title = $subgroup['название'];
                        $subgroup_text = $subgroup['текст'];
                    ?>
                        <?php if (!empty($subgroup_title)) : ?>
                        <!-- Заголовок подгруппы -->
                        <div class="trhead flex aic jcsb gap-10 fz20 bold"><?php echo esc_html($subgroup_title); ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Контент подгруппы -->
                        <?php if (!empty($subgroup_text)) : ?>
                        <div class="service-price-table">
                            <?php echo apply_filters('the_content', $subgroup_text); ?>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                <?php elseif (!empty($group_table)) : ?>
                    <!-- Если нет подгрупп, но есть таблица группы -->
                    <div class="service-price-table">
                        <?php echo apply_filters('the_content', $group_table); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php endforeach; // foreach price_groups ?>
        
        <?php else : ?>
        <div class="alert alert-info">
            <p>Цены в настоящее время недоступны. Пожалуйста, проверьте позже.</p>
        </div>
        <?php endif; // if price_groups ?>
        
    </div>
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>