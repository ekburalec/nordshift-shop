<?php

$query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
$statusLabels = orderStatusLabels();
$status = isset($statusLabels[$status]) ? $status : '';

$number = null;
if ($query !== '') {
    $number = preg_match('/^(?:№\s*)?([0-9]+)$/Du', $query, $matches) === 1 ? $matches[1] : '0';
}

renderTemplate('admin/pages/orders/list.tpl', [
    'pageTitle' => 'Заказы — ' . APP_NAME,
    'orders' => getOrders($number, $status),
    'query' => $query,
    'status' => $status,
    'statusLabels' => $statusLabels,
    'paymentLabels' => orderPaymentLabels(),
]);
