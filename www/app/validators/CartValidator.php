<?php

function cartRequestId(mixed $value, int $minimum): ?int
{
    if (!is_string($value) || !ctype_digit($value)) {
        return null;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $minimum]]);
    return $id === false ? null : $id;
}

function cartRequest(array $post): ?array
{
    $product = cartRequestId($post['product_id'] ?? null, 1);
    $variant = cartRequestId($post['variant_id'] ?? null, 0);
    $operation = $post['operation'] ?? null;
    if ($product === null || $variant === null || !in_array($operation, ['add', 'increase', 'decrease', 'remove'], true)) {
        return null;
    }
    return [$product, $variant, $operation];
}
