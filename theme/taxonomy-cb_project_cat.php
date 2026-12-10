<?php
defined('ABSPATH') || exit;
get_header();
global $wp_query;
$term  = get_queried_object();
$items = [['name' => 'Главная', 'url' => '/'], ['name' => 'Проекты', 'url' => '/projects/']];
$chain = cb_term_chain($term);
foreach ($chain as $i => $t) {
    $items[] = ['name' => $t->name, 'url' => $i === count($chain) - 1 ? '' : cb_rel(get_term_link($t))];
}
cb_breadcrumbs($items);
$kids  = get_terms(['taxonomy' => 'cb_project_cat', 'parent' => $term->parent ?: $term->term_id, 'hide_empty' => false]);
$paged = max(1, get_query_var('paged'));
?>
<div class="wrap">
  <div class="page-head"><h1><?= esc_html($term->name) ?></h1><?php if ($paged === 1 && trim(term_description($term))) : ?><div class="clamp" data-clamp><?= wp_kses_post(term_description($term)) ?><button type="button" class="link" data-clamp-btn>Читать полностью</button></div><?php endif; ?></div>
  <?php if ($kids && !is_wp_error($kids)) : ?><div class="chips"><?php foreach ($kids as $k) : ?><a class="chip<?= $k->term_id === $term->term_id ? ' on' : '' ?>" href="<?= esc_attr(cb_rel(get_term_link($k))) ?>"><?= esc_html($k->name) ?></a><?php endforeach; ?></div><?php endif; ?>
  <div class="prj-grid"><?php while (have_posts()) : the_post(); cb_project_card(get_post()); endwhile; ?></div>
  <?php if ($wp_query->max_num_pages > 1) : ?><nav class="pager"><?php for ($i = 1; $i <= $wp_query->max_num_pages; $i++) : ?><a class="<?= $i === $paged ? 'on' : '' ?>" href="<?= esc_attr(cb_rel(get_pagenum_link($i))) ?>"><?= $i ?></a><?php endfor; ?></nav><?php endif; ?>
  <div class="cta-band"><div><b>Хотите так же?</b><span>Расскажите о празднике — пришлём смету и эскиз в течение дня.</span></div><button type="button" class="btn btn-primary btn-lg" data-modal="calc">Рассчитать кенди-бар</button></div>
  <?php if ($paged === 1) {
      cb_ai_summary(sprintf('«%s» — портфолио мастерской десертов CandyBar: %d %s с фото. Оформляем сладкие столы, готовим десерты с логотипом и корпоративные подарки под ключ в Москве.', $term->name, $wp_query->found_posts, cb_plural($wp_query->found_posts, 'реализованный проект', 'реализованных проекта', 'реализованных проектов')), [['Проектов в разделе', (string) $wp_query->found_posts], ['География', 'Москва и Московская область'], ['Заказ', cb_s('phone') . ', ' . cb_s('email')]]);
  } ?>
</div>
<?php get_footer();
