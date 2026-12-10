<?php
defined('ABSPATH') || exit;
get_header();
the_post();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Наши клиенты', 'url' => '/brands/'], ['name' => get_the_title()]]);
$detail = (int) get_post_meta(get_the_ID(), '_cb_detail_image', true);
?>
<div class="wrap narrow">
  <div class="page-head"><h1><?php the_title(); ?></h1></div>
  <div class="prose"><p><img src="<?= esc_attr(cb_att_url($detail ?: get_post_thumbnail_id(), 'large')) ?>" alt="<?= esc_attr(get_the_title()) ?>"></p><?php the_content(); ?>
  <p><?= esc_html(get_the_title()) ?> — клиент мастерской десертов CandyBar. Мы готовим для компаний десерты с логотипом, корпоративные подарочные наборы и оформляем кенди-бары для мероприятий.</p></div>
  <div class="cta-band"><div><b>Десерты с вашим логотипом</b><span>Макет бесплатно, тиражи от 20 шт.</span></div><a class="btn btn-primary btn-lg" href="/catalog/vse-deserty-s-logotipom">Смотреть каталог</a></div>
</div>
<?php get_footer();
