<?php

require_once ROOT . 'app/helpers/part-compatibility.php';

const CATALOG_SEARCH_MAX_LENGTH = 500;

function catalogSearchQuery(mixed $value): string
{
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        return '';
    }

    $query = preg_replace('/\s+/u', ' ', trim($value));
    return trim(mb_substr($query, 0, CATALOG_SEARCH_MAX_LENGTH, 'UTF-8'));
}

function searchCatalogProducts(array $products, string $query): array
{
    if ($query === '') {
        return $products;
    }

    $terms = explode(' ', $query);
    $matches = [];
    foreach ($products as $product) {
        $specifications = json_decode($product['specifications'], true) ?: [];
        $fields = [$product['title'], $product['brand_title'], $specifications['Модель'] ?? ''];
        if ($product['root_slug'] === 'spare_parts') {
            $fields[] = $specifications['Артикул'] ?? '';
            $fields[] = $specifications[PART_OEM_FIELD] ?? '';
        }

        $searchable = implode("\n", array_filter($fields, 'is_scalar'));
        foreach ($terms as $term) {
            if (mb_stripos($searchable, $term, 0, 'UTF-8') === false) {
                continue 2;
            }
        }
        $matches[] = $product;
    }
    return $matches;
}
