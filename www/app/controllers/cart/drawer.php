<?php

header('Cache-Control: private, no-store');
renderTemplate('components/cart-drawer-content.tpl', [
    'cart' => getCartView(),
    'cartError' => getFlash('cart_error'),
]);
