<?php
/**
 * Карточка товара v2: всё для решения о покупке на первом экране
 * (цена за шт и итог, минимум и кратность, дата готовности, доставка, состав, сроки),
 * подробности — в секциях с липкой навигацией, рекомендации и недавно просмотренные.
 */
defined('ABSPATH') || exit;
get_header();
the_post();
$product = wc_get_product(get_the_ID());
$id      = $product->get_id();
$name    = $product->get_name();
$cat     = cb_primary_cat($id);
cb_cat_breadcrumbs($cat, $name);

$imgs  = array_values(array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids())));
$price = (float) $product->get_price();
$reg   = (float) $product->get_regular_price();
$min   = cb_min_qty($id);
$step  = cb_qty_step($id);
$buy   = $product->is_purchasable() && $price > 0;
$props = cb_props($id);
$r     = cb_rating();
$type  = cb_prop($id, 'Тип десерта');
$w     = cb_prop($id, 'Вес');
$pack  = (int) cb_prop($id, 'Количество в упаковке', 0);
$flav  = cb_prop($id, 'Вкус');
$life  = (int) cb_prop($id, 'Срок годности в днях', 0);
$days  = (int) cb_prop($id, 'Срок производства в днях', 0) ?: 2;
$comp  = cb_prop($id, 'Состав');
$fill  = cb_prop($id, 'Начинка');
$isCake = $cat && (strpos(implode(' ', wp_list_pluck(cb_term_chain($cat), 'slug')), 'torty') !== false);
$lead  = wp_strip_all_tags($product->get_short_description());
$json  = cb_product_json($product);
$custom = stripos($name . ' ' . get_the_content(), 'логотип') !== false || stripos(get_the_content(), 'цвет') !== false;
?>
<div class="wrap" data-viewed='<?= esc_attr($json) ?>'>
<div class="pd">
  <div class="pd-gallery" data-gallery>
    <div class="pd-main">
      <?php foreach ($imgs ?: [0] as $k => $img) : ?>
      <figure class="pd-slide"><img src="<?= esc_attr($img ? cb_att_url($img, 'woocommerce_single') : wc_placeholder_img_src()) ?>" alt="<?= esc_attr($name . ($k ? ' — фото ' . ($k + 1) : '')) ?>" <?= $k ? 'loading="lazy"' : 'fetchpriority="high"' ?> width="900" height="900"></figure>
      <?php endforeach; ?>
    </div>
    <?php if (count($imgs) > 1) : ?>
    <button type="button" class="pd-arrow prev" data-g="-1" aria-label="Предыдущее фото"><?= cb_i('left') ?></button><button type="button" class="pd-arrow next" data-g="1" aria-label="Следующее фото"><?= cb_i('right') ?></button>
    <div class="pd-thumbs"><?php foreach ($imgs as $k => $img) : ?><button type="button" class="<?= $k ? '' : 'on' ?>" data-thumb="<?= $k ?>" aria-label="Фото <?= $k + 1 ?>"><img src="<?= esc_attr(cb_att_url($img, 'thumbnail')) ?>" alt="" loading="lazy"></button><?php endforeach; ?></div>
    <?php endif; ?>
    <span class="pd-count" data-g-count><?= count($imgs) > 1 ? '1 / ' . count($imgs) : '' ?></span>
  </div>

  <div class="pd-info">
    <div class="pd-top"><?php if ($type) : ?><a href="<?= esc_attr($cat ? cb_rel(get_term_link($cat)) : '/catalog/') ?>" class="pd-type"><?= esc_html($type) ?></a><?php endif; ?><span class="muted">Арт. <?= esc_html($product->get_sku() ?: $id) ?></span></div>
    <h1 class="pd-title"><?= esc_html($name) ?></h1>
    <a class="pd-rating" href="#reviews"><?= cb_stars($r['avg']) ?> <b><?= esc_html($r['avg']) ?></b> · <?= $r['count'] ?> <?= cb_plural($r['count'], 'отзыв', 'отзыва', 'отзывов') ?> о мастерской</a>

    <ul class="pd-chips">
      <?php if ($w) : ?><li><?= cb_i('box') ?><span>Вес<b><?= esc_html($w) ?> г</b></span></li><?php endif; ?>
      <?php if ($pack > 1) : ?><li><?= cb_i('gift') ?><span>В упаковке<b><?= $pack ?> шт.</b></span></li><?php endif; ?>
      <li><?= cb_i('clock') ?><span>Изготовление<b><?= $days ?> <?= cb_plural($days, 'день', 'дня', 'дней') ?></b></span></li>
      <?php if ($life) : ?><li><?= cb_i('calendar') ?><span>Срок годности<b><?= $life ?> <?= cb_plural($life, 'день', 'дня', 'дней') ?></b></span></li><?php endif; ?>
      <?php if ($flav) : ?><li><?= cb_i('leaf') ?><span>Вкус<b><?= esc_html($flav) ?></b></span></li><?php endif; ?>
    </ul>

    <div class="pd-buy" data-p='<?= esc_attr($json) ?>' data-buybox>
      <?php if ($price > 0) : ?>
      <div class="pd-price"><b><?= esc_html(cb_price($price)) ?></b><span>за 1 шт.</span><?php if ($reg > $price) : ?><s><?= esc_html(cb_price($reg)) ?></s><span class="badge badge-sale">−<?= round(100 - $price / $reg * 100) ?>%</span><?php endif; ?></div>
      <?php if ($pack > 1) : ?><p class="muted small">Упаковка <?= $pack ?> шт. — <?= esc_html(cb_price($price * $pack)) ?></p><?php endif; ?>
      <?php else : ?>
      <div class="pd-price"><b>Цена по запросу</b></div>
      <?php endif; ?>

      <?php if ($buy) : ?>
      <div class="pd-qtyrow">
        <div class="qty qty-lg" data-min="<?= $min ?>" data-step="<?= $step ?>"><button type="button" data-q="-1" aria-label="Меньше"><?= cb_i('minus') ?></button><input type="number" inputmode="numeric" value="<?= $min ?>" min="<?= $min ?>" step="<?= $step ?>" aria-label="Количество" data-qty-main><button type="button" data-q="1" aria-label="Больше"><?= cb_i('plus') ?></button></div>
        <div class="pd-total"><span class="muted small">Итого</span><b data-line-total><?= esc_html(cb_price($price * $min)) ?></b></div>
      </div>
      <p class="pd-rule"><?= cb_i('info') ?> <?= $min > 1 ? 'Минимальный заказ — ' . $min . ' шт.' : 'Можно заказать от 1 шт.' ?><?= $step > 1 ? ' Количество кратно ' . $step . '.' : '' ?></p>
      <div class="minbar" data-pd-min hidden><div class="minbar-txt"></div><div class="minbar-track"><i></i></div></div>
      <div class="pd-btns">
        <button type="button" class="btn btn-primary btn-lg" data-add><?= cb_i('cart') ?><span>В корзину</span></button>
        <button type="button" class="btn btn-ghost btn-lg btn-icon" data-fav="<?= $id ?>" aria-label="В избранное"><?= cb_i('heart') ?></button>
      </div>
      <button type="button" class="btn btn-soft btn-block" data-modal="oneclick" data-product="<?= esc_attr($name) ?>">Купить в 1 клик — перезвоним за 15 минут</button>
      <details class="guests" <?= cb_variant() === 'c' ? 'open' : '' ?>><summary><?= cb_i('users') ?> Сколько нужно на ваших гостей?</summary>
        <div class="guests-in"><label>Гостей <input type="number" min="1" value="20" data-g-guests></label><label>На гостя <select data-g-per><option value="1">1 шт.</option><option value="2" selected>2 шт.</option><option value="3">3 шт. (кенди-бар)</option></select></label><button type="button" class="btn btn-ghost btn-sm" data-g-apply>Рассчитать</button></div>
        <p class="muted small" data-g-res>Для кенди-бара обычно берут 3–4 разных десерта по 1 шт. на гостя.</p>
      </details>
      <?php else : ?>
      <button type="button" class="btn btn-primary btn-lg btn-block" data-modal="oneclick" data-product="<?= esc_attr($name) ?>">Узнать цену и заказать</button>
      <?php endif; ?>
    </div>

    <ul class="pd-delivery">
      <li><?= cb_i('calendar') ?><div><b>Будет готово <span data-ready="<?= $days ?>">через <?= $days ?> <?= cb_plural($days, 'день', 'дня', 'дней') ?></span></b><span class="muted small">при заказе сегодня до 16:00</span></div></li>
      <li><?= cb_i('truck') ?><div><b>Доставка по Москве — <?= $isCake ? '1 500 ₽' : '500 ₽' ?></b><span class="muted small">10:00–19:00, интервал 4 часа · за МКАД от 600 ₽</span></div></li>
      <li><?= cb_i('pin') ?><div><b>Самовывоз — бесплатно</b><span class="muted small">Измайловский вал, 20с3 · Пн–Пт 10:00–19:30</span></div></li>
    </ul>
    <?php if ($custom || $min >= 10) : ?>
    <div class="pd-custom"><?= cb_i('brush') ?><div><b>Сделаем в цветах вашего праздника или с логотипом</b><span class="muted small">Подберём цвет, декор и упаковку. Макет — бесплатно.</span></div><button type="button" class="btn btn-ghost btn-sm" data-modal="custom" data-product="<?= esc_attr($name) ?>">Обсудить</button></div>
    <?php endif; ?>
    <?php if ($lead) : ?><p class="pd-lead"><?= esc_html($lead) ?></p><?php endif; ?>
  </div>
