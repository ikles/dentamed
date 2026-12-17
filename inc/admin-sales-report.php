<?php
/**
 * Служебная страница: услуги, в которых вручную заполнено поле «Акции список».
 * Админка → Акции → Акции в услугах
 */

add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=sale',
        'Акции в услугах',
        'Акции в услугах',
        'edit_posts',
        'sales-in-services',
        'dentamed_sales_in_services_page'
    );
});

function dentamed_sales_in_services_page() {
    $services = get_posts(array(
        'post_type'      => 'services',
        'post_status'    => array('publish', 'draft', 'private'),
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'meta_query'     => array(
            array('key' => 'акции_список', 'value' => '', 'compare' => '!='),
            array('key' => 'акции_список', 'value' => 'a:0:{}', 'compare' => '!='),
        ),
    ));
    ?>
    <div class="wrap">
        <h1>Услуги с заполненным полем «Акции список»</h1>
        <p>На этих страницах выводятся только выбранные вручную акции (привязки из самих акций и акции разделов игнорируются). Найдено: <b><?php echo count($services); ?></b></p>
        <table class="widefat striped">
            <thead><tr><th>Услуга</th><th>Родительский раздел</th><th>Акции</th><th>Статус</th><th></th></tr></thead>
            <tbody>
            <?php if (!$services) : ?>
                <tr><td colspan="5">Нет услуг с заполненным полем.</td></tr>
            <?php endif; ?>
            <?php foreach ($services as $s) :
                $sales = (array) get_field('акции_список', $s->ID);
                $parent = $s->post_parent ? get_post($s->post_parent) : null;
            ?>
                <tr>
                    <td><a href="<?php echo esc_url(get_permalink($s)); ?>" target="_blank"><b><?php echo esc_html($s->post_title); ?></b></a><br>
                        <small><?php echo esc_html(urldecode(get_permalink($s))); ?></small></td>
                    <td><?php echo $parent ? esc_html($parent->post_title) : '—'; ?></td>
                    <td><?php foreach ($sales as $sale) :
                        $sale = is_object($sale) ? $sale : get_post($sale);
                        if (!$sale) continue; ?>
                        <div><a href="<?php echo esc_url(get_edit_post_link($sale->ID)); ?>"><?php echo esc_html($sale->post_title); ?></a>
                        <?php if ($sale->post_status !== 'publish') echo ' <em>(' . esc_html($sale->post_status) . ')</em>'; ?></div>
                    <?php endforeach; ?></td>
                    <td><?php echo esc_html($s->post_status); ?></td>
                    <td><a class="button" href="<?php echo esc_url(get_edit_post_link($s->ID)); ?>">Редактировать</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
