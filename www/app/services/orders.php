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
