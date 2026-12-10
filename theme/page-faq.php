<?php
defined('ABSPATH') || exit;
get_header();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Вопросы и ответы']]);
$groups = get_option('cb_faq', []);
?>
<div class="wrap narrow">
  <div class="page-head"><h1>Вопросы и ответы</h1><p class="muted">Ответы о десертах, доставке, оплате и оформлении. Не нашли ответ — позвоните <?= esc_html(cb_s('phone')) ?>.</p></div>
  <div class="chips"><?php foreach ($groups as $i => $g) : ?><a class="chip" href="#faq-<?= $i ?>"><?= esc_html($g['name']) ?></a><?php endforeach; ?></div>
  <?php foreach ($groups as $i => $g) : ?>
  <section class="sec" id="faq-<?= $i ?>"><h2 class="h3"><?= esc_html($g['name']) ?></h2><?php cb_faq(array_map(fn($it) => [$it['q'], $it['a']], $g['items']), '', false); ?></section>
  <?php endforeach; ?>
</div>
<?php get_footer();
