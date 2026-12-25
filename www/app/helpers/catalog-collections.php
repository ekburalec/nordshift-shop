<?php

function snowmobileRailBrandSlugs(): array
{
    return ['rm', 'darex-moto', 'irbis', 'motoland', 'stels', 'brp', 'polaris', 'yamaha'];
}

function getSnowmobileCollections(): array
{
    return [
        '2-stroke' => '2-тактные', '4-stroke' => '4-тактные', 'large' => 'большие',
        'adult' => 'взрослые', 'two-seat' => 'двухместные', 'kids' => 'детские',
        'long' => 'длинные', 'hunting' => 'для охоты', 'fishing' => 'для рыбалки',
        'short' => 'короткие', 'mini' => 'мини', 'touring' => 'туристические', 'utility' => 'утилитарные',
    ];
}

function getManualSnowmobileCollections(): array
{
    return ['hunting' => 'Для охоты', 'fishing' => 'Для рыбалки'];
}

function productMatchesSnowmobileCollection(array $product, string $collection, ?array $specifications = null): bool
{
    if ($product['root_slug'] !== 'snowmobiles') {
        return false;
    }
    if (isset(getManualSnowmobileCollections()[$collection])) {
        return in_array($collection, json_decode($product['collections'], true) ?: [], true);
    }

    $specifications ??= json_decode($product['specifications'], true) ?: [];
    $criterion = match ($collection) {
        '2-stroke' => ['Тактность', '2-тактный'],
        '4-stroke' => ['Тактность', '4-тактный'],
        'large' => ['Габаритный тип', 'Большой'],
        'adult' => ['Возрастная категория водителя', 'Взрослые'],
        'kids' => ['Возрастная категория водителя', 'Детские'],
        'two-seat' => ['Количество мест', '2'],
        'long' => ['Длина техники', 'Длинный'],
        'short' => ['Длина техники', 'Короткий'],
        'mini' => ['Длина техники', 'Мини'],
        'touring' => ['Классификация', 'Туристические'],
        'utility' => ['Классификация', 'Утилитарные'],
        default => null,
    };
    return $criterion !== null && (string)($specifications[$criterion[0]] ?? '') === $criterion[1];
}
