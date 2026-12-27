<?php

require_once ROOT . 'app/services/cart.php';

$action = $segments[1] ?? '';
if (!isset($segments[2])) {
    if ($action === '' && isGet()) {
        require ROOT . 'app/controllers/cart/view.php';
        return;
    }
    if ($action === 'drawer' && isGet()) {
        require ROOT . 'app/controllers/cart/drawer.php';
        return;
    }
    if ($action === 'update' && isPost()) {
        require ROOT . 'app/controllers/cart/update.php';
        return;
    }
    if ($action === 'checkout' && isPost()) {
        require ROOT . 'app/controllers/cart/checkout.php';
        return;
    }
    if ($action === 'delivery-quote' && isPost()) {
        require ROOT . 'app/controllers/cart/delivery-quote.php';
        return;
    }
    if ($action === 'confirmation' && isGet()) {
        require ROOT . 'app/controllers/cart/confirmation.php';
        return;
    }
    if ($action === 'cancel' && isPost()) {
        require ROOT . 'app/controllers/cart/cancel.php';
        return;
    }
}
abort404();
