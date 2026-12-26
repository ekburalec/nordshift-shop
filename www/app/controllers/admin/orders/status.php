<?php

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

$order = getOrderById($orderId);
requireFound($order);

require_once ROOT . 'app/services/orders.php';

$expectedStatus = $_POST['expected_status'] ?? '';
$newStatus = $_POST['status'] ?? '';
$comment = is_string($_POST['comment'] ?? '') ? postText('comment') : $_POST['comment'];
$error = validateOrderStatusInput($expectedStatus, $newStatus, $comment);

if ($error === null) {
    try {
        $error = changeOrderStatus($order, trim($expectedStatus), trim($newStatus), currentUserId(), $comment);
    } catch (DomainException $exception) {
        $error = 'Не удалось списать товар. ' . $exception->getMessage();
    } catch (Throwable $exception) {
        app_write_error_log('Orders', $exception->getMessage(), __FILE__, __LINE__);
        $error = 'Не удалось сохранить статус. Повторите попытку.';
    }
}

if ($error === null) {
    setFlash('order_status_success_' . $orderId, 'Статус сохранён.');
} else {
    setFlash('order_status_error_' . $orderId, $error);
}

redirectTo('admin/orders/' . $orderId);
