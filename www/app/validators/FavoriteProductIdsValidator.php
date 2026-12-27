<?php

function validateFavoriteProductIds(mixed $value): ?array
{
    if ($value === '') {
        return [];
    }
    if (!is_string($value) || strlen($value) > 1999) {
        return null;
    }

    $ids = explode(',', $value);
    if (count($ids) > 100) {
        return null;
    }

    $products = [];
    foreach ($ids as $id) {
        $productId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($productId === false || (string)$productId !== $id) {
            return null;
        }
        $products[$productId] = $productId;
    }
    return array_values($products);
}
