<section class="feedback posr round-25 mb-140">
    <div class="name fz40 bold mb-15" style="max-width: 873px">Запишитесь на <span class="blue">бесплатную</span> консультацию</div>
    <div class="txt fz20 fw500 mb-35">Позвоните нам или оставьте заявку — мы перезвоним в течение 5 минут</div>
    <div class="feedback-form-box posr" style="max-width: 813px;">
       
        <?php echo apply_shortcodes( '[contact-form-7 id="9e4efb6" title="Запишитесь на бесплатную консультацию"]' ); ?>
        
        <div class="field-phone absolute flex aic fxww gap-5 fz16">
            <?php $phone = get_field('телефон', 'option'); ?>
            Или позвоните нам <a class="def bold" href="tel:<?php echo preg_replace('/(?!^\+)\D+/', '', $phone); ?>"><?php the_field('телефон','option'); ?></a>
        </div>
    </div>
    <div class="feedback-pic absolute"><img src="<?php echo get_template_directory_uri(); ?>/images/bg-feedback.png" alt=""></div>
</section>
