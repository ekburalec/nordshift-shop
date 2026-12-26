<?php

function productVariantLabel(array $variant): string
{
    return implode(' / ', array_filter([
        $variant['size'], $variant['color'], $variant['configuration'],
    ], static fn(string $value): bool => $value !== ''));
}

function productVariantKey(array $variant): string
{
    return serialize([$variant['size'] ?? '', $variant['color'] ?? '', $variant['configuration'] ?? '']);
}

function productStockLabel(?int $stock): string
{
    return match ($stock) {
        null => 'Наличие уточняется',
        0 => 'Нет в наличии',
        default => 'Доступно ' . $stock . ' шт.',
    };
}

function productStartingPrice(array $variants): int
{
    $available = array_filter($variants, static fn(array $variant): bool => $variant['available_stock'] > 0);
    return (int)min(array_column($available ?: $variants, 'price'));
}
