<?php

require_once ROOT . 'app/models/customer-addresses.php';
require_once ROOT . 'app/validators/CustomerProfileValidator.php';

$userId = currentUserId();
if ($addressId !== null) {
    requireFound(getCustomerAddress($userId, $addressId));
}

$address = $_POST['address'] ?? null;
$address = is_string($address) ? trim($address) : null;
$error = validateCustomerAddress($address);
if ($error !== null) {
    $_SESSION['account_address_retry'] = [
        'user_id' => $userId, 'id' => $addressId, 'address' => $address, 'error' => $error,
    ];
    redirectTo('account' . ($addressId === null ? '' : '?address=' . $addressId) . '#address-editor');
}

if ($addressId === null) {
    createCustomerAddress($userId, $address);
} elseif (!updateCustomerAddress($userId, $addressId, $address)) {
    abort404();
}

setFlash('account_address_saved', 'Адрес сохранён.');
redirectTo('account#addresses');
