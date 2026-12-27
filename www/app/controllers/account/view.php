<?php

requireCustomer();

require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/models/users.php';
require_once ROOT . 'app/models/customer-addresses.php';
require_once ROOT . 'app/helpers/order-display.php';

header('Cache-Control: private, no-store');

$userId = currentUserId();
$user = getUserById($userId);
requireFound($user);

$editingAddress = null;
if (isset($_GET['address'])) {
    $editingAddress = getCustomerAddress($userId, requireNumericId($_GET['address']));
    requireFound($editingAddress);
}

$profileRetry = $_SESSION['account_profile_retry'] ?? [];
$addressRetry = $_SESSION['account_address_retry'] ?? [];
unset($_SESSION['account_profile_retry'], $_SESSION['account_address_retry']);
if (($profileRetry['user_id'] ?? null) !== $userId) {
    $profileRetry = [];
}
if (($addressRetry['user_id'] ?? null) !== $userId || $addressRetry['id'] !== ($editingAddress['id'] ?? null)) {
    $addressRetry = [];
}

$orders = getCustomerOrders($userId);
foreach ($orders as &$order) {
    $method = $order['delivery_method'] === 'transport' ? 'Транспортная компания' : 'Самовывоз';
    $terms = orderDeliveryTermsLabel($order);
    $order['delivery_label'] = $terms === null ? $method : $method . ' · ' . $terms;
    $order['delivery_note'] = orderDeliveryPreorderNote($order);
}
unset($order);

renderTemplate('pages/account/view.tpl', [
    'storefront' => true,
    'email' => $user['email'],
    'profile' => $profileRetry['input'] ?? ['name' => $user['profile_name'], 'phone' => $user['profile_phone']],
    'profileErrors' => $profileRetry['errors'] ?? [],
    'profileMessage' => getFlash('account_profile_saved'),
    'addresses' => getCustomerAddresses($userId),
    'editingAddress' => $editingAddress,
    'addressValue' => $addressRetry['address'] ?? $editingAddress['address'] ?? '',
    'addressError' => $addressRetry['error'] ?? null,
    'addressMessage' => getFlash('account_address_saved'),
    'orders' => $orders,
    'statusLabels' => orderStatusLabels(),
]);
