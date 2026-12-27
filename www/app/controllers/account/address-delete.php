<?php

require_once ROOT . 'app/models/customer-addresses.php';

if (!deleteCustomerAddress(currentUserId(), $addressId)) {
    abort404();
}
setFlash('account_address_saved', 'Адрес удалён.');
redirectTo('account#addresses');
