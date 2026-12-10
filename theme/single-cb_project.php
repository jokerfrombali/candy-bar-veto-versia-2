<?php
defined('ABSPATH') || exit;
get_header();
the_post();
$terms = get_the_terms(get_the_ID(), 'cb_project_cat');
$items = [['name' => 'Главная', 'url' => '/'], ['name' => 'Проекты', 'url' => '/projects/']];
if ($terms && !is_wp_error($terms)) {
    foreach (cb_term_chain($terms[0]) as $t) {
        $items[] = ['name' => $t->name, 'url' => cb_rel(get_term_link($t))];
    }
}
$items[] = ['name' => get_the_title()];
cb_breadcrumbs($items);
$gallery = array_values(array_filter(array_map('intval', (array) get_post_meta(get_the_ID(), '_cb_gallery', true))));
$all     = array_merge([get_post_thumbnail_id()], $gallery);
$service = get_option('cb_project_service_' . ($terms && !is_wp_error($terms) ? cb_term_chain($terms[0])[0]->slug : ''), '');
?>
<div class="wrap">
  <div class="page-head"><h1><?php the_title(); ?></h1></div>
  <div class="prj-detail">
    <div class="masonry" data-lightbox><?php foreach ($all as $g) : ?><a href="<?= esc_attr(cb_att_url($g, 'large')) ?>"><img src="<?= esc_attr(cb_att_url($g, 'cb_card')) ?>" alt="<?= esc_attr(get_the_title()) ?>" loading="lazy"></a><?php endforeach; ?></div>
    <aside class="prj-aside"><div class="cta-card"><b>Понравился проект?</b><p>Сделаем похожий стол под ваш праздник: подберём десерты, палитру и декор.</p><button type="button" class="btn btn-primary btn-block btn-lg" data-modal="calc">Рассчитать стоимость</button><a class="btn btn-ghost btn-block" href="<?= esc_attr(cb_phone_href()) ?>"><?= esc_html(cb_s('phone')) ?></a></div></aside>
  </div>
  <div class="prose narrow"><?php the_content(); ?><?= wp_kses_post($service) ?></div>
  <?php cb_projects_strip(4, 'Другие проекты'); ?>
</div>
<?php get_footer();
