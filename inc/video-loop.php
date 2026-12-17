<div class="video-item round-20 oh" style="background: linear-gradient(180deg, rgba(242, 246, 250, 0.00) 28.92%, #F2F6FA 56.17%);">
    <div class="thumb img-full posr pic-shadow">
        <a href="<?php the_permalink(); ?>" class="block">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('blog'); ?>
            <?php else : ?>
                <img src="<?php echo $args['image'] ?? ''; ?>" alt="<?php the_title(); ?>">
            <?php endif; ?>
        </a>
    </div>
    <div class="title fz18 fw600 lh150 pt-15 pb-30 pl-25 pr-25">
        <a href="<?php the_permalink(); ?>" class="def"><?php the_title(); ?></a>
    </div>
</div>