<?php
defined('ABSPATH') || exit;
get_header();
$v     = cb_variant();
$home  = get_option('cb_home', []);
$r     = cb_rating();
$faq   = array_map(fn($i) => [$i['q'], $i['a']], array_slice((get_option('cb_faq', [])[0]['items'] ?? []), 0, 6));
$summary = function () {
    cb_ai_summary(
        'CandyBar — московская мастерская европейских и американских десертов с 2011 года. Делаем макаруны, капкейки, печенье, торты, кейк-попсы и маршмеллоу; наносим логотипы и фото; собираем подарочные наборы и оформляем кенди-бары. Доставляем по Москве и за МКАД.',
        [['Адрес', cb_s('address')], ['Телефон', cb_s('phone')], ['Режим работы', cb_s('worktime')], ['Минимальная сумма заказа', cb_price(cb_s('minOrderSum', 1000))], ['Доставка по Москве', 'от 500 ₽, заказ до 16:00 — на следующий день'], ['Самовывоз', 'бесплатно, Измайловский вал, 20с3']],
        'CandyBar коротко'
    );
};
/** Первое фото проекта из раздела портфолио */
$prj_img = function ($slug) {
    $p = get_posts(['post_type' => 'cb_project', 'numberposts' => 1, 'tax_query' => [['taxonomy' => 'cb_project_cat', 'field' => 'slug', 'terms' => $slug]]]);
    return $p ? cb_att_url(get_post_thumbnail_id($p[0]), 'large') : CB_URI . '/assets/img/about.webp';
};
?>
<h1 class="sr-only">Мастерская десертов CandyBar — макаруны, капкейки, торты и кенди-бары на заказ в Москве</h1>

