<?php
defined('ABSPATH') || exit;
get_header();
the_post();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => 'Контакты']]);
$c = cb_s('coordinates', ['37.719855', '55.785043']);
?>
<div class="wrap">
  <div class="page-head"><h1>Контакты</h1></div>
  <div class="contacts-grid">
    <div class="contacts-card">
      <dl class="spec">
        <div><dt>Телефон</dt><dd><a href="<?= esc_attr(cb_phone_href()) ?>"><?= esc_html(cb_s('phone')) ?></a></dd></div>
        <div><dt>E-mail</dt><dd><a href="mailto:<?= esc_attr(cb_s('email')) ?>"><?= esc_html(cb_s('email')) ?></a></dd></div>
        <div><dt>Адрес</dt><dd><?= esc_html(cb_s('address')) ?></dd></div>
        <div><dt>Режим работы</dt><dd><?= esc_html(cb_s('worktime')) ?></dd></div>
        <div><dt>Самовывоз</dt><dd>Пн–Пт 10:00–19:30, бесплатно</dd></div>
      </dl>
      <div class="btns"><button type="button" class="btn btn-primary" data-modal="call">Заказать звонок</button><a class="btn btn-ghost" href="https://yandex.ru/maps/?rtext=~<?= esc_attr($c[1] . ',' . $c[0]) ?>" target="_blank" rel="noopener">Построить маршрут</a></div>
      <img class="contacts-img" src="<?= esc_attr(CB_URI . '/assets/img/company.webp') ?>" alt="Производство мастерской десертов CandyBar" loading="lazy">
    </div>
    <div class="map"><iframe title="CandyBar на карте" src="https://yandex.ru/map-widget/v1/?ll=<?= esc_attr($c[0] . ',' . $c[1]) ?>&z=16&pt=<?= esc_attr($c[0] . ',' . $c[1]) ?>,pm2rdm" loading="lazy"></iframe></div>
  </div>
  <?php cb_ai_summary(get_post_meta(get_the_ID(), '_cb_ai_lead', true) ?: 'Мастерская десертов CandyBar находится в Москве по адресу Измайловский вал, д. 20, стр. 3 (ст. м. «Семёновская»). Заказы принимаем по телефону ' . cb_s('phone') . ' и на сайте.', [['Адрес', cb_s('address')], ['Телефон', cb_s('phone')], ['E-mail', cb_s('email')], ['Режим работы', cb_s('worktime')]]); ?>
  <div class="prose"><?php the_content(); ?></div>
</div>
<?php get_footer();
