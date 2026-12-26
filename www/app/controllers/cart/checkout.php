<?php

require_once ROOT . 'app/services/orders.php';

header('Cache-Control: private, no-store');
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

$key = $_POST['checkout_key'] ?? null;
if (!is_string($key) || !preg_match('/\A[0-9a-f]{64}\z/', $key)) {
    abort404();
}

$comment = is_string($_POST['customer_comment'] ?? null) ? postText('customer_comment') : '';
$input = checkoutOrderInput(['customer_comment' => $comment] + $_POST);
$customerUserId = isCustomer() ? currentUserId() : null;
try {
    $errors = submitOrder($key, $input, $customerUserId);
} catch (Throwable $error) {
    app_write_error_log('Checkout', 'Не удалось сохранить заказ.', $error->getFile(), $error->getLine());
    $errors = ['form' => 'Не удалось оформить заказ. Корзина сохранена, попробуйте ещё раз.'];
}

if ($errors === []) {
    redirectTo('cart/confirmation');
}

if (isset($errors['consent'])) {
    $input['consent'] = false;
}
$_SESSION['checkout_retry'] = ['errors' => $errors, 'input' => $input];
redirectTo('cart?checkout=1');
