<?php
/**
 * CandyBar v2 — тема с тремя вариантами интерфейса (A «Маркет», B «Бутик», C «Праздник»)
 * на одном контенте и одной базе. Вариант выбирается ?v=a|b|c (запоминается в cookie).
 */
defined('ABSPATH') || exit;

define('CB_VER', '2.0.0');
define('CB_URI', get_template_directory_uri());
define('CB_DIR', get_template_directory());

require CB_DIR . '/inc/variant.php';
require CB_DIR . '/inc/helpers.php';
require CB_DIR . '/inc/ui.php';
require CB_DIR . '/inc/seo.php';
require CB_DIR . '/inc/ajax.php';
require CB_DIR . '/inc/cart.php';

/* ---------- setup ---------- */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('woocommerce', ['thumbnail_image_width' => 460, 'single_image_width' => 900]);
    add_image_size('cb_card', 460, 460, true);
    add_image_size('cb_icon', 96, 96, true);
});
add_filter('intermediate_image_sizes_advanced', function ($sizes) {
    foreach (['medium_large', '1536x1536', '2048x2048', 'woocommerce_gallery_thumbnail', 'shop_catalog', 'shop_single', 'shop_thumbnail'] as $k) {
        unset($sizes[$k]);
    }
    return $sizes;
});

/* ---------- типы записей (те же, что в v1: база общая) ---------- */
add_action('init', function () {
    register_post_type('cb_project', [
        'label' => 'Проекты', 'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-format-gallery',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'], 'rewrite' => ['slug' => 'project', 'with_front' => false], 'has_archive' => false,
    ]);
    register_taxonomy('cb_project_cat', ['cb_project'], [
        'label' => 'Разделы проектов', 'hierarchical' => true, 'public' => true, 'show_in_rest' => true,
        'rewrite' => ['slug' => 'projects', 'with_front' => false, 'hierarchical' => true],
    ]);
    register_post_type('cb_review', ['label' => 'Отзывы', 'public' => false, 'show_ui' => true, 'supports' => ['title', 'editor']]);
    register_post_type('cb_brand', [
        'label' => 'Наши клиенты', 'public' => true, 'show_in_rest' => true, 'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'brands', 'with_front' => false], 'has_archive' => 'brands',
    ]);
});
add_action('init', function () {
    add_rewrite_rule('^llms\.txt$', 'index.php?cb_llms=short', 'top');
    add_rewrite_rule('^llms-full\.txt$', 'index.php?cb_llms=full', 'top');
});
add_filter('redirect_canonical', fn($r) => (get_query_var('cb_llms') || isset($_GET['cb2'])) ? false : $r);
add_filter('query_vars', function ($v) {
    $v[] = 'cb_llms';
    return $v;
});

/* ---------- стили и скрипты ---------- */
add_action('wp_enqueue_scripts', function () {
    $v = cb_variant();
    $fonts = [
        'a' => 'family=Manrope:wght@400;500;600;700;800',
        'b' => 'family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600',
        'c' => 'family=Nunito:wght@400;600;700;800;900',
    ][$v];
    wp_enqueue_style('cb2-fonts', 'https://fonts.googleapis.com/css2?' . $fonts . '&display=swap', [], null);
    wp_enqueue_style('cb2', CB_URI . '/assets/css/base.css', [], filemtime(CB_DIR . '/assets/css/base.css'));
    wp_enqueue_style('cb2-skin', CB_URI . '/assets/css/skin-' . $v . '.css', ['cb2'], filemtime(CB_DIR . '/assets/css/skin-' . $v . '.css'));
    wp_enqueue_script('cb2', CB_URI . '/assets/js/app.js', [], filemtime(CB_DIR . '/assets/js/app.js'), true);
    wp_localize_script('cb2', 'CB', [
        'static'   => false,
        'home'     => trailingslashit(home_url('/')),
        'ajax'     => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('cb'),
        'variant'  => $v,
        'minOrder' => (int) cb_s('minOrderSum', 1000),
        'checkout' => function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : '/checkout/',
        'cartUrl'  => function_exists('wc_get_cart_url') ? wc_get_cart_url() : '/cart/',
        'phone'    => cb_s('phone'),
    ]);
    if (!is_cart() && !is_checkout() && !is_account_page()) {
        foreach (['woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style'] as $h) {
            wp_dequeue_style($h);
        }
    }
    foreach (['wp-block-library', 'global-styles', 'classic-theme-styles'] as $h) {
        wp_dequeue_style($h);
    }
}, 20);
add_filter('woocommerce_enqueue_styles', fn($s) => (is_cart() || is_checkout() || is_account_page()) ? $s : []);

