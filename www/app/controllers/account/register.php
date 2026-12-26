<?php

require_once ROOT . 'app/models/users.php';
require_once ROOT . 'app/services/customer-registration.php';
require_once ROOT . 'app/validators/CustomerAuthValidator.php';

$email = is_string($_POST['email'] ?? null) ? mb_strtolower(trim($_POST['email'])) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$confirmation = is_string($_POST['password_confirm'] ?? null) ? $_POST['password_confirm'] : '';
$consentAccepted = ($_POST['consent'] ?? '') === '1';
$consentVersion = $_POST['consent_version'] ?? null;
$documents = customerRegistrationDocuments();
$errors = validateCustomerRegistration($email, $password, $confirmation, $consentAccepted);

if ($documents['consent'] === null || $documents['policy'] === null) {
    $errors['form'] = 'Регистрация временно недоступна.';
} elseif (!is_string($consentVersion) || $consentVersion !== $documents['version']) {
    $errors['consent'] = 'Условия согласия обновились. Прочитайте их и подтвердите согласие ещё раз.';
}

if ($errors === []) {
    $user = createCustomer($email, password_hash($password, PASSWORD_DEFAULT), $documents['snapshot']);
    if ($user !== false) {
        unset($_SESSION['customer_auth_form']);
        loginUser($user);
        redirectTo('account');
    }
    $errors['form'] = 'Не удалось создать аккаунт. Если уже регистрировались, войдите.';
}

$_SESSION['customer_auth_form']['register'] = ['email' => $email, 'errors' => $errors];
redirectTo('account/register');
