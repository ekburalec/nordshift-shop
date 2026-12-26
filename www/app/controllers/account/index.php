<?php

$action = $segments[1] ?? '';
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