/* ---------- WooCommerce ---------- */
// В разделе каталога выводим все товары сразу: фильтры, сортировка и «Показать ещё» работают на клиенте
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && ($q->is_tax('product_cat') || $q->is_search())) {
        $q->set('posts_per_page', -1);
    }
});
add_filter('woocommerce_add_to_cart_validation', function ($ok, $pid, $qty) {
    $min = (int) get_post_meta($pid, '_cb_min_part', true);
    if ($min > 1 && $qty < $min) {
        wc_add_notice(sprintf('Минимальный заказ этого товара — %d шт.', $min), 'error');
        return false;
    }
    return $ok;
}, 10, 3);
add_filter('woocommerce_quantity_input_args', function ($args, $product) {
    $min = (int) get_post_meta($product->get_id(), '_cb_min_part', true);
    if ($min > 1) {
        $args['min_value'] = $min;
        $args['step']      = cb_qty_step($product->get_id());
    }
    return $args;
}, 10, 2);
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
add_filter('woocommerce_show_page_title', '__return_false');
add_action('woocommerce_check_cart_items', function () {
    $min = (float) cb_s('minOrderSum', 1000);
    if (WC()->cart && WC()->cart->get_subtotal() < $min) {
        wc_add_notice(sprintf('Минимальная сумма заказа — %s. Добавьте ещё товаров на %s.', cb_price($min), cb_price($min - WC()->cart->get_subtotal())), 'error');
    }
});
add_filter('woocommerce_checkout_fields', function ($f) {
    foreach (['billing_company', 'billing_address_2', 'billing_postcode', 'billing_state', 'billing_country', 'billing_last_name'] as $k) {
        unset($f['billing'][$k]);
    }
    $f['billing']['billing_first_name']['label'] = 'Имя';
    $f['billing']['billing_first_name']['class'] = ['form-row-wide'];
    $f['billing']['billing_phone']['priority'] = 20;
    $f['billing']['billing_phone']['required'] = true;
    $f['billing']['billing_email']['priority'] = 30;
    $f['billing']['billing_city']['default'] = 'Москва';
    $f['billing']['billing_address_1']['label'] = 'Адрес доставки';
    $f['billing']['billing_address_1']['placeholder'] = 'Улица, дом, квартира/офис';
    $f['billing']['billing_address_1']['required'] = false;
    $f['order']['order_comments']['label'] = 'Комментарий к заказу';
    $f['order']['order_comments']['placeholder'] = 'Дата и время доставки, пожелания по оформлению, текст надписи';
    return $f;
});
add_filter('woocommerce_ship_to_different_address_checked', '__return_false');
add_filter('woocommerce_cart_needs_shipping_address', '__return_false');

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
add_filter('show_admin_bar', '__return_false');

/* ---------- Поисковый индекс для живого поиска (работает и в статической версии) ---------- */
add_action('template_redirect', function () {
    if (($_GET['cb2'] ?? '') !== 'search-index') {
        return;
    }
    $out = [];
    foreach (get_posts(['post_type' => 'product', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC']) as $p) {
        $pr  = wc_get_product($p);
        $cat = cb_primary_cat($p->ID);
        $out[] = [
            'n' => $pr->get_name(),
            'u' => cb_rel(get_permalink($p)),
            'i' => cb_att_url($pr->get_image_id(), 'thumbnail'),
            'p' => (float) $pr->get_price(),
            'c' => $cat ? $cat->name : '',
        ];
    }
    foreach (cb_cat_tree() as $n) {
        $out[] = ['n' => $n['term']->name, 'u' => $n['url'], 'i' => $n['img'], 'p' => 0, 'c' => 'Раздел каталога', 't' => 'cat'];
        foreach ($n['children'] as $c) {
            $out[] = ['n' => $c['term']->name, 'u' => $c['url'], 'i' => $c['img'], 'p' => 0, 'c' => $n['term']->name, 't' => 'cat'];
        }
    }
    header('Content-Type: application/json; charset=utf-8');
    echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
});
