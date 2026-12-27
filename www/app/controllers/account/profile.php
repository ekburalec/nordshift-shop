<?php

require_once ROOT . 'app/models/users.php';
require_once ROOT . 'app/validators/CustomerProfileValidator.php';

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$input = [
    'name' => is_string($name) ? trim($name) : null,
    'phone' => is_string($phone) ? trim($phone) : null,
];
$errors = validateCustomerProfileData($input);
if ($errors !== []) {
    $_SESSION['account_profile_retry'] = ['user_id' => currentUserId(), 'input' => $input, 'errors' => $errors];
    redirectTo('account#profile');
}

updateCustomerProfile(currentUserId(), $input);
setFlash('account_profile_saved', 'Профиль сохранён.');
redirectTo('account#profile');
