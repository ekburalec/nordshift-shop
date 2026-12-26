<?php

function testDriveInput(array $post): array
{
    $input = [];
    foreach (['model' => 100, 'date' => 10, 'name' => 80, 'phone' => 30, 'city' => 100] as $field => $limit) {
        $value = $post['drive-' . $field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        $input[$field] = mb_strlen($value) <= $limit ? $value : '';
    }
    $input['consent'] = ($post['drive-consent'] ?? '') === '1';

    return $input;
}

function validateTestDriveInput(array $input, array $settings, mixed $version): array
{
    $errors = [];
    if (!in_array($input['model'], $settings['models'], true)) {
        $errors['model'] = 'Выберите модель из списка.';
    }

    $date = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $input['date'])
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $input['date'])
        : false;
    if ($date === false || $date->format('Y-m-d') !== $input['date'] || $input['date'] < $settings['today']) {
        $errors['date'] = 'Укажите сегодняшнюю или будущую дату.';
    }

    if ($input['name'] === '' || preg_match('/[\p{C}]/u', $input['name']) !== 0) {
        $errors['name'] = 'Укажите имя.';
    }

    $phone = preg_replace('/[ ()-]/', '', $input['phone']);
    if (!preg_match('/^\+?[0-9]{10,15}$/D', $phone)) {
        $errors['phone'] = 'Введите номер телефона с 10–15 цифрами.';
    }

    if (!in_array($input['city'], $settings['cities'], true)) {
        $errors['city'] = 'Выберите город из списка.';
    }

    if (!$input['consent']) {
        $errors['consent'] = 'Подтвердите согласие на обработку персональных данных.';
    } elseif ($version !== $settings['version']) {
        $errors['consent'] = 'Документы обновились. Ознакомьтесь с ними и подтвердите согласие ещё раз.';
    }

    return $errors;
}
