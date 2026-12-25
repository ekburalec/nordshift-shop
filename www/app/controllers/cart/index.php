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
}
abort404();
