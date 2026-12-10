<?php
defined('ABSPATH') || exit;
$v     = cb_variant();
$phone = cb_s('phone');
$tel   = cb_phone_href();
$logo  = CB_URI . '/assets/img/logo.webp';
$nav   = cb_main_nav();
$tree  = cb_cat_tree();
$search = '<form class="search" action="/" method="get" role="search" data-search><input type="hidden" name="post_type" value="product">' . cb_i('search') . '<input type="search" name="s" placeholder="Найти: макаруны, торт с логотипом…" autocomplete="off" aria-label="Поиск по каталогу"><div class="search-drop" hidden></div></form>';
$cartBtn = '<button type="button" class="hbtn hcart" data-open-cart aria-label="Корзина">' . cb_i('bag') . '<span class="hbtn-label" data-cart-total>Корзина</span><span class="count" data-cart-count hidden>0</span></button>';
$favBtn  = '<a class="hbtn hfav" href="/catalog/?fav=1" data-fav-link aria-label="Избранное">' . cb_i('heart') . '<span class="hbtn-label">Избранное</span><span class="count" data-fav-count hidden>0</span></a>';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="format-detection" content="telephone=no">
<meta name="theme-color" content="<?= ['a' => '#ffffff', 'b' => '#f6f1ea', 'c' => '#fff7f2'][$v] ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">К содержимому</a>

<?php if ($v === 'a') : /* ===== A «Маркет» ===== */ ?>
<div class="topbar"><div class="wrap topbar-in">
  <span><?= cb_i('pin') ?> <?= esc_html(cb_s('address')) ?></span>
  <span><?= cb_i('clock') ?> <?= esc_html(cb_s('worktime')) ?></span>
  <nav class="topbar-links"><a href="/help/delivery/">Доставка и оплата</a><a href="/projects/">Проекты</a><a href="/reviews/">Отзывы</a><a href="/brands/">Клиенты</a><a href="/contacts/">Контакты</a></nav>
</div></div>
<header class="hdr" data-sticky><div class="wrap hdr-in">
  <a class="logo" href="/" aria-label="CandyBar — на главную"><img src="<?= esc_attr($logo) ?>" alt="CandyBar" width="150" height="40"></a>
  <button type="button" class="btn btn-primary catbtn" data-mega aria-expanded="false"><?= cb_i('grid') ?> <span>Каталог</span></button>
  <?= $search ?>
  <div class="hphone"><a href="<?= esc_attr($tel) ?>"><?= esc_html($phone) ?></a><button type="button" class="link" data-modal="call">Перезвоните мне</button></div>
  <?= $favBtn . $cartBtn ?>
</div>
<div class="mega" hidden><div class="wrap mega-in">
  <ul class="mega-l"><?php foreach ($tree as $i => $n) : ?><li><a href="<?= esc_attr($n['url']) ?>" data-mega-i="<?= $i ?>" class="<?= $i ? '' : 'on' ?>"><img src="<?= esc_attr($n['img']) ?>" alt="" loading="lazy"><?= esc_html($n['term']->name) ?> <?= $n['children'] ? cb_i('right') : '' ?></a></li><?php endforeach; ?></ul>
  <?php foreach ($tree as $i => $n) : ?><div class="mega-r" data-mega-p="<?= $i ?>" <?= $i ? 'hidden' : '' ?>><a class="mega-title" href="<?= esc_attr($n['url']) ?>"><?= esc_html($n['term']->name) ?> <?= cb_i('arrow') ?></a><div class="mega-grid"><?php foreach ($n['children'] as $c) : ?><a href="<?= esc_attr($c['url']) ?>"><img src="<?= esc_attr($c['img']) ?>" alt="" loading="lazy"><span><?= esc_html($c['term']->name) ?></span></a><?php endforeach; ?></div></div><?php endforeach; ?>
</div></div>
<nav class="catnav"><div class="wrap catnav-in"><?php foreach (cb_cat_children(0, 'left') as $t) : ?><a href="<?= esc_attr(cb_rel(get_term_link($t))) ?>"><?= esc_html($t->name) ?></a><?php endforeach; ?></div></nav>
</header>

<?php elseif ($v === 'b') : /* ===== B «Бутик» ===== */ ?>
<div class="topbar"><div class="wrap topbar-in"><span>Доставка по Москве на следующий день · заказ до 16:00</span><a href="<?= esc_attr($tel) ?>"><?= esc_html($phone) ?></a></div></div>
<header class="hdr" data-sticky><div class="wrap hdr-in">
  <button type="button" class="hbtn" data-open-menu aria-label="Меню"><?= cb_i('menu') ?><span class="hbtn-label">Меню</span></button>
  <button type="button" class="hbtn" data-open-search aria-label="Поиск"><?= cb_i('search') ?><span class="hbtn-label">Поиск</span></button>
  <a class="logo" href="/" aria-label="CandyBar — на главную"><img src="<?= esc_attr($logo) ?>" alt="CandyBar" width="170" height="46"></a>
  <button type="button" class="btn btn-ghost hcta" data-modal="custom">Индивидуальный заказ</button>
  <?= $cartBtn ?>
</div>
<nav class="mainnav"><div class="wrap"><?php foreach ($nav as $n) : ?><a href="<?= esc_attr($n[1]) ?>"><?= esc_html($n[0]) ?></a><?php endforeach; ?></div></nav>
<div class="searchbar" hidden><div class="wrap"><?= $search ?></div></div>
</header>

<?php else : /* ===== C «Праздник» ===== */ ?>
<header class="hdr" data-sticky><div class="wrap hdr-in">
  <a class="logo" href="/" aria-label="CandyBar — на главную"><img src="<?= esc_attr($logo) ?>" alt="CandyBar" width="150" height="40"></a>
  <nav class="pills"><a href="/projects/oformlenie-candybarov/">🎉 Кенди-бар под ключ</a><a href="/catalog/">🧁 Десерты</a><a href="/catalog/svadebnye-deserty">💍 Свадьба</a><a href="/catalog/vse-deserty-s-logotipom">🏢 Корпоратив</a><a href="/catalog/sladkie-podarochnye-nabory">🎁 Подарки</a></nav>
  <button type="button" class="hbtn" data-open-search aria-label="Поиск"><?= cb_i('search') ?></button>
  <a class="hbtn hphone-ico" href="<?= esc_attr($tel) ?>" aria-label="Позвонить"><?= cb_i('phone') ?><span class="hbtn-label"><?= esc_html($phone) ?></span></a>
  <?= $cartBtn ?>
  <button type="button" class="btn btn-primary hcta" data-modal="calc">Рассчитать праздник</button>
  <button type="button" class="hbtn hmenu" data-open-menu aria-label="Меню"><?= cb_i('menu') ?></button>
</div>
<div class="searchbar" hidden><div class="wrap"><?= $search ?></div></div>
</header>
<?php endif; ?>

<main id="main" class="main">
