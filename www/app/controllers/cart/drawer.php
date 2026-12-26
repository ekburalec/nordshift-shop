<?php

require_once ROOT . 'app/services/orders.php';

header('Cache-Control: private, no-store');
$cart = getCartView();
renderTemplate('components/cart-drawer-content.tpl', [
    'cart' => $cart,
    'cartError' => getFlash('cart_error'),
    'checkoutAvailable' => $cart['items'] !== [] && !$cart['has_unavailable'] && checkoutConsentPage() !== null,
]);
