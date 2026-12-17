<?php /* Template Name: Контакты */ get_header(); ?>
<div class="wrap">
    <h1 class="fz40 bold mb-55">Контакты</h1>
    <section class="contact-row flex oh round-25 mb-140">
        <div class="contact-info fz16 lh130 bg-blue2 fxs  flex vert gap-30">
            <div class="contact-field flex aic gap-15">
                <img src="<?php echo get_template_directory_uri(); ?>/images/contact-adres.svg" alt="">
                <div class="txt">
                    <div class="fz24 fw600 lh150 mb-2">Адрес</div>
                    <p>354000 Россия, Краснодарский край, г. Сочи, ул. Советская д 65, 2 этаж</p>
                </div>
            </div>
            <div class="contact-field flex aic gap-15">
                <img src="<?php echo get_template_directory_uri(); ?>/images/contact-phone.svg" alt="">
                <div class="txt">
                    <div class="fz24 fw600 lh150 mb-2">Телефон</div>
                    <p><a href="tel:<?php the_field('телефон','option'); ?>" class="def"><?php the_field('телефон','option'); ?></a></p>
                </div>
            </div>
            <div class="contact-field flex aic gap-15">
                <img src="<?php echo get_template_directory_uri(); ?>/images/contact-time.svg" alt="">
                <div class="txt">
                    <div class="fz24 fw600 lh150 mb-2">Режим работы</div>
                    <p><?php the_field('время_работы','option'); ?></p>
                </div>
            </div>
            <div class="contact-field flex aic gap-15">
                <img src="<?php echo get_template_directory_uri(); ?>/images/contact-time.svg" alt="">
                <div class="txt">
                    <div class="fz24 fw600 lh150 mb-2">E-mail</div>
                    <a href="mailto:<?php the_field('email','option'); ?>" class="def"><?php the_field('email','option'); ?></a>
                </div>
            </div>
        </div>
        <div class="contact-map fxg">
            <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A0b5f9c14f61eba9c426d6062cf7eeb246b5a28dd6ec259274c4f58f0a75de771&amp;width=100%25&amp;lang=ru_RU&amp;scroll=true"></script>
        </div>
    </section>
    <?php include (TEMPLATEPATH . '/inc/feedback.php'); ?>
</div>
<?php get_footer(); ?>
