<?php

require_once ROOT . 'app/validators/AuthValidator.php';

const CUSTOMER_PASSWORD_MIN_LENGTH = 12;
const CUSTOMER_PASSWORD_MAX_BYTES = 72;

function validateCustomerRegistration(string $email, string $password, string $confirmation, bool $consentAccepted): array
{
    $errors = validateEmailField($email);

    if (mb_strlen($password) < CUSTOMER_PASSWORD_MIN_LENGTH) {
        $errors['password'] = 'Введите не менее ' . CUSTOMER_PASSWORD_MIN_LENGTH . ' символов.';
    } elseif (strlen($password) > CUSTOMER_PASSWORD_MAX_BYTES || str_contains($password, "\0")) {
        $errors['password'] = 'Используйте пароль короче или введите его заново.';
    } elseif ($password !== $confirmation) {
        $errors['password_confirm'] = 'Пароли не совпадают.';
    }

    if (!$consentAccepted) {
        $errors['consent'] = 'Подтвердите согласие на обработку персональных данных.';
    }

    return $errors;
}
