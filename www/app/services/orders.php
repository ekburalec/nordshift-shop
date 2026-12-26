<?php

require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/validators/OrderValidator.php';

function allowedOrderStatusTransitions(string $status, string $deliveryMethod): array
{
    return match ($status) {
        'new' => ['processing', 'cancelled'],
        'processing' => [$deliveryMethod === 'pickup' ? 'completed' : 'shipped', 'cancelled'],
        'shipped' => ['completed'],
        default => [],
    };
}

function changeOrderStatus(array $order, string $expectedStatus, string $newStatus, int $adminId, string $comment): ?string
{
    $conflict = 'Статус уже изменился. Проверьте текущий статус заказа.';
    if ($order['status'] !== $expectedStatus) {
        return $conflict;
    }

    if (!in_array($newStatus, allowedOrderStatusTransitions($expectedStatus, $order['delivery_method']), true)) {
        return 'Этот переход недоступен для текущего статуса и способа получения.';
    }

    $orderId = (int)$order['id'];
    $pdo = getDB();
    $pdo->beginTransaction();
    try {
        // Первой операцией в транзакции сверяем статус и записываем новый.
        if (!updateOrderStatus($orderId, $expectedStatus, $newStatus)) {
            $pdo->rollBack();
            return $conflict;
        }

        insertOrderStatusChange($orderId, $expectedStatus, $newStatus, $adminId, $comment);
        $pdo->commit();

        return null;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

/*
Принимает актуальный снимок корзины из getCartView(). Сессией и проверкой
того, какую версию видел покупатель, управляет вызывающий код.
*/
function saveOrder(string $checkoutKey, array $customer, array $cart): int
{
    if ($checkoutKey === '' || validateOrderData($customer) !== [] || $cart['items'] === [] || $cart['has_unavailable']) {
        throw new InvalidArgumentException('Данные заказа или состав корзины некорректны.');
    }

    $customer['customer_comment'] ??= '';
    if ($customer['delivery_method'] === 'pickup') {
        $customer['delivery_city'] = '';
        $customer['delivery_address'] = '';
    }

    $pdo = getDB();
    $pdo->beginTransaction();
    try {
        $orderId = insertOrder($checkoutKey, $customer, $cart['total']);
        if ($orderId !== null) {
            insertOrderItems($orderId, $cart['items']);
            insertInitialOrderStatus($orderId);
        } else {
            $orderId = getOrderIdByCheckoutKey($checkoutKey);
            if ($orderId === null) {
                throw new RuntimeException('Не удалось найти заказ по ключу оформления.');
            }
        }
        $pdo->commit();

        return $orderId;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}
