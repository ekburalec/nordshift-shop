<?php

require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/services/orders.php';

header('Cache-Control: private, no-store');
$checkout = ($_GET['checkout'] ?? null) === '1';
$cart = getCartView();
$checkoutKey = null;
$consentPage = $cart['items'] !== [] && !$cart['has_unavailable'] ? checkoutConsentPage() : null;
$retry = [];
if ($checkout) {
    $retry = $_SESSION['checkout_retry'] ?? [];
    if ($consentPage !== null) {
        $checkoutKey = checkoutFormKey($cart, $consentPage);
        unset($_SESSION['checkout_retry']);
    }
}

renderTemplate('pages/cart.tpl', [
    'storefront' => true,
    'catalogNavigation' => getCategoryTree(),
    'cart' => $cart,
    'cartError' => getFlash('cart_error'),
    'checkout' => $checkout,
    'checkoutKey' => $checkoutKey,
    'consentPage' => $consentPage,
    'checkoutErrors' => $retry['errors'] ?? [],
    'checkoutInput' => $retry['input'] ?? [
        'delivery_method' => 'pickup',
        'payment_method' => $cart['has_preorder'] ? 'on-receipt' : 'invoice',
    ],
]);
