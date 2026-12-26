<?php

requireCustomer();

renderTemplate('pages/account/view.tpl', [
    'storefront' => true,
    'email' => currentUserEmail(),
]);
