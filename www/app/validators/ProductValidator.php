<?php

require_once ROOT . 'app/helpers/catalog-filters.php';

function productSpecificationFields(): array
{
    $snowmobile = ['Модель', 'Тип', 'Состояние', 'Год', 'Двигатель'];
    foreach (snowmobileFilterFields() as $definition) {
        $snowmobile[] = $definition[1] ?? $definition[0];
    }
    return [
        'snowmobiles' => array_values(array_unique($snowmobile)),
        'equipment' => ['Тип', 'Материал', 'Размер'],
        'spare_parts' => ['Артикул', 'Назначение'],
    ];
}

function validateProductData(array $data, array $categories, array $brands): array
{
    $errors = [];
    if ($data['title'] === '' || mb_strlen($data['title']) > 200) {
        $errors['title'] = 'Введите название до 200 символов.';
    }
    if ($data['slug'] !== '' && (strlen($data['slug']) > 200 || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $data['slug']))) {
        $errors['slug'] = 'Используйте латинские буквы, цифры и дефис.';
    }
    if (!in_array($data['category_id'], array_map('intval', array_column($categories, 'id')), true)) {
        $errors['category_id'] = 'Выберите раздел.';
    }
    if (!in_array($data['brand_id'], array_map('intval', array_column($brands, 'id')), true)) {
        $errors['brand_id'] = 'Выберите бренд.';
    }
    if (filter_var($data['price'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errors['price'] = 'Введите целую неотрицательную цену в рублях.';
    }
    if (!in_array($data['status'], ['draft', 'published'], true)) {
        $errors['status'] = 'Выберите допустимый статус.';
    }
    if (mb_strlen($data['description']) > 20000) {
        $errors['description'] = 'Описание должно быть до 20 000 символов.';
    }
    foreach ($data['specifications'] as $value) {
        if (mb_strlen($value) > 500) {
            $errors['specifications'] = 'Характеристика должна быть до 500 символов.';
            break;
        }
    }
    return $errors;
}
