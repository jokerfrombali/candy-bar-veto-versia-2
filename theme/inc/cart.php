<?php
/**
 * Корзина-«шторка» v2: интерфейс на JS (localStorage), а в WordPress-версии
 * состав синхронизируется с корзиной WooCommerce — оформление идёт через /checkout/.
 */
defined('ABSPATH') || exit;

function cb2_cart_items()
{
    $out = [];
    if (!WC()->cart) {
        return $out;
    }
    foreach (WC()->cart->get_cart() as $item) {
        $p = $item['data'];
        $j = json_decode(cb_product_json(wc_get_product($item['product_id'])), true);
        $j['q'] = (int) $item['quantity'];
        $out[] = $j;
    }
    return $out;
}

function cb2_ajax_cart()
{
    check_ajax_referer('cb', 'nonce');
    if (!function_exists('WC') || !WC()->cart) {
        wp_send_json_error();
    }
    $op = sanitize_key($_POST['op'] ?? 'get');
    if ($op === 'sync') {
        $want = json_decode(wp_unslash($_POST['items'] ?? '{}'), true) ?: [];
        $want = array_map('intval', $want);
        foreach (WC()->cart->get_cart() as $key => $item) {
            $pid = $item['product_id'];
            if (!isset($want[$pid]) || $want[$pid] <= 0) {
                WC()->cart->remove_cart_item($key);
            } else {
                WC()->cart->set_quantity($key, $want[$pid], false);
                unset($want[$pid]);
            }
        }
        foreach ($want as $pid => $q) {
            if ($q > 0 && wc_get_product($pid)) {
                WC()->cart->add_to_cart($pid, $q);
            }
        }
        WC()->cart->calculate_totals();
        wc_clear_notices();
    }
    wp_send_json_success(['items' => cb2_cart_items(), 'total' => (float) WC()->cart->get_subtotal()]);
}
add_action('wp_ajax_cb2_cart', 'cb2_ajax_cart');
add_action('wp_ajax_nopriv_cb2_cart', 'cb2_ajax_cart');
