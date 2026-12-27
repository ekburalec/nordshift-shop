<?php

$action = $segments[1] ?? '';
if ($action === 'address' || $action === 'profile') {
    requireCustomer();
    if (!isPost() || !verifyCsrfToken($_POST['_csrf'] ?? null)) {
        abort404();
    }

    if ($action === 'profile' && !isset($segments[2])) {
        require ROOT . 'app/controllers/account/profile.php';
        return;
    }
    if ($action !== 'address' || isset($segments[4])) {
        abort404();
    }

    $addressId = isset($segments[2]) ? requireNumericId($segments[2]) : null;
    if ($addressId === null || ($segments[3] ?? '') === 'edit') {
        require ROOT . 'app/controllers/account/address-save.php';
        return;
    }
    if (($segments[3] ?? '') === 'delete') {
        require ROOT . 'app/controllers/account/address-delete.php';
        return;
    }
    abort404();
}

if (isset($segments[2])) {
    abort404();
}

if ($action === '' && isGet()) {
    require ROOT . 'app/controllers/account/view.php';
    return;
}
if ($action === 'logout' && isPost()) {
    require ROOT . 'app/controllers/account/logout.php';
    return;
}
if (in_array($action, ['login', 'register'], true)) {
    if (isLoggedIn()) {
        redirectTo(isCustomer() ? 'account' : 'admin');
    }
    if (isGet()) {
        require ROOT . 'app/controllers/account/form.php';
        return;
    }
    if (isPost()) {
        if (!verifyCsrfToken($_POST['_csrf'] ?? '')) {
            abort404();
        }
        require ROOT . 'app/controllers/account/' . $action . '.php';
        return;
    }
}

abort404();
