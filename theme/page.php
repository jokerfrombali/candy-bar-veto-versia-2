<?php
defined('ABSPATH') || exit;
get_header();
the_post();
$wc = function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page());
$items = [['name' => 'Главная', 'url' => '/']];
foreach (array_reverse(get_post_ancestors(get_the_ID())) as $a) {
    $items[] = ['name' => get_the_title($a), 'url' => cb_rel(get_permalink($a))];
}
$items[] = ['name' => get_the_title()];
cb_breadcrumbs($items);
$h1 = get_post_meta(get_the_ID(), '_cb_h1', true) ?: get_the_title();
?>
<div class="wrap <?= $wc ? 'woo-page' : 'narrow' ?>">
  <div class="page-head"><h1><?= esc_html($h1) ?></h1></div>
  <?php if (!$wc) { cb_ai_summary(get_post_meta(get_the_ID(), '_cb_ai_lead', true), cb_meta_json(get_the_ID(), '_cb_ai_facts'), 'Коротко'); } ?>
  <div class="prose page-content"><?php the_content(); ?></div>
  <?php if (!$wc) { cb_faq(cb_meta_json(get_the_ID(), '_cb_ai_faq')); } ?>
</div>
<?php get_footer();
