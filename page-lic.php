<?php /* Template Name: Лицензии */ get_header(); ?>
<div class="wrap">
    <h1 class="fz40 bold mb-35"><?php the_title(); ?></h1>
    <div class="diplom-row  grid grid-col-5 gap-30 img-full mb-80">
        <?php if(get_field('лицензии')): ?>
        <?php while(has_sub_field('лицензии')): ?>
        <div class="diplom-item">
            <?php
             $image = get_sub_field('изображение'); 
             if( $image ): 
                $url = $image['url']; 
                $title = $image['title']; 
                $alt = $image['alt']; 
                $size = 'licenzia'; 
                $thumb = $image['sizes'][ $size ]; 
            ?>
            <a href="<?php echo esc_url($url); ?>" data-fancybox="diplom" class="doctor-diplom-item zoom posr block mb-20">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($alt); ?>" />   
                <span class="zoom-icon flex aic jcc bg-fff round-full absolute tr">
                    <i data-svg='<?php echo get_template_directory_uri(); ?>/images/zoom2.svg'></i>
                </span>
            </a>
            <?php endif; ?>
            <div class="fz18 fw600"><?php the_sub_field('заголовок'); ?></div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
    <div class="fz40 bold mb-40">Реквизиты</div>
    <div class="recvizit bg-blue2 round-25 p-30 fz16 fw500 mb-140">
        <?php if(get_field('реквизиты')): ?>
        <?php while(has_sub_field('реквизиты')): ?>
        <div class="recvizit-row flex aic jcsb gap-20">
            <?php the_sub_field('наименование'); ?> <span class="bold blue ttu tar"><?php the_sub_field('значение'); ?></span>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
        
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>