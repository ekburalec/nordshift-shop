<?php

requireAdmin();
header('Cache-Control: private, no-store');

require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/helpers/order-display.php';

$number = $segments[2] ?? '';
if (isGet() && $number === '') {
    require ROOT . 'app/controllers/admin/orders/list.php';
    return;
}

$orderId = requireNumericId($number);
if ((string)$orderId !== $number) {
    abort404();
}

if (isGet() && !isset($segments[3])) {
    require ROOT . 'app/controllers/admin/orders/view.php';
    return;
}

if (isPost() && ($segments[3] ?? '') === 'status' && !isset($segments[4])) {
    require ROOT . 'app/controllers/admin/orders/status.php';
    return;
}

if (isPost() && ($segments[3] ?? '') === 'return-stock' && !isset($segments[4])) {
    require ROOT . 'app/controllers/admin/orders/return-stock.php';
    return;
}

abort404();
