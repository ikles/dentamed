<div class="werating-item bg-blue2 round-15 p-40 h-full flex vert gap-20">
    <div class="pic flex jcc fxg"><img src="<?php the_sub_field('иконка'); ?>" alt=""></div>
    <div class="werating-star-row flex jcc gap-5 ">
        <img src="<?php echo get_template_directory_uri(); ?>/images/rating/star.svg" alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/images/rating/star.svg" alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/images/rating/star.svg" alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/images/rating/star.svg" alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/images/rating/star.svg" alt="">
    </div>
    <div class="txt">
        <?php the_sub_field('текст'); ?>
            </th>
    </div>
</div>
