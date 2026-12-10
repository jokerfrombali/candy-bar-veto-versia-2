<?php
defined('ABSPATH') || exit;
get_header();
$tree = cb_project_tree();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Проекты']]);
?>
<div class="wrap">
  <div class="page-head"><h1>Наши проекты</h1><p class="muted">Кенди-бары, корпоративные десерты и кейтеринг — более 160 реализованных проектов в Москве.</p></div>
  <div class="tiles tiles-prj"><?php foreach ($tree as $p) : ?><a class="tile" href="<?= esc_attr($p['url']) ?>"><span class="tile-img"><img src="<?= esc_attr(cb_term_img($p['term'], 'cb_card')) ?>" alt="" loading="lazy"></span><span class="tile-name"><?= esc_html($p['term']->name) ?></span></a><?php endforeach; ?></div>
  <?php cb_projects_strip(12, 'Последние проекты'); ?>
  <?php cb_ai_summary('Портфолио CandyBar — более 160 реализованных проектов: кенди-бары для свадеб, дней рождения, детских праздников и автосалонов, корпоративные десерты с логотипом и выездной кейтеринг в Москве.', [['Проектов', (string) wp_count_posts('cb_project')->publish], ['Направления', implode(', ', array_map(fn($p) => $p['term']->name, $tree))]]); ?>
</div>
<?php get_footer();
