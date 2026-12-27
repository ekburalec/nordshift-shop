<?php

const PRODUCT_VARIANT_FIELDS = ['size', 'color', 'configuration', 'price', 'stock'];
const PRODUCT_VARIANT_LIMIT = 100;

function productVariantInput(mixed $submitted): array
{
    if (!is_array($submitted)) {
        return [];
    }
    $variants = [];
    foreach (array_slice($submitted, 0, PRODUCT_VARIANT_LIMIT + 1) as $row) {
        $variant = [];
        foreach (PRODUCT_VARIANT_FIELDS as $field) {
            $value = $row[$field] ?? '';
            $variant[$field] = is_string($value) ? trim($value) : '';
        }
        if (implode('', $variant) !== '') {
            $variant['preorder_enabled'] = (int)(($row['preorder_enabled'] ?? null) === '1');
            $variants[] = $variant;
        }
    }
    return $variants;
}

function parseProductSizeChart(string $text): ?array
{
    $rows = [];
    $sizes = [];
    foreach (explode("\n", $text) as $line) {
        if (trim($line) === '') {
            continue;
        }
        $columns = array_map('trim', explode('|', $line));
        if (count($columns) !== 2 || $columns[0] === '' || $columns[1] === ''
            || isset($sizes[mb_strtolower($columns[0])])) {
            return null;
        }
        $sizes[mb_strtolower($columns[0])] = true;
        $rows[] = $columns;
    }
    return $rows;
}

function validateProductPurchaseData(array $input): array
{
    $errors = [];
    $integer = ['options' => ['min_range' => 0]];
    if ($input['stock'] !== '' && filter_var($input['stock'], FILTER_VALIDATE_INT, $integer) === false) {
        $errors['stock'] = 'Укажите целое неотрицательное количество.';
    }
    if (mb_strlen($input['size_chart']) > 5000 || parseProductSizeChart($input['size_chart']) === null) {
        $errors['size_chart'] = 'Укажите каждый размер один раз в формате «размер | мерки».';
    }
    if (count($input['variants']) > PRODUCT_VARIANT_LIMIT) {
        $errors['variants'] = 'Укажите не более ' . PRODUCT_VARIANT_LIMIT . ' вариантов.';
        return $errors;
    }
    $seen = [];
    foreach ($input['variants'] as $index => $variant) {
        $options = array_slice($variant, 0, 3);
        $key = json_encode(array_map('mb_strtolower', $options));
        $row = $index + 1;
        if (implode('', $options) === '' || max(array_map('mb_strlen', $options)) > 80) {
            $errors['variants'] = "Строка $row. Укажите размер, цвет или комплектацию (до 80 символов на поле).";
        } elseif (isset($seen[$key])) {
            $errors['variants'] = "Строка $row. Такое сочетание уже есть.";
        } elseif (filter_var($variant['price'], FILTER_VALIDATE_INT, $integer) === false
            || filter_var($variant['stock'], FILTER_VALIDATE_INT, $integer) === false) {
            $errors['variants'] = "Строка $row. Введите целую неотрицательную цену и количество.";
        }
        $seen[$key] = true;
        if (isset($errors['variants'])) {
            break;
        }
    }
    return $errors;
}
