<?php
/**
 * Каталог v2: корень, разделы и поиск. Все товары раздела выводятся сразу,
 * фильтры/сортировка/«Показать ещё» — на клиенте (мгновенно и работает в статике).
 */
defined('ABSPATH') || exit;
get_header();
global $wp_query;
$term   = is_product_category() ? get_queried_object() : null;
$search = is_search();

if (!$term && !$search) : /* ----- корень каталога ----- */
    cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Каталог']]); ?>
<div class="wrap">
  <div class="page-head"><h1>Каталог сладостей и десертов</h1><p class="muted"><?= (int) wp_count_posts('product')->publish ?> десертов собственного производства · доставка по Москве</p></div>
  <section class="favs" data-favs hidden><div class="sec-head"><h2>Избранное</h2></div><div class="grid" data-favs-grid></div></section>
  <?php cb_cat_tiles(null, 'tiles-catalog'); ?>
  <?php cb_rail(cb_cat_products('makaruny'), 'Популярное', '/catalog/makaruny'); ?>
  <?php cb_ai_summary(
      'В каталоге CandyBar — более 590 десертов собственного производства: макаруны, капкейки, печенье, торты, пирожные, кейк-попсы, маршмеллоу и безе, а также подарочные наборы к праздникам и десерты с логотипом или фото. Доставка по Москве и за МКАД.',
      [['Разделов каталога', (string) count(cb_cat_children(0, 'cat'))], ['Товаров', (string) wp_count_posts('product')->publish], ['Минимальная сумма заказа', cb_price(cb_s('minOrderSum', 1000))], ['Срок изготовления', '1–3 дня, заказ до 16:00 — доставка на следующий день']]
  ); ?>
</div>
<?php get_footer(); return; endif;

