<?php

require_once ROOT . 'app/helpers/catalog-filters.php';

function buildProductComparisonRows(array $products): array
{
    if ($products === []) {
        return [];
    }

    $valuesByLabel = [
        'Цена' => array_column($products, 'price_label'),
        'Наличие' => array_column($products, 'stock_label'),
        'Бренд' => array_column($products, 'brand_title'),
    ];
    $specifications = array_map(
        static fn(array $product): array => (array)json_decode($product['specifications'], true),
        $products
    );
    foreach (snowmobileSpecificationFields() as $label) {
        $valuesByLabel[$label] = array_map(static function (array $fields) use ($label): ?string {
            $value = $fields[$label] ?? null;
            $text = is_string($value) || is_int($value) || is_float($value) ? trim((string)$value) : '';
            return $text === '' ? null : $text;
        }, $specifications);
    }

    $rows = [];
    foreach ($valuesByLabel as $label => $values) {
        $rows[] = [
            'label' => $label,
            'values' => $values,
            'same' => $values === array_fill(0, count($values), $values[0]),
            'is_price' => $label === 'Цена',
        ];
    }
    return $rows;
}
