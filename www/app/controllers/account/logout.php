<?php

requireCustomer();
if (!verifyCsrfToken($_POST['_csrf'] ?? '')) {
    abort404();
}

logoutUser();
redirectTo('account/login');
