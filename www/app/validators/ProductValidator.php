<?php

require_once ROOT . 'app/helpers/catalog-filters.php';
require_once ROOT . 'app/helpers/part-compatibility.php';
require_once ROOT . 'app/helpers/catalog-search.php';

function productSpecificationFields(): array
{
    $snowmobile = ['Модель', 'Классификация', 'Тип техники', 'Состояние', 'Год выпуска', 'Двигатель'];
    foreach (snowmobileFilterFields() as $definition) {
        $snowmobile[] = $definition[1] ?? $definition[0];
    }
    return [
        'snowmobiles' => array_values(array_unique([...$snowmobile, 'Длина техники'])),
        'equipment' => [
            'Тип', 'Материал', 'Размер', 'Цвет', 'Пол', 'Возрастная группа',
            'Температурный режим', 'Влагозащита мембраны, мм',
            'Паропроницаемость мембраны, г/м²/24 ч', 'Утеплитель',
        ],
        'spare_parts' => ['Артикул', PART_OEM_FIELD, 'Назначение', 'Узел техники', PART_COMPATIBILITY_FIELD],
    ];
}

function productSpecificationOptions(): array
{
    return [
        'snowmobiles' => snowmobileSpecificationOptions(),
        'equipment' => [
            'Пол' => ['Мужской', 'Женский', 'Унисекс'],
            'Возрастная группа' => ['Взрослые', 'Дети'],
            'Утеплитель' => ['Есть', 'Нет'],
        ],
    ];
}

function equipmentNumericSpecifications(): array
{
    return ['Влагозащита мембраны, мм', 'Паропроницаемость мембраны, г/м²/24 ч'];
}

function validateProductData(array $data, array $categories, array $brands): array
{
    $errors = [];
    $category = array_column($categories, null, 'id')[$data['category_id']] ?? null;
    if ($data['title'] === '' || mb_strlen($data['title']) > 200) {
        $errors['title'] = 'Введите название до 200 символов.';
    }
    if ($data['slug'] !== '' && (strlen($data['slug']) > 200 || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $data['slug']))) {
        $errors['slug'] = 'Используйте латинские буквы, цифры и дефис.';
    }
    if ($category === null) {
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
    $videoUrl = $data['video_url'] ?? '';
    if ($videoUrl !== '' && (strlen($videoUrl) > 2048
        || !filter_var($videoUrl, FILTER_VALIDATE_URL)
        || strtolower((string)parse_url($videoUrl, PHP_URL_SCHEME)) !== 'https'
        || parse_url($videoUrl, PHP_URL_USER) !== null)) {
        $errors['video_url'] = 'Укажите полную HTTPS-ссылку на видео без логина и пароля, до 2048 символов.';
    }
    $options = productSpecificationOptions()[$category['root_slug'] ?? ''] ?? [];
    foreach ($data['specifications'] as $field => $value) {
        if (!is_string($value) || (isset($options[$field]) && !in_array($value, $options[$field], true))) {
            $errors[$field] = 'Выберите допустимое значение поля «' . $field . '».';
        } elseif ($field === PART_COMPATIBILITY_FIELD) {
            if (parsePartCompatibility($value) === null) {
                $errors[$field] = 'Укажите марку, модель и год через |. Каждую запись внесите с новой строки.';
            }
        } elseif (in_array($field, equipmentNumericSpecifications(), true)
            && filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errors[$field] = 'Укажите целое неотрицательное значение поля «' . $field . '».';
        } elseif (mb_strlen($value) > 500) {
            $errors[$field] = 'Поле «' . $field . '» должно содержать до 500 символов.';
        }
    }
    return $errors;
}
