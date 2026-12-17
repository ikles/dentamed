<?php /* Template Name: Вакансии */ get_header(); ?>

<div class="wrap">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <h1 class="fz40 bold mb-35"><?php the_title(); ?></h1>
            <div class="vacancia-list last mb-175">
                <?php if (get_field('список_вакансий')): ?>
                    <?php while (has_sub_field('список_вакансий')): ?>
                        <div class="vacancia-item bg-blue2 round-30 mb-12">
                            <div class="title pointer flex aie jcsb gap-20 p-30">
                                <div class="rr">
                                    <h2 class="fz24 fw600 mb-17"><?php the_sub_field('заголовок'); ?></h2>
                                    <ul class="bottom flex aic fxww gap-10 fz16 fw500">
                                        <?php if (get_sub_field('опыт')) { ?>
                                            <li class="bg-fff round-60 pl-15 pr-15 flex aic lh" style="height: 29px;"><?php the_sub_field('опыт'); ?></li>
                                        <?php } ?>
                                        <?php if (get_sub_field('график')) { ?>
                                            <li class="bg-fff round-60 pl-15 pr-15 flex aic lh" style="height: 29px;"><?php the_sub_field('график'); ?></li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <div class="arrow fz16 fw600 blue">Подробнее</div>
                            </div>
                            <div class="text fz16 lh180  flex vert gap-25 p-30 hide"><?php the_sub_field('текст'); ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

        <?php endwhile;
    endif; ?>
        <?php wp_reset_query(); ?>
            </div>
            <section class="feedback feedback-vacan posr round-25 mb-140" style="min-height: 0;">
                <div class="name fz40 bold mb-60" style="max-width: 873px">Хотите у нас работать?</div>
                <div class="txt fz20 fw500 mb-20">Звоните по номеру: <a class="def bold" href="tel:<?php the_field('телефон', 'option'); ?>"><?php the_field('телефон', 'option'); ?></a></div>
                <div class="txt fz20 fw500">Отправьте свое резюме на почту: <a class="blue under" href="mailto:<?php the_field('email', 'option'); ?>"><?php the_field('email', 'option'); ?></a></div>
                <div class="feedback-pic absolute"><img src="<?php echo get_template_directory_uri(); ?>/images/bg-feedback.png" alt=""></div>
            </section>

</div>

<?php get_footer(); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $(document).ready(function() {
            $('.vacancia-item').each(function() {
                var $item = $(this);
                var $title = $item.find('.title');
                var $text = $item.find('.text');
                var $arrow = $item.find('.arrow');

                // Изначально скрываем контент
                $text.hide();

                // Обработчик клика на заголовок
                $title.click(function() {
                    // Закрываем все остальные элементы аккордеона
                    $('.vacancia-item').not($item).removeClass('active').find('.text').slideUp();
                    $('.vacancia-item').not($item).find('.arrow').text('Подробнее');

                    // Переключаем текущий элемент
                    if ($item.hasClass('active')) {
                        // Закрываем
                        $item.removeClass('active');
                        $text.slideUp();
                        $arrow.text('Подробнее');
                    } else {
                        // Открываем
                        $item.addClass('active');
                        $text.slideDown();
                        $arrow.text('Скрыть');
                    }
                });
            });
        });
    });
</script>