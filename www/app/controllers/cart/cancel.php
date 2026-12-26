<?php

require_once ROOT . 'app/services/orders.php';

header('Cache-Control: private, no-store');
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

$orderId = requireNumericId($_POST['order_id'] ?? null);
$order = getSessionCheckoutOrder($orderId);
requireFound($order);

try {
    $error = cancelGuestOrder($order);
} catch (Throwable $exception) {
    app_write_error_log('Orders', 'Не удалось отменить заказ покупателем.', $exception->getFile(), $exception->getLine());
    $error = 'Не удалось отменить заказ. Повторите попытку.';
}

if ($error !== null) {
    setFlash('guest_order_cancel_error_' . $orderId, $error);
}
$_SESSION['checkout_confirmation'] = $orderId;
redirectTo('cart/confirmation');
