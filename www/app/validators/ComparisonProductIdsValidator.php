<?php

function validateComparisonProductIds(mixed $value): ?array
{
    if ($value === '') {
        return [];
    }
    if (!is_string($value) || strlen($value) > 79) {
        return null;
    }

    $ids = explode(',', $value);
    if (count($ids) > 4 || count(array_unique($ids)) !== count($ids)) {
        return null;
    }

    foreach ($ids as $id) {
        $productId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($productId === false || (string)$productId !== $id) {
            return null;
        }
    }

    return $ids;
}