</div>

<nav class="pd-nav" data-pd-nav><a href="#about" class="on">Описание</a><?php if ($comp || $fill || $props) : ?><a href="#sostav">Состав и характеристики</a><?php endif; ?><a href="#storage">Хранение</a><a href="#delivery">Доставка и оплата</a><a href="#faq">Вопросы</a><a href="#reviews">Отзывы</a></nav>

<div class="pd-sections">
  <section id="about" class="pd-sec"><h2>Описание</h2><div class="prose"><?= wp_kses_post(wpautop(get_the_content())) ?></div></section>

  <?php if ($comp || $fill || $props) : ?>
  <section id="sostav" class="pd-sec"><h2>Состав и характеристики</h2>
    <?php if ($comp) : ?><p><b>Состав:</b> <?= esc_html($comp) ?></p><?php endif; ?>
    <?php if ($fill) : ?><p><b>Начинка:</b> <?= esc_html($fill) ?></p><?php endif; ?>
    <dl class="spec"><?php foreach ($props as $k => $val) : if (in_array($k, ['Состав', 'Начинка'], true)) { continue; } ?><div><dt><?= esc_html($k) ?></dt><dd><?= esc_html(is_array($val) ? implode(', ', $val) : $val) ?><?= $k === 'Вес' ? ' г' : '' ?></dd></div><?php endforeach; ?><div><dt>Производитель</dt><dd>Мастерская десертов CandyBar, Москва</dd></div></dl>
    <p class="muted small">Десерты могут содержать орехи, глютен, молоко и яйца. Если у гостей аллергия — напишите в комментарии к заказу, подскажем подходящие позиции.</p>
  </section>
  <?php endif; ?>

  <section id="storage" class="pd-sec"><h2>Хранение и сроки</h2>
    <div class="cards3">
      <div><?= cb_i('calendar') ?><b><?= $life ? $life . ' ' . cb_plural($life, 'день', 'дня', 'дней') : '2–5 дней' ?></b><span>срок годности</span></div>
      <div><?= cb_i('shield') ?><b>+2…+6 °C</b><span>храните в холодильнике в закрытой упаковке</span></div>
      <div><?= cb_i('clock') ?><b>20–30 минут</b><span>достаньте до подачи — так раскроется вкус</span></div>
    </div>
  </section>

  <section id="delivery" class="pd-sec"><h2>Доставка и оплата</h2>
    <table class="tbl"><thead><tr><th>Способ</th><th>Десерты</th><th>Торты</th><th>Когда</th></tr></thead><tbody>
      <tr><td>В пределах МКАД</td><td>500 ₽</td><td>1 500 ₽</td><td>10:00–19:00, интервал 4 часа</td></tr>
      <tr><td>За МКАД до 5 км</td><td>600 ₽</td><td>1 500 ₽ + 100 ₽/5 км</td><td>11:00–19:00, интервал 5 часов</td></tr>
      <tr><td>За МКАД дальше 5 км</td><td>600 ₽ + 100 ₽/5 км</td><td>1 500 ₽ + 100 ₽/5 км</td><td>11:00–19:00</td></tr>
      <tr><td>Самовывоз</td><td colspan="2">бесплатно</td><td>Пн–Пт 10:00–19:30</td></tr>
    </tbody></table>
    <p><b>Оплата:</b> наличными курьеру или при самовывозе, картой по ссылке после подтверждения заказа, по счёту для юридических лиц. Минимальная сумма заказа — <?= esc_html(cb_price(cb_s('minOrderSum', 1000))) ?>.</p>
    <p><a href="/help/delivery/">Подробнее о доставке</a> · <a href="/help/payment/">Об оплате</a></p>
  </section>

  <section id="faq" class="pd-sec"><h2>Вопросы о товаре</h2><?php cb_faq(cb_meta_json($id, '_cb_faq'), '', false); ?></section>
  <div id="reviews"><?php cb_reviews_strip(6, 'Отзывы о CandyBar'); ?></div>
  <?php cb_ai_summary('', cb_meta_json($id, '_cb_facts'), 'Коротко о товаре'); ?>
