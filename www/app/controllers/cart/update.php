<?php

require_once ROOT . 'app/validators/CartValidator.php';

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}
$request = cartRequest($_POST);
$error = $request === null ? 'Выберите товар или вариант.' : changeCart(...$request);
if ($error !== null) {
    setFlash('cart_error', $error);
}
redirectTo(($_POST['drawer'] ?? '') === '1' ? 'cart/drawer' : 'cart');
