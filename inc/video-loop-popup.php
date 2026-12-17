<a href="#popup-video-<?php echo $countvideo; ?>" class="video-item round-20 oh block js_open_popup" style="background: linear-gradient(180deg, rgba(242, 246, 250, 0.00) 28.92%, #F2F6FA 56.17%);">
    <span class="thumb img-full posr pic-shadow block">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('blog'); ?>
        <?php else : ?>
            <img src="<?php echo $args['image'] ?? ''; ?>" alt="<?php the_title(); ?>">
        <?php endif; ?>
        <span class="play-icon block absolute z-2"><i data-svg='<?php echo get_template_directory_uri(); ?>/images/play2.svg'></i></span>
    </span>
    <span class="title fz18 fw600 lh150 def pt-15 pb-30 pl-25 pr-25 block">
        <?php the_title(); ?>
    </span>
</a>
<div class="popup popup-video fixed z-31 p-40 round-25 tr" id="popup-video-<?php echo $countvideo; ?>">
    <div class="popup-iframe posr">
        <?php 
            $videodzen = get_field('videodzen');
            echo html_entity_decode($videodzen);
        ?>
    </div>
</div>