</div>

<?php
// Похожие — из того же раздела; «С этим заказывают» — из других разделов (кросс-продажи для кенди-бара)
$same = $cat ? get_posts(['post_type' => 'product', 'numberposts' => 12, 'fields' => 'ids', 'post__not_in' => [$id], 'orderby' => 'rand', 'tax_query' => [['taxonomy' => 'product_cat', 'terms' => $cat->term_id]]]) : [];
$root = $cat ? cb_term_chain($cat)[0]->slug : '';
$cross = [];
foreach (array_diff(['makaruny', 'kapkeyki', 'keyk-popsy', 'pechene', 'marshmellou', 'pirozhnye'], [$root]) as $slug) {
    $cross = array_merge($cross, array_slice(cb_cat_products($slug, 3), 0, 2));
}
cb_rail($same, 'Похожие товары', $cat ? cb_rel(get_term_link($cat)) : '');
cb_rail(array_slice($cross, 0, 10), 'С этим заказывают для сладкого стола');
?>
<section class="sec rail" data-recent hidden><div class="sec-head"><h2>Вы смотрели</h2></div><div class="rail-track" data-recent-track></div></section>
</div>

<?php if ($buy) : ?>
<div class="pd-sticky" data-pd-sticky hidden><div class="pd-sticky-in"><div><b data-line-total><?= esc_html(cb_price($price * $min)) ?></b><span class="muted small" data-line-qty><?= $min ?> шт.</span></div><button type="button" class="btn btn-primary btn-lg" data-add-main><?= cb_i('cart') ?> В корзину</button></div></div>
<?php endif; ?>
<?php get_footer();
