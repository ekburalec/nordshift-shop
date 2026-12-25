<?php

const CATALOG_PAGE_SIZE = 12;
const CATALOG_SORT_OPTIONS = [
    'default' => 'По умолчанию',
    'price-asc' => 'Сначала дешевле',
    'price-desc' => 'Сначала дороже',
    'name' => 'По названию',
];

function catalogSortSelection(mixed $value): string
{
    return is_string($value) && isset(CATALOG_SORT_OPTIONS[$value]) ? $value : 'default';
}

function catalogTitleSortKey(string $title): string
{
    $title = str_replace('ё', 'е', mb_strtolower($title, 'UTF-8'));
    // Match the prototype's Russian alphabet order for mixed Cyrillic and Latin titles.
    return preg_replace('/[a-z]/', "\u{FFFF}" . '$0', $title);
}

function sortCatalogProducts(array $products, string $sort): array
{
    $compare = match ($sort) {
        'price-asc' => static fn(array $left, array $right): int => $left['price'] <=> $right['price'],
        'price-desc' => static fn(array $left, array $right): int => $right['price'] <=> $left['price'],
        'name' => static fn(array $left, array $right): int => strcmp(
            catalogTitleSortKey($left['title']),
            catalogTitleSortKey($right['title'])
        ),
        default => null,
    };
    if ($compare !== null) {
        // PHP preserves the existing product order when the sort keys are equal.
        usort($products, $compare);
    }
    return $products;
}

function catalogPageSelection(mixed $value, int $pageCount): int
{
    $page = is_string($value)
        ? filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;
    return $page === false ? 1 : min($page, $pageCount);
}
