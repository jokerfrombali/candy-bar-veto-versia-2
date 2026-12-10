<?php
defined('ABSPATH') || exit;
get_header();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Вакансии']]);
?>
<div class="wrap narrow">
  <div class="page-head"><h1>Вакансии</h1></div>
  <?php foreach (get_option('cb_vacancies', []) as $g) : ?>
  <section class="sec"><h2 class="h3"><?= esc_html($g['name']) ?></h2><div class="acc"><?php foreach ($g['items'] as $it) : ?><details><summary><h3><?= esc_html($it['q']) ?></h3><?= cb_i('plus') ?></summary><div class="acc-body"><?= wp_kses_post($it['a']) ?></div></details><?php endforeach; ?></div></section>
  <?php endforeach; ?>
</div>
<?php get_footer();
