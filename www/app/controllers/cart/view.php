<?php

require_once ROOT . 'app/models/categories.php';

header('Cache-Control: private, no-store');
renderTemplate('pages/cart.tpl', [
    'storefront' => true,
    'catalogNavigation' => getCategoryTree(),
    'cart' => getCartView(),
    'cartError' => getFlash('cart_error'),
]);
