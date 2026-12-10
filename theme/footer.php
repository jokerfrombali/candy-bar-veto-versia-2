<?php
defined('ABSPATH') || exit;
$phone = cb_s('phone');
$tel   = cb_phone_href();
$tree  = cb_cat_tree();
$min   = (int) cb_s('minOrderSum', 1000);
?>
</main>

<footer class="ftr"><div class="wrap">
  <div class="ftr-top">
    <div class="ftr-brand">
      <img src="<?= esc_attr(CB_URI . '/assets/img/logo.webp') ?>" alt="CandyBar" width="150" height="40" loading="lazy">
      <p>Мастерская европейских и американских десертов в Москве с 2011 года. Макаруны, капкейки, торты, десерты с логотипом и кенди-бары под ключ.</p>
      <a class="ftr-phone" href="<?= esc_attr($tel) ?>"><?= esc_html($phone) ?></a>
      <a href="mailto:<?= esc_attr(cb_s('email')) ?>"><?= esc_html(cb_s('email')) ?></a>
      <p class="muted"><?= esc_html(cb_s('address')) ?><br><?= esc_html(cb_s('worktime')) ?></p>
      <button type="button" class="btn btn-primary" data-modal="call">Заказать звонок</button>
    </div>
    <nav class="ftr-col"><b>Каталог</b><?php foreach (array_slice($tree, 0, 12) as $n) : ?><a href="<?= esc_attr($n['url']) ?>"><?= esc_html($n['term']->name) ?></a><?php endforeach; ?></nav>
    <nav class="ftr-col"><b>Услуги</b><a href="/projects/oformlenie-candybarov/">Кенди-бары под ключ</a><a href="/catalog/vse-deserty-s-logotipom">Десерты с логотипом</a><a href="/catalog/deserty-s-fotografiyami">Десерты с фото</a><a href="/catalog/svadebnye-deserty">Свадебные десерты</a><a href="/catalog/piramidy-s-desertami_1">Пирамиды из десертов</a><a href="/projects/">Портфолио</a></nav>
    <nav class="ftr-col"><b>Покупателям</b><a href="/help/delivery/">Доставка</a><a href="/help/payment/">Оплата</a><a href="/info/faq/">Вопросы и ответы</a><a href="/reviews/">Отзывы</a><a href="/brands/">Наши клиенты</a><a href="/help/company/">О компании</a><a href="/info/vacancy/">Вакансии</a><a href="/contacts/">Контакты</a></nav>
  </div>
  <div class="ftr-bottom"><span>© 2011–<?= date('Y') ?> CandyBar — мастерская десертов</span><a href="/help/personal-data/">Политика конфиденциальности</a><a href="/help/user-agreement/">Публичная оферта</a><a href="/llms.txt">llms.txt</a></div>
  <?php cb_variant_switch(); ?>
</div></footer>

<nav class="tabbar" aria-label="Быстрое меню">
  <a href="/"><?= cb_i('home') ?><span>Главная</span></a>
  <button type="button" data-open-menu><?= cb_i('grid') ?><span>Каталог</span></button>
  <button type="button" data-open-search><?= cb_i('search') ?><span>Поиск</span></button>
  <a href="/catalog/?fav=1" data-fav-link><?= cb_i('heart') ?><span>Избранное</span><i class="count" data-fav-count hidden>0</i></a>
  <button type="button" data-open-cart><?= cb_i('bag') ?><span>Корзина</span><i class="count" data-cart-count hidden>0</i></button>
</nav>

