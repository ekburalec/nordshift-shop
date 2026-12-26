<?php

$order = getOrderById($orderId);
requireFound($order);

renderTemplate('admin/pages/orders/view.tpl', [
    'pageTitle' => 'Заказ № ' . $orderId . ' — ' . APP_NAME,
    'order' => $order,
    'items' => getOrderItems($orderId),
    'history' => getOrderStatusHistory($orderId),
    'statusLabels' => orderStatusLabels(),
    'paymentLabels' => orderPaymentLabels(),
    'isTransport' => $order['delivery_method'] === 'transport',
]);
