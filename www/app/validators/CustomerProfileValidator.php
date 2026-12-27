<?php

function validateCustomerProfileData(array $data): array
{
    $errors = [];
    if (!is_string($data['name']) || !mb_check_encoding($data['name'], 'UTF-8')
        || mb_strlen($data['name']) > 120 || preg_match('/\p{Cc}/u', $data['name'])) {
        $errors['name'] = 'Введите имя длиной до 120 символов.';
    }

    $phone = $data['phone'];
    if ($phone !== '' && (!is_string($phone) || !preg_match('/\A\+?[0-9 ()-]{10,24}\z/', $phone)
        || !preg_match('/\A[0-9]{10,15}\z/', str_replace(['+', ' ', '(', ')', '-'], '', $phone)))) {
        $errors['phone'] = 'Введите телефон с 10–15 цифрами.';
    }
    return $errors;
}

function validateCustomerAddress(mixed $address): ?string
{
    if (!is_string($address) || $address === '' || !mb_check_encoding($address, 'UTF-8')
        || mb_strlen($address) > 300 || preg_match('/\p{Cc}/u', $address)) {
        return 'Введите адрес длиной до 300 символов.';
    }
    return null;
}
