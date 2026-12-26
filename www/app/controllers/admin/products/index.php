<?php

requireAdmin();
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/validators/ProductValidator.php';
require_once ROOT . 'app/helpers/product-form.php';
require_once ROOT . 'app/services/product-images.php';

$action = $segments[2] ?? '';
if ($action === '' && isGet()) {
    require ROOT . 'app/controllers/admin/products/list.php';
    return;
}
if ($action === 'create' && !isset($segments[3])) {
    require ROOT . 'app/controllers/admin/products/' . (isPost() ? 'store.php' : 'create.php');
    return;
}
if (($segments[3] ?? '') === 'edit' && !isset($segments[4])) {
    $productId = requireNumericId($action);
    require ROOT . 'app/controllers/admin/products/' . (isPost() ? 'update.php' : 'edit.php');
    return;
}
if (($segments[3] ?? '') === 'delete' && !isset($segments[4]) && isPost()) {
    $productId = requireNumericId($action);
    require ROOT . 'app/controllers/admin/products/delete.php';
    return;
}
abort404();
