<?php
defined('ABSPATH') || exit;
get_header();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Отзывы']]);
$q = get_posts(['post_type' => 'cb_review', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC']);
$r = cb_rating();
?>
<div class="wrap">
  <div class="page-head"><h1>Отзывы клиентов</h1></div>
  <div class="reviews-hero"><div class="reviews-big"><b><?= esc_html($r['avg']) ?></b><?= cb_stars($r['avg']) ?><span><?= $r['count'] ?> <?= cb_plural($r['count'], 'отзыв', 'отзыва', 'отзывов') ?></span></div><p>Спасибо клиентам за доверие. Здесь — все отзывы о заказах десертов и кенди-баров.</p><button type="button" class="btn btn-primary" data-modal="review">Оставить отзыв</button></div>
  <div class="reviews-grid" data-reveal="18">
  <?php foreach ($q as $p) : $rt = (int) get_post_meta($p->ID, '_cb_rating', true) ?: 5; ?>
    <figure class="review"><div class="review-top"><?= cb_stars($rt) ?><time><?= esc_html(get_the_date('d.m.Y', $p)) ?></time></div><blockquote><?= nl2br(esc_html(wp_strip_all_tags($p->post_content))) ?></blockquote><figcaption><?= esc_html($p->post_title) ?></figcaption></figure>
  <?php endforeach; ?>
  </div>
  <div class="more"><button type="button" class="btn btn-ghost btn-lg" data-reveal-more>Показать ещё</button></div>
</div>
<?php get_footer();