<!-- Боковое меню / каталог (мобильная версия и вариант B) -->
<aside class="drawer drawer-left" id="menu" hidden aria-label="Меню">
  <div class="drawer-head"><b>Меню</b><button type="button" class="hbtn" data-close aria-label="Закрыть"><?= cb_i('close') ?></button></div>
  <div class="drawer-body">
    <div class="menu-search"></div>
    <nav class="menu-links"><?php foreach (cb_main_nav() as $n) : ?><a href="<?= esc_attr($n[1]) ?>"><?= esc_html($n[0]) ?></a><?php endforeach; ?></nav>
    <b class="menu-cap">Каталог</b>
    <div class="menu-tree"><?php foreach ($tree as $n) : ?>
      <?php if ($n['children']) : ?><details><summary><img src="<?= esc_attr($n['img']) ?>" alt="" loading="lazy"><?= esc_html($n['term']->name) ?><?= cb_i('down') ?></summary><a class="all" href="<?= esc_attr($n['url']) ?>">Все: <?= esc_html($n['term']->name) ?></a><?php foreach ($n['children'] as $c) : ?><a href="<?= esc_attr($c['url']) ?>"><?= esc_html($c['term']->name) ?></a><?php endforeach; ?></details>
      <?php else : ?><a class="leaf" href="<?= esc_attr($n['url']) ?>"><img src="<?= esc_attr($n['img']) ?>" alt="" loading="lazy"><?= esc_html($n['term']->name) ?></a><?php endif; ?>
    <?php endforeach; ?></div>
    <div class="menu-contacts"><a class="ftr-phone" href="<?= esc_attr($tel) ?>"><?= esc_html($phone) ?></a><span class="muted"><?= esc_html(cb_s('worktime')) ?></span></div>
  </div>
</aside>

<!-- Корзина -->
<aside class="drawer drawer-right" id="cart" hidden aria-label="Корзина">
  <div class="drawer-head"><b>Корзина</b><button type="button" class="hbtn" data-close aria-label="Закрыть"><?= cb_i('close') ?></button></div>
  <div class="drawer-body" data-cart-body></div>
  <div class="drawer-foot" data-cart-foot hidden>
    <div class="minbar"><div class="minbar-txt" data-min-txt></div><div class="minbar-track"><i data-min-bar></i></div></div>
    <div class="cart-sum"><span>Итого</span><b data-cart-sum>0 ₽</b></div>
    <p class="muted small">Доставка по Москве от 500 ₽ или бесплатный самовывоз. Минимальная сумма заказа — <?= esc_html(cb_price($min)) ?>.</p>
    <button type="button" class="btn btn-primary btn-lg btn-block" data-checkout>Оформить заказ</button>
    <button type="button" class="btn btn-ghost btn-block" data-close>Продолжить покупки</button>
  </div>
</aside>

<!-- Модальные окна -->
<div class="modal" id="modal" hidden role="dialog" aria-modal="true"><div class="modal-box">
  <button type="button" class="hbtn modal-x" data-close aria-label="Закрыть"><?= cb_i('close') ?></button>
  <form class="form" data-lead>
    <h3 data-m-title>Заказать звонок</h3>
    <p class="muted" data-m-sub>Перезвоним в рабочее время, обычно в течение 15 минут.</p>
    <div class="calc" data-m-calc hidden>
      <label>Количество гостей <output data-guests-out>30</output></label>
      <input type="range" min="10" max="300" step="5" value="30" data-guests>
      <div class="calc-chips"><button type="button" data-per="2">Лёгкий фуршет · 2 десерта</button><button type="button" class="on" data-per="3">Кенди-бар · 3 десерта</button><button type="button" data-per="5">Основное угощение · 5</button></div>
      <div class="calc-res">Нужно примерно <b data-calc-qty>90</b> десертов · бюджет от <b data-calc-sum>13 500 ₽</b></div>
    </div>
    <input type="hidden" name="type" value="call"><input type="hidden" name="text" value="">
    <label>Имя<input name="name" required autocomplete="name"></label>
    <label>Телефон<input name="phone" type="tel" required autocomplete="tel" placeholder="+7 (___) ___-__-__"></label>
    <label data-m-comment hidden>Комментарий<textarea name="comment" rows="3" placeholder="Дата, повод, пожелания по цветам и вкусам"></textarea></label>
    <button class="btn btn-primary btn-lg btn-block" type="submit">Отправить</button>
    <p class="muted small">Нажимая кнопку, вы соглашаетесь с <a href="/help/personal-data/">политикой обработки персональных данных</a>.</p>
    <p class="form-msg" data-m-msg hidden></p>
  </form>
</div></div>
<div class="overlay" hidden data-close></div>
<div class="toast" role="status" aria-live="polite" hidden></div>
<?php wp_footer(); ?>
</body>
</html>
