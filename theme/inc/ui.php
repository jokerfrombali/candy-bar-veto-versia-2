<?php
/**
 * Общие компоненты интерфейса v2 (для всех трёх вариантов).
 */
defined('ABSPATH') || exit;

/* ========== Иконки (inline SVG, без внешнего спрайта) ========== */
function cb_i($name, $cls = 'i')
{
    static $p = [
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'cart'     => '<path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"/><circle cx="10" cy="20.5" r="1.3"/><circle cx="17" cy="20.5" r="1.3"/>',
        'bag'      => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'heart'    => '<path d="M12 20s-7-4.4-9.2-8.6C1.2 8.3 3 4.5 6.6 4.5c2.1 0 3.5 1.2 5.4 3.3 1.9-2.1 3.3-3.3 5.4-3.3 3.6 0 5.4 3.8 3.8 6.9C19 15.6 12 20 12 20Z"/>',
        'phone'    => '<path d="M5 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L14 12l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/>',
        'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
        'right'    => '<path d="m9 5 7 7-7 7"/>',
        'left'     => '<path d="m15 5-7 7 7 7"/>',
        'down'     => '<path d="m5 9 7 7 7-7"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'minus'    => '<path d="M5 12h14"/>',
        'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" fill="currentColor" stroke="none"/>',
        'truck'    => '<path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'pin'      => '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/>',
        'gift'     => '<rect x="3" y="8" width="18" height="5" rx="1"/><path d="M5 13v8h14v-8M12 8v13M12 8c-2-4-6-4-6-1.5S10 8 12 8Zm0 0c2-4 6-4 6-1.5S14 8 12 8Z"/>',
        'leaf'     => '<path d="M5 19c0-9 6-14 15-14 0 9-5 15-14 15"/><path d="M5 19c3-4 6-6 10-8"/>',
        'shield'   => '<path d="M12 3 5 6v5c0 5 3 8.5 7 10 4-1.5 7-5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
        'check'    => '<path d="m5 12 4.5 4.5L19 7"/>',
        'filter'   => '<path d="M4 5h16l-6 8v5l-4 2v-7L4 5Z"/>',
        'home'     => '<path d="m3 11 9-7 9 7v9a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9Z"/>',
        'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.2a5 5 0 0 1 5.5 5"/>',
        'spark'    => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
        'brush'    => '<path d="M14 4l6 6-8 8H6v-6l8-8Z"/><path d="M4 20h4"/>',
        'chat'     => '<path d="M4 5h16v11H9l-5 4V5Z"/>',
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'box'      => '<path d="M3 7l9-4 9 4v10l-9 4-9-4V7Z"/><path d="m3 7 9 4 9-4M12 11v10"/>',
        'cake'     => '<path d="M4 21h16v-8H4v8Z"/><path d="M4 16c2 1.5 4 1.5 5.3 0 1.4 1.5 4 1.5 5.4 0 1.3 1.5 3.3 1.5 5.3 0"/><path d="M12 13V9M12 6.5a1.5 1.5 0 0 1-1.5-1.5c0-1 1.5-2.5 1.5-2.5s1.5 1.5 1.5 2.5A1.5 1.5 0 0 1 12 6.5Z"/>',
        'info'     => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
    ];
    return '<svg class="' . esc_attr($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

/* ========== Данные товара ========== */
function cb_props($id)
{
    static $cache = [];
    return $cache[$id] ??= cb_meta_json($id, '_cb_props');
}

function cb_prop($id, $key, $default = '')
{
    $v = cb_props($id)[$key] ?? $default;
    return is_array($v) ? implode(', ', $v) : $v;
}

/** Шаг количества: «кратно N» из описания, иначе 1 */
function cb_qty_step($id)
{
    $text = get_post_field('post_content', $id);
    if (preg_match('/кратн\w*\s+(\d+)/u', wp_strip_all_tags($text), $m)) {
        return max(1, (int) $m[1]);
    }
    return 1;
}

function cb_min_qty($id)
{
    return max(1, (int) get_post_meta($id, '_cb_min_part', true));
}

/** Компактные данные для JS-корзины */
function cb_product_json(WC_Product $p)
{
    $id = $p->get_id();
    return wp_json_encode([
        'id' => $id,
        'n'  => $p->get_name(),
        'p'  => (float) $p->get_price(),
        'm'  => cb_min_qty($id),
        's'  => cb_qty_step($id),
        'i'  => cb_att_url($p->get_image_id(), 'thumbnail'),
        'u'  => cb_rel(get_permalink($id)),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function cb_plural($n, $one, $few, $many)
{
    $n = abs((int) $n) % 100;
    $n1 = $n % 10;
    if ($n > 10 && $n < 20) {
        return $many;
    }
    if ($n1 > 1 && $n1 < 5) {
        return $few;
    }
    return $n1 === 1 ? $one : $many;
}

/** Средняя оценка по отзывам клиентов */
function cb_rating()
{
    $r = get_transient('cb2_rating');
    if ($r !== false) {
        return $r;
    }
    $ids = get_posts(['post_type' => 'cb_review', 'numberposts' => -1, 'fields' => 'ids']);
    $sum = 0;
    foreach ($ids as $rid) {
        $sum += (int) get_post_meta($rid, '_cb_rating', true) ?: 5;
    }
    $r = ['avg' => $ids ? round($sum / count($ids), 1) : 5, 'count' => count($ids)];
    set_transient('cb2_rating', $r, DAY_IN_SECONDS);
    return $r;
}

function cb_stars($avg = 5)
{
    $o = '<span class="stars" aria-label="Оценка ' . esc_attr($avg) . ' из 5">';
    for ($i = 1; $i <= 5; $i++) {
        $o .= cb_i('star', 'i' . ($i <= round($avg) ? ' on' : ''));
    }
    return $o . '</span>';
}

/* ========== Хлебные крошки (данные идут и в JSON-LD) ========== */
function cb_breadcrumbs(array $items)
{
    $GLOBALS['cb_breadcrumbs'] = $items;
    echo '<nav class="crumbs" aria-label="Навигация"><ol>';
    foreach ($items as $i => $it) {
        $last = $i === array_key_last($items);
        echo '<li>';
        if (!$last && !empty($it['url'])) {
            echo '<a href="' . esc_attr($it['url']) . '">' . esc_html($it['name']) . '</a>';
        } else {
            echo '<span aria-current="page">' . esc_html($it['name']) . '</span>';
        }
        echo '</li>';
    }
    echo '</ol></nav>';
}

function cb_cat_breadcrumbs($term, $leaf = null)
{
    $items = [['name' => 'Главная', 'url' => '/'], ['name' => 'Каталог', 'url' => '/catalog/']];
    foreach ($term ? cb_term_chain($term) : [] as $i => $t) {
        $items[] = ['name' => $t->name, 'url' => cb_rel(get_term_link($t))];
    }
    if ($leaf) {
        $items[] = ['name' => $leaf];
    } elseif (count($items) > 2) {
        $items[array_key_last($items)]['url'] = '';
    }
    cb_breadcrumbs($items);
}

/* ========== Карточка товара в списке ========== */
function cb_product_card($product, $lazy = true)
{
    if (!$product instanceof WC_Product) {
        $product = wc_get_product($product);
    }
    if (!$product) {
        return;
    }
    $id    = $product->get_id();
    $name  = $product->get_name();
    $url   = cb_rel(get_permalink($id));
    $gal   = $product->get_gallery_image_ids();
    $img   = cb_att_url($product->get_image_id(), 'cb_card');
    $img2  = $gal ? cb_att_url($gal[0], 'cb_card') : '';
    $price = (float) $product->get_price();
    $reg   = (float) $product->get_regular_price();
    $min   = cb_min_qty($id);
    $step  = cb_qty_step($id);
    $buy   = $product->is_purchasable() && $price > 0;
    $w     = cb_prop($id, 'Вес');
    $pack  = cb_prop($id, 'Количество в упаковке');
    $days  = (int) cb_prop($id, 'Срок производства в днях', 0);
    $type  = cb_prop($id, 'Тип десерта');
    $flav  = cb_prop($id, 'Вкус');
    $meta  = array_filter([$w ? $w . ' г' : '', $pack > 1 ? $pack . ' шт. в уп.' : '']);
    $badges = [];
    if ($reg > $price && $price > 0) {
        $badges[] = ['sale', '−' . round(100 - $price / $reg * 100) . '%'];
    }
    if ($days === 1) {
        $badges[] = ['fast', 'За 1 день'];
    }
    if (stripos($name, 'логотип') !== false) {
        $badges[] = ['logo', 'С логотипом'];
    }
    printf(
        '<article class="pc" data-price="%s" data-name="%s" data-type="%s" data-flavor="%s" data-min="%d" data-days="%d" data-order="%d">',
        esc_attr($price), esc_attr(mb_strtolower($name)), esc_attr($type), esc_attr($flav), $min, $days ?: 9, (int) get_post_field('menu_order', $id)
    );
    echo '<a class="pc-media" href="' . esc_attr($url) . '" tabindex="-1">';
    echo '<img class="pc-img" src="' . esc_attr($img) . '" alt="' . esc_attr($name) . '" width="460" height="460"' . ($lazy ? ' loading="lazy"' : '') . '>';
    if ($img2) {
        echo '<img class="pc-img2" src="' . esc_attr($img2) . '" alt="" width="460" height="460" loading="lazy">';
    }
    if ($badges) {
        echo '<span class="pc-badges">';
        foreach ($badges as $b) {
            echo '<span class="badge badge-' . $b[0] . '">' . esc_html($b[1]) . '</span>';
        }
        echo '</span>';
    }
    echo '</a>';
    echo '<button type="button" class="pc-fav" data-fav="' . $id . '" aria-label="В избранное">' . cb_i('heart') . '</button>';
    echo '<div class="pc-body">';
    if ($meta) {
        echo '<div class="pc-meta">' . esc_html(implode(' · ', $meta)) . '</div>';
    }
    echo '<a class="pc-name" href="' . esc_attr($url) . '">' . esc_html($name) . '</a>';
    echo '<div class="pc-foot">';
    if ($price > 0) {
        echo '<div class="pc-price"><b>' . esc_html(cb_price($price)) . '</b>' . ($min > 1 || $pack > 1 ? '<small>/шт</small>' : '') . ($reg > $price ? '<s>' . esc_html(cb_price($reg)) . '</s>' : '') . '</div>';
        if ($min > 1) {
            echo '<div class="pc-min">от ' . $min . ' шт. · ' . esc_html(cb_price($price * $min)) . '</div>';
        }
    } else {
        echo '<div class="pc-price"><b>По запросу</b></div>';
    }
    if ($buy) {
        echo '<div class="pc-buy" data-p=\'' . esc_attr(cb_product_json($product)) . '\'>';
        echo '<div class="qty" data-min="' . $min . '" data-step="' . $step . '"><button type="button" data-q="-1" aria-label="Меньше">' . cb_i('minus') . '</button><input type="number" inputmode="numeric" value="' . $min . '" min="' . $min . '" step="' . $step . '" aria-label="Количество"><button type="button" data-q="1" aria-label="Больше">' . cb_i('plus') . '</button></div>';
        echo '<button type="button" class="btn btn-primary pc-add" data-add>' . cb_i('cart') . '<span>В корзину</span></button>';
        echo '</div>';
    } else {
        echo '<a class="btn btn-ghost pc-add" href="' . esc_attr($url) . '">Подробнее</a>';
    }
    echo '</div></div></article>';
}

/** Горизонтальная лента карточек */
function cb_rail($ids, $title, $link = '', $cls = '')
{
    if (!$ids) {
        return;
    }
    echo '<section class="sec rail ' . esc_attr($cls) . '"><div class="sec-head"><h2>' . esc_html($title) . '</h2>';
    if ($link) {
        echo '<a class="sec-more" href="' . esc_attr($link) . '">Смотреть все ' . cb_i('arrow') . '</a>';
    }
    echo '<div class="rail-nav"><button type="button" data-rail="-1" aria-label="Назад">' . cb_i('left') . '</button><button type="button" data-rail="1" aria-label="Вперёд">' . cb_i('right') . '</button></div></div><div class="rail-track">';
    foreach ($ids as $id) {
        cb_product_card($id);
    }
    echo '</div></section>';
}

/** Товары раздела (по slug) */
function cb_cat_products($slug, $n = 12)
{
    return get_posts([
        'post_type' => 'product', 'numberposts' => $n, 'fields' => 'ids', 'orderby' => 'menu_order', 'order' => 'ASC',
        'tax_query' => [['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $slug]],
        'meta_query' => [['key' => '_price', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC']],
    ]);
}

/* ========== AI/GEO блоки ========== */
function cb_ai_summary($lead, array $facts, $title = 'Коротко')
{
    if (!$lead && !$facts) {
        return;
    }
    echo '<section class="sec facts"><h2 class="h3">' . esc_html($title) . '</h2>';
    if ($lead) {
        echo '<p class="facts-lead">' . esc_html($lead) . '</p>';
    }
    if ($facts) {
        echo '<dl class="facts-list">';
        foreach ($facts as $f) {
            echo '<div><dt>' . esc_html($f[0]) . '</dt><dd>' . esc_html($f[1]) . '</dd></div>';
        }
        echo '</dl>';
    }
    echo '</section>';
}

function cb_faq(array $faq, $title = 'Частые вопросы', $wrap = true)
{
    if (!$faq) {
        return;
    }
    cb_collect_faq($faq);
    if ($wrap) {
        echo '<section class="sec faq"><h2 class="h3">' . esc_html($title) . '</h2>';
    }
    echo '<div class="acc">';
    foreach ($faq as $i => $qa) {
        $q = $qa[0] ?? $qa['q'];
        $a = $qa[1] ?? $qa['a'];
        echo '<details' . ($i === 0 ? ' open' : '') . '><summary><h3>' . esc_html($q) . '</h3>' . cb_i('plus') . '</summary><div class="acc-body">' . wp_kses_post(wpautop($a)) . '</div></details>';
    }
    echo '</div>';
    if ($wrap) {
        echo '</section>';
    }
}

/* ========== Блоки доверия и «как заказать» ========== */
function cb_trust($cls = '')
{
    $r = cb_rating();
    $items = [
        ['leaf', 'Натуральные ингредиенты', 'Сливочное масло, бельгийский шоколад, свежие ягоды'],
        ['cake', 'Своё производство с 2011', 'Цех 400 м² в Москве, ручная работа'],
        ['truck', 'Доставка на следующий день', 'Заказ до 16:00, по Москве от 500 ₽'],
        ['star', $r['avg'] . ' из 5 — ' . $r['count'] . ' ' . cb_plural($r['count'], 'отзыв', 'отзыва', 'отзывов'), 'Сбер, Газпром, Dior, Nestle и сотни компаний'],
    ];
    echo '<section class="trust ' . esc_attr($cls) . '">';
    foreach ($items as $t) {
        echo '<div class="trust-item">' . cb_i($t[0]) . '<div><b>' . esc_html($t[1]) . '</b><span>' . esc_html($t[2]) . '</span></div></div>';
    }
    echo '</section>';
}

function cb_steps($title = 'Как сделать заказ')
{
    $s = [
        ['Выберите десерты', 'В каталоге или пришлите идею — подберём вкусы, цвета и декор под ваш праздник.'],
        ['Согласуйте детали', 'Менеджер уточнит дату, адрес и оформление, пришлёт макет для десертов с логотипом.'],
        ['Получите заказ', 'Привезём в 4-часовой интервал по Москве или заберите сами с Измайловского вала.'],
    ];
    echo '<section class="sec steps"><h2>' . esc_html($title) . '</h2><ol class="steps-list">';
    foreach ($s as $i => $x) {
        echo '<li><span class="steps-n">' . ($i + 1) . '</span><b>' . esc_html($x[0]) . '</b><p>' . esc_html($x[1]) . '</p></li>';
    }
    echo '</ol></section>';
}

function cb_reviews_strip($n = 6, $title = 'Отзывы клиентов')
{
    $q = get_posts(['post_type' => 'cb_review', 'numberposts' => $n, 'orderby' => 'date', 'order' => 'DESC']);
    if (!$q) {
        return;
    }
    $r = cb_rating();
    echo '<section class="sec reviews"><div class="sec-head"><h2>' . esc_html($title) . '</h2><div class="reviews-score">' . cb_stars($r['avg']) . ' <b>' . esc_html($r['avg']) . '</b> · ' . $r['count'] . ' ' . cb_plural($r['count'], 'отзыв', 'отзыва', 'отзывов') . '</div><a class="sec-more" href="/reviews/">Все отзывы ' . cb_i('arrow') . '</a></div><div class="reviews-track">';
    foreach ($q as $p) {
        $rt = (int) get_post_meta($p->ID, '_cb_rating', true) ?: 5;
        echo '<figure class="review"><div class="review-top">' . cb_stars($rt) . '<time>' . esc_html(get_the_date('d.m.Y', $p)) . '</time></div><blockquote>' . esc_html(wp_trim_words(wp_strip_all_tags($p->post_content), 40)) . '</blockquote><figcaption>' . esc_html($p->post_title) . '</figcaption></figure>';
    }
    echo '</div></section>';
}

/* ========== Проекты и бренды ========== */
function cb_project_card($post)
{
    $terms = get_the_terms($post, 'cb_project_cat');
    $sub   = $terms && !is_wp_error($terms) ? $terms[0]->name : '';
    echo '<a href="' . esc_attr(cb_rel(get_permalink($post))) . '" class="prj"><span class="prj-img"><img src="' . esc_attr(cb_att_url(get_post_thumbnail_id($post), 'cb_card')) . '" alt="' . esc_attr(get_the_title($post)) . '" loading="lazy" width="460" height="460"></span><span class="prj-body">' . ($sub ? '<small>' . esc_html($sub) . '</small>' : '') . '<b>' . esc_html(get_the_title($post)) . '</b></span></a>';
}

function cb_projects_strip($n = 8, $title = 'Наши проекты')
{
    $q = get_posts(['post_type' => 'cb_project', 'numberposts' => $n, 'orderby' => 'menu_order', 'order' => 'ASC']);
    if (!$q) {
        return;
    }
    echo '<section class="sec projects"><div class="sec-head"><h2>' . esc_html($title) . '</h2><a class="sec-more" href="/projects/">Все проекты ' . cb_i('arrow') . '</a></div><div class="prj-grid">';
    foreach ($q as $p) {
        cb_project_card($p);
    }
    echo '</div></section>';
}

function cb_brands_strip()
{
    $brands = get_posts(['post_type' => 'cb_brand', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC']);
    if (!$brands) {
        return;
    }
    echo '<section class="sec brands"><div class="sec-head"><h2>Нам доверяют</h2><a class="sec-more" href="/brands/">Все клиенты ' . cb_i('arrow') . '</a></div><div class="brands-row">';
    foreach ($brands as $b) {
        echo '<a href="' . esc_attr(cb_rel(get_permalink($b))) . '"><img src="' . esc_attr(cb_att_url(get_post_thumbnail_id($b), 'medium')) . '" alt="' . esc_attr($b->post_title) . '" loading="lazy"></a>';
    }
    echo '</div></section>';
}

/* ========== Плитки разделов ========== */
function cb_cat_tiles($terms = null, $cls = '')
{
    $terms = $terms ?? cb_cat_children(0, 'cat');
    echo '<div class="tiles ' . esc_attr($cls) . '">';
    foreach ($terms as $t) {
        echo '<a class="tile" href="' . esc_attr(cb_rel(get_term_link($t))) . '"><span class="tile-img"><img src="' . esc_attr(cb_term_img($t, 'cb_card')) . '" alt="" loading="lazy" width="460" height="460"></span><span class="tile-name">' . esc_html($t->name) . '</span><small>' . (int) $t->count . ' ' . cb_plural($t->count, 'товар', 'товара', 'товаров') . '</small></a>';
    }
    echo '</div>';
}

/** Основные ссылки меню */
function cb_main_nav()
{
    return [
        ['Каталог', '/catalog/'],
        ['Кенди-бары', '/projects/oformlenie-candybarov/'],
        ['С логотипом', '/catalog/vse-deserty-s-logotipom'],
        ['Свадьба', '/catalog/svadebnye-deserty'],
        ['Подарки', '/catalog/sladkie-podarochnye-nabory'],
        ['Проекты', '/projects/'],
        ['Доставка', '/help/delivery/'],
        ['Контакты', '/contacts/'],
    ];
}

/** Переключатель вариантов интерфейса */
function cb_variant_switch()
{
    echo '<div class="vswitch" role="navigation" aria-label="Варианты дизайна"><span>Версия 2 · вариант:</span>';
    foreach (cb_variants() as $k => $v) {
        echo '<a href="?v=' . $k . '" data-variant="' . $k . '" class="' . ($k === cb_variant() ? 'on' : '') . '" title="' . esc_attr($v['desc']) . '"><b>' . strtoupper($k) . '</b> ' . esc_html($v['name']) . '</a>';
    }
    echo '</div>';
}
