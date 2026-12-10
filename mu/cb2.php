<?php
/* CandyBar v2: на этом инстансе всегда тема candybar2 (v1 на :8090 не затрагивается). */
if (!defined('CB_V2')) return;
add_filter('pre_option_template', fn() => 'candybar2');
add_filter('pre_option_stylesheet', fn() => 'candybar2');
