<?php

requireCustomer();
if (!verifyCsrfToken($_POST['_csrf'] ?? '')) {
    abort404();
}

unset($_SESSION['account_profile_retry'], $_SESSION['account_address_retry']);
getFlash('account_profile_saved');
getFlash('account_address_saved');
logoutUser();
redirectTo('account/login');
