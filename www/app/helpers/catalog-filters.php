<?php

function snowmobileFilterFields(): array
{
    return [
        'kind' => ['Классификация', 'Тип'],
        'country' => ['Страна'],
        'engine-type' => ['Тип двигателя'],
        'engine-volume' => ['Объём двигателя (см³)', 'Объём двигателя (см³)', true],
        'power' => ['Мощность (л.с.)', 'Мощность (л.с.)', true],
        'power-watts' => ['Мощность (Вт)'],
        'fuel-system' => ['Система подачи топлива'],
        'stroke' => ['Тактность'],
        'transmission' => ['Тип КПП'],
        'color' => ['Цвет техники'],
        'driver-age' => ['Возрастная категория водителя'],
        'dimensions' => ['Габаритный тип'],
        'seats' => ['Количество мест', 'Количество мест', true],
        'track-width' => ['Ширина гусеницы, мм'],
        'vehicle-type' => ['Тип', 'Тип техники'],
        'condition' => ['Состояние'],
        'year' => ['Год выпуска', 'Год', true],
        'cooling' => ['Охлаждение'],
        'psm' => ['ПСМ'],
        'mileage' => ['Пробег, км', 'Пробег, км', true],
    ];
}

function catalogFilterDefinitions(string $section): array
{
    $fields = ['price' => ['Цена, ₽', '', true], 'brand' => ['Бренд']];
    if ($section === '' || $section === 'snowmobiles') {
        $snowmobile = snowmobileFilterFields();
        return ['price' => $fields['price'], 'kind' => $snowmobile['kind']]
            + $fields + $snowmobile;
    }
    if ($section === 'equipment') {
        $fields += ['size' => ['Размер'], 'equipment-type' => ['Категория', 'Тип']];
    }
    return $fields;
}

function catalogFilterSelection(array $definitions, array $query): array
{
    $selected = [];
    foreach ($definitions as $key => $definition) {
        if ($definition[2] ?? false) {
            foreach (['min', 'max'] as $edge) {
                $value = $query[$key . '-' . $edge] ?? null;
                $number = is_string($value) ? filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) : false;
                if ($number !== false) {
                    $selected[$key][$edge] = $number;
                }
            }
            continue;
        }
        $values = array_slice((array)($query[$key] ?? []), 0, 100);
        $values = array_filter($values, static fn($value): bool => is_string($value) && $value !== '' && strlen($value) <= 2000);
        if ($values !== []) {
            $selected[$key] = array_values(array_unique($values));
        }
    }
    return $selected;
}

function applyCatalogFilters(array $products, array $definitions, array $selected, array $brands, array $categories): array
{
    $groups = [];
    foreach ($definitions as $key => $definition) {
        $groups[$key] = [
            'title' => $definition[0],
            'isRange' => $definition[2] ?? false,
            'options' => $key === 'brand' ? array_fill_keys(array_keys($brands), 0) : [],
            'bounds' => [],
        ];
    }

    $crossoverCategoryIds = [];
    $crossoverOption = 'Кроссоверы';
    if (isset($groups['vehicle-type'])) {
        foreach ($categories as $category) {
            if ($category['root_slug'] === 'snowmobiles'
                && ($category['slug'] === 'crossover' || isset($crossoverCategoryIds[$category['parent_id']]))) {
                $crossoverCategoryIds[$category['id']] = true;
            }
        }
        if ($crossoverCategoryIds !== []) {
            $groups['vehicle-type']['options'][$crossoverOption] = 0;
        }
    }

    $results = [];
    $snowmobileFields = snowmobileFilterFields();
    foreach ($products as $product) {
        $specifications = json_decode($product['specifications'], true) ?: [];
        $values = [];
        $failed = [];
        foreach ($definitions as $key => $definition) {
            $value = match ($key) {
                'price' => $product['price'],
                'brand' => $product['brand_slug'],
                default => $specifications[$definition[1] ?? $definition[0]] ?? '',
            };
            if (isset($snowmobileFields[$key]) && $product['root_slug'] !== 'snowmobiles') {
                $value = '';
            }
            if ($groups[$key]['isRange']) {
                $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
                if ($number !== false) {
                    $bounds = $groups[$key]['bounds'];
                    $groups[$key]['bounds'] = [min($number, $bounds[0] ?? $number), max($number, $bounds[1] ?? $number)];
                }
                if (isset($selected[$key]) && ($number === false
                    || $number < ($selected[$key]['min'] ?? 0)
                    || $number > ($selected[$key]['max'] ?? PHP_INT_MAX))) {
                    $failed[$key] = true;
                }
                continue;
            }
            $values[$key] = $key === 'size' ? array_map('trim', explode(',', (string)$value)) : [(string)$value];
            if ($key === 'vehicle-type' && isset($crossoverCategoryIds[$product['category_id']])) {
                $values[$key][] = $crossoverOption;
            }
            foreach ($values[$key] as $option) {
                if ($option !== '') {
                    $groups[$key]['options'][$option] ??= 0;
                }
            }
            if (isset($selected[$key]) && !array_intersect($selected[$key], $values[$key])) {
                $failed[$key] = true;
            }
        }
        if ($failed === []) {
            $results[] = $product;
        }
        foreach ($values as $key => $options) {
            if ($failed === [] || (count($failed) === 1 && isset($failed[$key]))) {
                foreach (array_unique($options) as $option) {
                    if ($option !== '') {
                        $groups[$key]['options'][$option]++;
                    }
                }
            }
        }
    }
    foreach ($groups as $key => &$group) {
        $group['key'] = $key;
        $group['selected'] = $selected[$key] ?? [];
        if (!$group['isRange']) {
            foreach ($group['selected'] as $option) {
                $group['options'][$option] ??= 0;
            }
        } elseif ($group['bounds'] !== []) {
            [$min, $max] = $group['bounds'];
            $min = min($min, ...array_values($group['selected'] ?: [$min]));
            $max = max($max, ...array_values($group['selected'] ?: [$max]));
            $group['bounds'] = [$min, $max];
        }
    }
    unset($group);
    return [$results, $groups];
}
