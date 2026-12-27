<?php

require_once ROOT . 'app/helpers/snowmobile-specifications.php';
require_once ROOT . 'app/helpers/catalog-collections.php';

function snowmobileFilterFields(): array
{
    return [
        'kind' => ['Классификация'],
        'model' => ['Модель'],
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
        'vehicle-type' => ['Тип техники'],
        'condition' => ['Состояние'],
        'year' => ['Год выпуска', 'Год выпуска', true],
        'cooling' => ['Охлаждение'],
        'psm' => ['ПСМ'],
        'mileage' => ['Пробег, км', 'Пробег, км', true],
    ];
}

function snowmobileSpecificationFields(): array
{
    $fields = ['Модель', 'Классификация', 'Тип техники', 'Состояние', 'Год выпуска', 'Двигатель'];
    foreach (snowmobileFilterFields() as $definition) {
        $fields[] = $definition[1] ?? $definition[0];
    }
    return array_values(array_unique([...$fields, 'Длина техники']));
}

function catalogFilterDefinitions(string $section): array
{
    $fields = ['price' => ['Цена, ₽', '', true], 'brand' => ['Бренд']];
    if ($section === '' || $section === 'snowmobiles') {
        $snowmobile = snowmobileFilterFields();
        return $fields + ['collection' => ['Подборки снегоходов'], 'engine-type' => $snowmobile['engine-type']]
            + $snowmobile;
    }
    if ($section === 'equipment') {
        $fields += [
            'size' => ['Размер'],
            'equipment-type' => ['Категория', 'Тип'],
            'equipment-color' => ['Цвет'],
            'equipment-gender' => ['Пол'],
            'equipment-age' => ['Возрастная группа'],
            'temperature' => ['Температурный режим'],
            'waterproofing' => ['Влагозащита мембраны, мм', 'Влагозащита мембраны, мм', true],
            'breathability' => ['Паропроницаемость мембраны, г/м²/24 ч', 'Паропроницаемость мембраны, г/м²/24 ч', true],
            'insulation' => ['Утеплитель'],
        ];
    }
    if ($section === 'spare_parts') {
        $fields['part-node'] = ['Узел техники'];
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
            $selected[$key] = array_values(array_unique(array_map(
                static fn(string $value): string => normalizeSnowmobileFilterValue($key, $value),
                $values
            )));
        }
    }
    return $selected;
}

function catalogFilterQuery(array $definitions, array $selection): array
{
    $query = [];
    foreach ($selection as $key => $values) {
        if ($definitions[$key][2] ?? false) {
            foreach ($values as $edge => $value) {
                $query[$key . '-' . $edge] = $value;
            }
        } else {
            $query[$key] = $values;
        }
    }
    return $query;
}

function applyCatalogFilters(array $products, array $definitions, array $selected, array $brandOptions): array
{
    $specificationOptions = snowmobileSpecificationOptions();
    $collections = getSnowmobileCollections();
    $groups = [];
    foreach ($definitions as $key => $definition) {
        $groups[$key] = [
            'title' => $definition[0],
            'isRange' => $definition[2] ?? false,
            'options' => match ($key) {
                'brand' => array_fill_keys($brandOptions, 0),
                'collection' => array_fill_keys(array_keys($collections), 0),
                'engine-type', 'driver-age' => array_fill_keys($specificationOptions[$definition[0]], 0),
                default => [],
            },
            'bounds' => [],
        ];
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
                'brand' => in_array($product['brand_slug'], $brandOptions, true) ? $product['brand_slug'] : '',
                'part-node' => $specifications[$definition[0]]
                    ?? ($product['category_slug'] !== 'spare_parts' ? $product['category_title'] : ''),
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
            $value = normalizeSnowmobileFilterValue($key, (string)$value);
            $allowed = isset($snowmobileFields[$key]) ? ($specificationOptions[$definition[0]] ?? null) : null;
            if ($allowed !== null && !in_array($value, $allowed, true)) {
                $value = '';
            }
            $values[$key] = $key === 'size' ? array_map('trim', explode(',', $value)) : [$value];
            if ($key === 'collection') {
                $values[$key] = array_keys(array_filter($collections, static fn(string $collection): bool =>
                    productMatchesSnowmobileCollection($product, $collection, $specifications), ARRAY_FILTER_USE_KEY));
            }
            if ($product['root_slug'] === 'equipment' && in_array($key, ['size', 'equipment-color'], true)) {
                $variantField = $key === 'size' ? 'variant_sizes' : 'variant_colors';
                $variantValues = array_diff(json_decode($product[$variantField] ?? '[]', true), ['']);
                if ($variantValues !== []) {
                    $values[$key] = $variantValues;
                }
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
            $allowed = match ($key) {
                'engine-type', 'vehicle-type' => $specificationOptions[$definitions[$key][0]],
                default => null,
            };
            foreach ($group['selected'] as $option) {
                if ($allowed === null || in_array($option, $allowed, true)) {
                    $group['options'][$option] ??= 0;
                }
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
