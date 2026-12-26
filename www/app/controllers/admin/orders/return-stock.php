<?php

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

requireFound(getOrderById($orderId));

require_once ROOT . 'app/services/orders.php';

try {
    $error = returnCancelledOrderStock($orderId, currentUserId());
} catch (DomainException $exception) {
    $error = 'Не удалось вернуть товар в остаток. ' . $exception->getMessage();
} catch (Throwable $exception) {
    app_write_error_log('Orders', $exception->getMessage(), __FILE__, __LINE__);
    $error = 'Не удалось вернуть товар в остаток. Повторите попытку.';
}

if ($error === null) {
    setFlash('order_status_success_' . $orderId, 'Товары возвращены в остаток.');
} else {
    setFlash('order_status_error_' . $orderId, $error);
}

redirectTo('admin/orders/' . $orderId);
