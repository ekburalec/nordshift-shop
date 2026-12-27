<?php

const ORDER_NAME_PART_LIMIT = 60;

function validateOrderStatusInput(mixed $expectedStatus, mixed $newStatus, mixed $comment): ?string
{
    if (!is_string($expectedStatus) || trim($expectedStatus) === ''
        || !is_string($newStatus) || trim($newStatus) === '') {
        return 'Выберите новый статус заказа.';
    }

    if (!is_string($comment) || !mb_check_encoding($comment, 'UTF-8')) {
        return 'Введите текст комментария.';
    }

    if (mb_strlen($comment) > 300) {
        return 'Комментарий должен быть не длиннее 300 символов.';
    }

    return null;
}

function checkoutOrderInput(array $post): array
{
    $input = ['consent' => ($post['consent'] ?? null) === '1'];
    foreach ([
        'customer_first_name' => ORDER_NAME_PART_LIMIT, 'customer_last_name' => ORDER_NAME_PART_LIMIT,
        'customer_phone' => 24, 'customer_email' => 254,
        'delivery_method' => 9, 'delivery_city' => 120, 'delivery_address' => 300, 'delivery_quote' => 32,
        'payment_method' => 10, 'customer_comment' => 1000,
    ] as $field => $limit) {
        $value = $post[$field] ?? '';
        $input[$field] = is_string($value) && mb_check_encoding($value, 'UTF-8')
            ? mb_substr(trim($value), 0, $limit + 1)
            : '';
    }
    return $input;
}

function checkoutDeliveryAddressErrors(array $input): array
{
    $errors = [];
    $city = $input['delivery_city'] ?? '';
    $address = $input['delivery_address'] ?? '';
    if ($city === '' || mb_strlen($city) > 120) {
        $errors['delivery_city'] = 'Введите населённый пункт, до 120 символов.';
    }
    if ($address === '' || mb_strlen($address) > 300) {
        $errors['delivery_address'] = 'Введите адрес, до 300 символов.';
    }
    return $errors;
}

function validateOrderData(array $input): array
{
    $errors = [];
    $name = $input['customer_name'] ?? '';
    $phone = $input['customer_phone'] ?? '';
    $email = $input['customer_email'] ?? '';
    $delivery = $input['delivery_method'] ?? '';

    if (isset($input['customer_first_name'], $input['customer_last_name'])) {
        foreach (['customer_first_name' => 'имя', 'customer_last_name' => 'фамилию'] as $field => $label) {
            if ($input[$field] === '' || mb_strlen($input[$field]) > ORDER_NAME_PART_LIMIT) {
                $errors[$field] = 'Введите ' . $label . ', до ' . ORDER_NAME_PART_LIMIT . ' символов.';
            }
        }
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
        $errors['customer_name'] = 'Введите имя от 2 до 120 символов.';
    }

    $phoneDigits = str_replace(['+', ' ', '(', ')', '-'], '', $phone);
    if (!preg_match('/\A\+?[0-9 ()-]{10,24}\z/', $phone)
        || !preg_match('/\A[0-9]{10,15}\z/', $phoneDigits)) {
        $errors['customer_phone'] = 'Введите телефон с 10–15 цифрами.';
    }

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['customer_email'] = 'Введите корректный email.';
    }

    if (!in_array($delivery, ['pickup', 'transport'], true)) {
        $errors['delivery_method'] = 'Выберите способ получения.';
    }

    if ($delivery === 'transport') {
        $errors += checkoutDeliveryAddressErrors($input);
    }

    if (!in_array($input['payment_method'] ?? '', ['invoice', 'on-receipt'], true)) {
        $errors['payment_method'] = 'Выберите способ оплаты.';
    }

    if (mb_strlen($input['customer_comment'] ?? '') > 1000) {
        $errors['customer_comment'] = 'Комментарий должен быть не длиннее 1000 символов.';
    }

    if (($input['consent'] ?? false) !== true) {
        $errors['consent'] = 'Подтвердите согласие на обработку персональных данных.';
    }

    return $errors;
}
