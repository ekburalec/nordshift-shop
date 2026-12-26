<?php

requireCustomer();

require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/helpers/order-display.php';

header('Cache-Control: private, no-store');

renderTemplate('pages/account/view.tpl', [
    'storefront' => true,
    'email' => currentUserEmail(),
    'orders' => getCustomerOrders(currentUserId()),
    'statusLabels' => orderStatusLabels(),
]);