/* ----- раздел или поиск ----- */
if ($term) {
    cb_cat_breadcrumbs($term);
    $h1   = get_term_meta($term->term_id, 'cb_h1', true) ?: $term->name;
    $lead = wp_strip_all_tags(term_description($term));
    $kids = cb_cat_children($term->term_id, 'cat');
    if (!$kids && $term->parent) {
        $kids = cb_cat_children($term->parent, 'cat'); // соседние разделы — быстрый переход
    }
} else {
    cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Поиск']]);
    $h1   = 'Поиск: «' . get_search_query() . '»';
    $lead = '';
    $kids = [];
}
$posts  = $wp_query->posts;
$types  = $flavors = [];
$prices = [];
foreach ($posts as $p) {
    foreach (array_filter(array_map('trim', explode(',', cb_prop($p->ID, 'Тип десерта')))) as $t) {
        $types[$t] = ($types[$t] ?? 0) + 1;
    }
    if ($f = trim(cb_prop($p->ID, 'Вкус'))) {
        $flavors[$f] = ($flavors[$f] ?? 0) + 1;
    }
    $pr = (float) get_post_meta($p->ID, '_price', true);
    if ($pr > 0) {
        $prices[] = $pr;
    }
}
arsort($types);
arsort($flavors);
$n = count($posts);
?>
<div class="wrap">
  <div class="page-head">
    <h1><?= esc_html($h1) ?> <sup class="muted"><?= $n ?></sup></h1>
    <?php if ($lead) : ?><div class="clamp" data-clamp><p><?= esc_html($lead) ?></p><button type="button" class="link" data-clamp-btn>Читать полностью</button></div><?php endif; ?>
  </div>
  <?php if ($kids) : ?>
  <div class="chips chips-img"><?php foreach ($kids as $k) : ?><a class="chip<?= $term && $k->term_id === $term->term_id ? ' on' : '' ?>" href="<?= esc_attr(cb_rel(get_term_link($k))) ?>"><img src="<?= esc_attr(cb_term_img($k, 'thumbnail')) ?>" alt="" loading="lazy"><?= esc_html($k->name) ?></a><?php endforeach; ?></div>
  <?php endif; ?>

  <div class="catalog" data-catalog>
    <aside class="filters" id="filters" aria-label="Фильтры">
      <div class="filters-head"><b>Фильтры</b><button type="button" class="hbtn" data-filters-close aria-label="Закрыть"><?= cb_i('close') ?></button></div>
      <?php if ($prices) : ?>
      <fieldset class="f-group"><legend>Цена за шт., ₽</legend><div class="f-price"><input type="number" inputmode="numeric" data-f="pmin" placeholder="от <?= (int) min($prices) ?>"><input type="number" inputmode="numeric" data-f="pmax" placeholder="до <?= (int) max($prices) ?>"></div></fieldset>
      <?php endif; ?>
      <fieldset class="f-group"><legend>Быстро</legend>
        <label class="f-check"><input type="checkbox" data-f="fast"> Изготовим за 1 день</label>
        <label class="f-check"><input type="checkbox" data-f="single"> Можно от 1 шт.</label>
      </fieldset>
      <?php if (count($types) > 1) : ?>
      <fieldset class="f-group"><legend>Тип десерта</legend><?php foreach (array_slice($types, 0, 10, true) as $t => $c) : ?><label class="f-check"><input type="checkbox" data-f="type" value="<?= esc_attr($t) ?>"> <?= esc_html($t) ?> <small><?= $c ?></small></label><?php endforeach; ?></fieldset>
      <?php endif; ?>
      <?php if (count($flavors) > 1) : ?>
      <fieldset class="f-group"><legend>Вкус</legend><div class="f-scroll"><?php foreach (array_slice($flavors, 0, 24, true) as $t => $c) : ?><label class="f-check"><input type="checkbox" data-f="flavor" value="<?= esc_attr($t) ?>"> <?= esc_html($t) ?> <small><?= $c ?></small></label><?php endforeach; ?></div></fieldset>
      <?php endif; ?>
      <div class="filters-foot"><button type="button" class="btn btn-ghost" data-f-reset>Сбросить</button><button type="button" class="btn btn-primary" data-filters-close>Показать <span data-found><?= $n ?></span></button></div>
    </aside>

    <div class="catalog-main">
      <div class="toolbar">
        <button type="button" class="btn btn-ghost btn-sm toolbar-filter" data-filters-open><?= cb_i('filter') ?> Фильтры <i class="count" data-f-count hidden>0</i></button>
        <span class="muted">Найдено: <b data-found><?= $n ?></b></span>
        <label class="sort">Сортировка <select data-sort><option value="order">Наш выбор</option><option value="price-asc">Сначала дешевле</option><option value="price-desc">Сначала дороже</option><option value="name">По названию</option><option value="min">Минимальный заказ</option></select></label>
      </div>
      <div class="active-filters" data-active-filters></div>
      <?php if ($posts) : ?>
      <div class="grid" data-grid><?php foreach ($posts as $i => $p) { cb_product_card($p->ID, $i > 7); } ?></div>
      <div class="more"><button type="button" class="btn btn-ghost btn-lg" data-more hidden>Показать ещё</button><p class="muted small" data-shown></p></div>
      <div class="empty" data-empty hidden><p>Ничего не нашлось с такими фильтрами.</p><button type="button" class="btn btn-ghost" data-f-reset>Сбросить фильтры</button></div>
      <?php else : ?>
      <div class="empty"><p>По вашему запросу ничего не найдено. Попробуйте другое слово или посмотрите <a href="/catalog/">весь каталог</a>.</p></div>
      <?php endif; ?>

      <?php if ($term) :
          $seo = get_term_meta($term->term_id, 'cb_seo_text', true);
          if ($seo) {
              echo '<section class="sec seo-text clamp" data-clamp><div>' . wp_kses_post($seo) . '</div><button type="button" class="link" data-clamp-btn>Читать полностью</button></section>';
          }
          echo '<div class="two-col">';
          cb_ai_summary(sprintf('Раздел «%s» мастерской десертов CandyBar: %s', $term->name, $lead), cb_meta_json($term->term_id, 'cb_ai_facts', true), 'Коротко о разделе');
          cb_faq(cb_meta_json($term->term_id, 'cb_ai_faq', true));
          echo '</div>';
      endif; ?>
    </div>
  </div>
</div>
<?php get_footer();
