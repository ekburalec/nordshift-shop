<?php

require_once ROOT . 'app/services/orders.php';
require_once ROOT . 'app/services/pek.php';

header('Cache-Control: private, no-store');
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

$cart = getCartView();
$consent = checkoutConsentPage();
$key = $_POST['checkout_key'] ?? null;
$form = $_SESSION['checkout_form'] ?? null;
if ($form === null || $form['key'] !== $key
    || $cart['items'] === [] || $cart['has_unavailable'] || $consent === null
    || $form['snapshot'] !== checkoutSnapshot($cart, $consent)) {
    jsonResponse(['status' => 'checkout_changed'], 409);
}

$input = checkoutOrderInput($_POST);
if ($input['delivery_method'] === 'pickup') {
    jsonResponse(['label' => formatPrice(0)]);
}
if ($input['delivery_method'] !== 'transport' || checkoutDeliveryAddressErrors($input) !== []) {
    jsonResponse(['label' => 'Укажите адрес доставки']);
}

// Освобождаем сессию на время запроса к перевозчику.
session_write_close();
$quote = requestPekParcelQuote($cart['items'], $input['delivery_city'], $input['delivery_address']);
session_start();
$cart = getCartView();
$consent = checkoutConsentPage();
if (($_SESSION['checkout_form']['key'] ?? null) !== $key || $cart['items'] === []
    || $cart['has_unavailable'] || $consent === null || $form['snapshot'] !== checkoutSnapshot($cart, $consent)) {
    jsonResponse(['status' => 'checkout_changed'], 409);
}

jsonResponse([
    'label' => $quote === null ? 'По согласованию' : formatPekDeliveryQuote(
        $quote['cost_kopecks'], $quote['days_min'], $quote['days_max']
    ),
    'token' => rememberCheckoutDelivery($input, $quote),
]);
