<?php

require_once ROOT . 'app/services/login.php';
require_once ROOT . 'app/validators/CustomerAuthValidator.php';

$email = is_string($_POST['email'] ?? null) ? mb_strtolower(trim($_POST['email'])) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$clientIp = (string)($_SERVER['REMOTE_ADDR'] ?? '');
$errors = validateLoginData(['email' => $email, 'password' => $password]);

if ($errors === []) {
    if (isLoginLocked($email, $clientIp)) {
        $errors['form'] = 'Слишком много попыток. Попробуйте войти позже.';
    } else {
        // bcrypt учитывает первые 72 байта. Длинный ввод не должен совпасть с их префиксом.
        $supportedPassword = strlen($password) <= CUSTOMER_PASSWORD_MAX_BYTES && !str_contains($password, "\0");
        $user = attemptLogin($email, $supportedPassword ? $password : '', $clientIp, 'user');
        if ($user !== false && $supportedPassword) {
            unset($_SESSION['customer_auth_form']);
            loginUser($user);
            redirectTo('account');
        }
        $errors['form'] = 'Неверный email или пароль.';
    }
}

$_SESSION['customer_auth_form']['login'] = ['email' => $email, 'errors' => $errors];
redirectTo('account/login');
