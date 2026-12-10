<?php
defined('ABSPATH') || exit;

/** Варианты интерфейса v2 и на кого они похожи по юзабилити */
function cb_variants()
{
    return [
        'a' => ['name' => 'Маркет', 'desc' => 'Интернет-магазин: мегаменю, фильтры, быстрая покупка с карточки (как Cake&Cake и ВкусВилл)'],
        'b' => ['name' => 'Бутик', 'desc' => 'Премиальная витрина: крупные фото, минимум шума, индивидуальный заказ (как UDC-кафе)'],
        'c' => ['name' => 'Праздник', 'desc' => 'Кенди-бар под ключ: подбор по поводу, калькулятор гостей, заявка (как Конфеттериа)'],
    ];
}

function cb_variant()
{
    static $v = null;
    if ($v !== null) {
        return $v;
    }
    $ok = array_keys(cb_variants());
    $g  = isset($_GET['v']) ? strtolower(sanitize_key($_GET['v'])) : '';
    if (in_array($g, $ok, true)) {
        $v = $g;
        if (!headers_sent()) {
            setcookie('cbv', $v, time() + YEAR_IN_SECONDS, '/');
        }
        return $v;
    }
    $c = isset($_COOKIE['cbv']) ? sanitize_key($_COOKIE['cbv']) : '';
    return $v = in_array($c, $ok, true) ? $c : 'a';
}

add_filter('body_class', function ($c) {
    $c[] = 'v-' . cb_variant();
    return $c;
});