<?php if ($v === 'a') : /* ================= A «Маркет» ================= */ ?>
<div class="wrap">
  <section class="hero-a">
    <div class="hero-slider" data-slider>
      <?php foreach (($home['slides'] ?? []) as $i => $s) : ?>
      <a class="hero-slide<?= $i ? '' : ' on' ?>" href="<?= esc_attr($s['link']) ?>"><picture><source media="(min-width: 1024px)" srcset="<?= esc_attr(cb_att_url($s['desktop'])) ?>"><source media="(min-width: 640px)" srcset="<?= esc_attr(cb_att_url($s['tablet'])) ?>"><img src="<?= esc_attr(cb_att_url($s['mobile'])) ?>" alt="<?= esc_attr($s['name']) ?>" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?>></picture></a>
      <?php endforeach; ?>
      <div class="hero-dots"></div>
    </div>
    <div class="hero-side">
      <?php foreach (array_slice($home['popular'] ?? [], 0, 2) as $c) : ?>
      <a class="promo" href="<?= esc_attr($c['url']) ?>"><img src="<?= esc_attr(cb_att_url($c['image'], 'large')) ?>" alt="" loading="lazy"><span><?= esc_html($c['name']) ?> <?= cb_i('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php cb_trust(); ?>
  <section class="sec"><div class="sec-head"><h2>Каталог десертов</h2><a class="sec-more" href="/catalog/">Весь каталог <?= cb_i('arrow') ?></a></div><?php cb_cat_tiles(cb_cat_children(0, 'left'), 'tiles-a'); ?></section>
  <?php
  cb_rail(cb_cat_products('makaruny'), 'Хиты: французские макаруны', '/catalog/makaruny');
  cb_rail(cb_cat_products('kapkeyki'), 'Капкейки', '/catalog/kapkeyki');
  cb_rail(cb_cat_products('vse-deserty-s-logotipom'), 'Десерты с вашим логотипом', '/catalog/vse-deserty-s-logotipom');
  cb_steps();
  cb_rail(cb_cat_products('sladkie-podarochnye-nabory'), 'Подарочные наборы', '/catalog/sladkie-podarochnye-nabory');
  cb_projects_strip(8);
  cb_reviews_strip();
  cb_brands_strip();
  ?>
  <div class="two-col"><?php $summary(); cb_faq($faq, 'Вопросы о мастерской'); ?></div>
</div>

<?php elseif ($v === 'b') : /* ================= B «Бутик» ================= */ ?>
<section class="hero-b">
  <img class="hero-b-bg" src="<?= esc_attr($prj_img('na-den-rozhdenia')) ?>" alt="" fetchpriority="high">
  <div class="wrap hero-b-in">
    <p class="eyebrow">Мастерская десертов · Москва · с 2011</p>
    <p class="display">Десерты, которые становятся частью праздника</p>
    <p class="lead">Макаруны, капкейки и торты ручной работы. Подберём вкусы и палитру под ваше событие.</p>
    <div class="btns"><a class="btn btn-primary btn-lg" href="/catalog/">Смотреть коллекции</a><button type="button" class="btn btn-ghost btn-lg" data-modal="custom">Индивидуальный заказ</button></div>
  </div>
</section>
<div class="wrap">
  <section class="sec collections">
    <div class="sec-head center"><p class="eyebrow">Коллекции</p><h2>Выберите повод</h2></div>
    <div class="ed-grid">
      <?php
      $cols = [
          ['Свадьба', 'Палитра и декор под вашу свадьбу', '/catalog/svadebnye-deserty', $prj_img('na-svadby')],
          ['С вашим логотипом', 'Корпоративные подарки и презентации', '/catalog/vse-deserty-s-logotipom', cb_att_url($home['popular'][0]['image'] ?? 0, 'large')],
          ['Подарочные наборы', 'Готовые боксы к любому празднику', '/catalog/sladkie-podarochnye-nabory', cb_att_url($home['popular'][1]['image'] ?? 0, 'large')],
          ['Кенди-бар под ключ', 'Десерты, посуда и декоратор', '/projects/oformlenie-candybarov/', $prj_img('oformlenie-candybarov')],
      ];
      foreach ($cols as $i => $c) : ?>
      <a class="ed ed-<?= $i ?>" href="<?= esc_attr($c[2]) ?>"><img src="<?= esc_attr($c[3]) ?>" alt="" loading="lazy"><span class="ed-cap"><b><?= esc_html($c[0]) ?></b><small><?= esc_html($c[1]) ?></small><em>Смотреть <?= cb_i('arrow') ?></em></span></a>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="sec"><div class="sec-head center"><p class="eyebrow">Бестселлеры</p><h2>Макаруны ручной работы</h2></div><div class="grid grid-4"><?php foreach (cb_cat_products('makaruny', 8) as $id) { cb_product_card($id); } ?></div><p class="center"><a class="btn btn-ghost" href="/catalog/makaruny">Все макаруны</a></p></section>
  <section class="story">
    <img src="<?= esc_attr(CB_URI . '/assets/img/about.webp') ?>" alt="Капкейки с ягодами CandyBar" loading="lazy">
    <div><p class="eyebrow">О мастерской</p><h2>Каждый десерт — ручная работа</h2>
      <p>С 2011 года мы готовим французские макаруны, капкейки, печенье и торты из натуральных продуктов: сливочного масла, бельгийского шоколада, миндальной муки и свежих ягод. Более 2500 сочетаний цветов, вкусов и начинок, а если нужного нет — сделаем по вашему эскизу.</p>
      <dl class="story-num"><div><dt>15</dt><dd>лет опыта</dd></div><div><dt>590+</dt><dd>десертов в каталоге</dd></div><div><dt><?= esc_html($r['avg']) ?></dt><dd>средняя оценка</dd></div></dl>
      <a class="btn btn-ghost" href="/help/company/">О компании</a></div>
  </section>
  <section class="sec"><div class="sec-head center"><p class="eyebrow">Новинки сезона</p><h2>Капкейки и торты</h2></div><div class="grid grid-4"><?php foreach (array_merge(cb_cat_products('kapkeyki', 4), cb_cat_products('torty', 4)) as $id) { cb_product_card($id); } ?></div></section>
  <?php cb_projects_strip(6, 'Мы оформили'); cb_reviews_strip(6, 'Говорят гости'); cb_brands_strip(); ?>
  <div class="two-col"><?php $summary(); cb_faq($faq, 'Вопросы'); ?></div>
</div>

<?php else : /* ================= C «Праздник» ================= */ ?>
<section class="hero-c"><div class="wrap hero-c-in">
  <div class="hero-c-text">
    <span class="tag">🎉 Под ключ за 2 часа до начала</span>
    <p class="display">Кенди-бар на ваш праздник</p>
    <p class="lead">Десерты в цветах события, посуда, декор и декоратор. Свадьбы, дни рождения, детские праздники и корпоративы в Москве.</p>
    <div class="calc calc-hero" data-calc-inline>
      <label>Сколько гостей? <output data-guests-out>30</output></label>
      <input type="range" min="10" max="300" step="5" value="30" data-guests>
      <div class="calc-chips"><button type="button" data-per="2">Фуршет</button><button type="button" class="on" data-per="3">Кенди-бар</button><button type="button" data-per="5">Главное угощение</button></div>
      <div class="calc-res">≈ <b data-calc-qty>90</b> десертов · от <b data-calc-sum>13 500 ₽</b></div>
      <button type="button" class="btn btn-primary btn-lg btn-block" data-modal="calc">Получить смету за 15 минут</button>
    </div>
  </div>
  <div class="hero-c-collage">
    <img src="<?= esc_attr($prj_img('na-svadby')) ?>" alt="Свадебный кенди-бар" fetchpriority="high">
    <img src="<?= esc_attr($prj_img('detskie-prazdniki')) ?>" alt="Детский кенди-бар" loading="lazy">
    <img src="<?= esc_attr($prj_img('dlya-kompanii')) ?>" alt="Корпоративный кенди-бар" loading="lazy">
    <span class="sticker"><?= cb_stars($r['avg']) ?><b><?= esc_html($r['avg']) ?></b> <?= $r['count'] ?> отзывов</span>
  </div>
</div></section>
<div class="wrap">
  <section class="sec"><div class="sec-head center"><h2>Какой у вас повод?</h2></div>
    <div class="occ">
      <?php
      $occ = [
          ['💍', 'Свадьба', '/catalog/svadebnye-deserty', $prj_img('na-svadby')],
          ['🎂', 'День рождения', '/catalog/sladkie-podarochnye-nabory/nabory-na-den-rozhdeniya', $prj_img('na-den-rozhdenia')],
          ['🧸', 'Детский праздник', '/projects/oformlenie-candybarov/detskie-prazdniki/', $prj_img('detskie-prazdniki')],
          ['🏢', 'Корпоратив', '/catalog/vse-deserty-s-logotipom', $prj_img('dlya-kompanii')],
          ['🎄', 'Новый год', '/catalog/podarki-na-novyy-god', cb_att_url($home['slides'][0]['mobile'] ?? 0)],
          ['🚗', 'Презентация, автосалон', '/projects/oformlenie-candybarov/dlya-avtosalonov/', $prj_img('dlya-avtosalonov')],
      ];
      foreach ($occ as $o) : ?>
      <a class="occ-item" href="<?= esc_attr($o[2]) ?>"><img src="<?= esc_attr($o[3]) ?>" alt="" loading="lazy"><span><i><?= $o[0] ?></i><?= esc_html($o[1]) ?></span></a>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="sec steps steps-c"><h2>Как мы делаем праздник</h2><ol class="steps-list">
    <li><span class="steps-n">1</span><b>Заявка</b><p>Расскажите о дате, числе гостей и стиле. Можно просто прислать референсы.</p></li>
    <li><span class="steps-n">2</span><b>Смета и эскиз</b><p>Подберём десерты, цвета и посуду, пришлём смету и визуализацию.</p></li>
    <li><span class="steps-n">3</span><b>Производство</b><p>Готовим всё вручную за 1–3 дня в собственном цехе в Москве.</p></li>
    <li><span class="steps-n">4</span><b>Доставка и сборка</b><p>Декоратор соберёт сладкий стол за 2 часа до начала и заберёт посуду.</p></li>
  </ol><p class="center"><button type="button" class="btn btn-primary btn-lg" data-modal="calc">Оставить заявку</button></p></section>
  <?php
  cb_projects_strip(8, 'Наши кенди-бары');
  cb_rail(cb_cat_products('makaruny'), 'Соберите свой стол: макаруны', '/catalog/makaruny');
  cb_rail(cb_cat_products('kapkeyki'), 'Капкейки', '/catalog/kapkeyki');
  cb_rail(cb_cat_products('keyk-popsy'), 'Кейк-попсы', '/catalog/keyk-popsy');
  cb_trust('trust-c');
  cb_reviews_strip();
  cb_brands_strip();
  ?>
  <div class="two-col"><?php $summary(); cb_faq($faq, 'Частые вопросы'); ?></div>
</div>
<?php endif; ?>
<?php get_footer();
