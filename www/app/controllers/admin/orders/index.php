<?php

requireAdmin();
header('Cache-Control: private, no-store');

require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/helpers/order-display.php';

if (!isGet() || isset($segments[3])) {
    abort404();
}

$number = $segments[2] ?? '';
if ($number === '') {
    require ROOT . 'app/controllers/admin/orders/list.php';
    return;
}

$orderId = requireNumericId($number);
if ((string)$orderId !== $number) {
    abort404();
}

require ROOT . 'app/controllers/admin/orders/view.php';
