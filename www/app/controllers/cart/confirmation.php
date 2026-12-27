<?php

require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/services/orders.php';
require_once ROOT . 'app/helpers/order-display.php';

header('Cache-Control: private, no-store');
$orderId = $_SESSION['checkout_confirmation'] ?? null;
$order = $orderId === null ? false : getSessionCheckoutOrder($orderId);
requireFound($order);

renderTemplate('pages/cart-confirmation.tpl', [
    'storefront' => true,
    'catalogNavigation' => getCategoryTree(),
    'order' => $order,
    'items' => getOrderItems($orderId),
    'canCancel' => canGuestCancelOrder($order['status']),
    'isTransport' => $order['delivery_method'] === 'transport',
    'deliveryLabel' => orderDeliveryTermsLabel($order),
    'deliveryNote' => orderDeliveryPreorderNote($order),
    'statusLabel' => $order['status'] === 'completed' ? 'Получен' : orderStatusLabels()[$order['status']],
    'paymentLabel' => orderPaymentLabels()[$order['payment_method']],
    'cancelError' => getFlash('guest_order_cancel_error_' . $orderId),
]);
