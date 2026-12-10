<?php
defined('ABSPATH') || exit;
get_header();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Наши клиенты']]);
$brands = get_posts(['post_type' => 'cb_brand', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC']);
?>
<div class="wrap">
  <div class="page-head"><h1>Наши клиенты</h1></div>
  <div class="brand-grid"><?php foreach ($brands as $b) : ?><a href="<?= esc_attr(cb_rel(get_permalink($b))) ?>"><img src="<?= esc_attr(cb_att_url(get_post_thumbnail_id($b), 'medium')) ?>" alt="<?= esc_attr($b->post_title) ?>" loading="lazy"></a><?php endforeach; ?></div>
  <?php cb_ai_summary('С CandyBar работают банки, автоимпортёры, косметические и FMCG-бренды: мы делаем десерты с логотипом, корпоративные подарки и кенди-бары для презентаций и мероприятий.', [['Компаний в портфолио', (string) count($brands)], ['Примеры', implode(', ', array_slice(wp_list_pluck($brands, 'post_title'), 0, 8))]]); ?>
</div>
<?php get_footer();
