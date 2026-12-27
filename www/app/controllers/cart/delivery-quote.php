<?php

require_once ROOT . 'app/services/orders.php';
require_once ROOT . 'app/services/pek.php';

header('Cache-Control: private, no-store');
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

$cart = getCartView();
$consent = checkoutConsentPage();
$form = $_SESSION['checkout_form'] ?? null;
if ($form === null || $form['key'] !== ($_POST['checkout_key'] ?? null)
    || $cart['items'] === [] || $cart['has_unavailable'] || $consent === null
    || $form['snapshot'] !== checkoutSnapshot($cart, $consent)) {
    jsonResponse(['status' => 'checkout_changed'], 409);
}

// Освобождаем сессию до сетевого запроса, чтобы корзину можно было менять во время расчёта.
session_write_close();
$input = checkoutOrderInput($_POST);
if ($input['delivery_method'] === 'pickup') {
    jsonResponse(['label' => formatPrice(0)]);
}
if ($input['delivery_method'] !== 'transport' || checkoutDeliveryAddressErrors($input) !== []) {
    jsonResponse(['label' => 'Укажите адрес доставки']);
}

$quote = requestPekParcelQuote($cart['items'], $input['delivery_city'], $input['delivery_address']);
if ($quote === null) {
    jsonResponse(['label' => 'По согласованию']);
}

$days = $quote['days_min'] === $quote['days_max']
    ? (string)$quote['days_min'] : $quote['days_min'] . '–' . $quote['days_max'];
$kopecks = $quote['cost_kopecks'] % 100;
$amount = number_format(intdiv($quote['cost_kopecks'], 100), 0, '', ' ');
if ($kopecks !== 0) {
    $amount .= ',' . str_pad((string)$kopecks, 2, '0', STR_PAD_LEFT);
}
jsonResponse(['label' => 'ПЭК · ' . $amount . ' ' . APP_CURRENCY_SYMBOL . ' · ' . $days . ' сут.']);
