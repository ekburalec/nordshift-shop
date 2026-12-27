<?php

$order = getOrderById($orderId);
requireFound($order);

require_once ROOT . 'app/services/orders.php';

renderTemplate('admin/pages/orders/view.tpl', [
    'pageTitle' => 'Заказ № ' . $orderId . ' — ' . APP_NAME,
    'order' => $order,
    'items' => getOrderItems($orderId),
    'history' => getOrderStatusHistory($orderId),
    'statusLabels' => orderStatusLabels(),
    'paymentLabels' => orderPaymentLabels(),
    'isTransport' => $order['delivery_method'] === 'transport',
    'deliveryLabel' => orderDeliveryTermsLabel($order),
    'deliveryNote' => orderDeliveryPreorderNote($order),
    'statusTransitions' => allowedOrderStatusTransitions($order['status'], $order['delivery_method']),
    'canReturnStock' => $order['status'] === 'cancelled' && getOrderStockItems($orderId, 'consumed') !== [],
    'statusSuccess' => getFlash('order_status_success_' . $orderId),
    'statusError' => getFlash('order_status_error_' . $orderId),
]);
