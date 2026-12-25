<?php

const PART_COMPATIBILITY_FIELD = 'Совместимая техника';
const PART_COMPATIBILITY_MAX_LENGTH = 16000;
const PART_OEM_FIELD = 'OEM-номер';

function partCompatibilityFields(): array
{
    return ['garage-brand' => 'Марка', 'garage-model' => 'Модель', 'garage-year' => 'Год'];
}

/** Return null for malformed input, or one vehicle per non-empty line. */
function parsePartCompatibility(mixed $value): ?array
{
    if (!is_string($value) || mb_strlen($value) > PART_COMPATIBILITY_MAX_LENGTH) {
        return null;
    }
    $lines = preg_split('/\R/u', $value);
    if ($lines === false) {
        return null;
    }
    $vehicles = [];
    foreach ($lines as $line) {
        if (trim($line) === '') {
            continue;
        }
        $columns = array_map('trim', explode('|', $line));
        if (count($columns) !== 3) {
            return null;
        }
        [$brand, $model, $year] = $columns;
        if ($brand === '' || mb_strlen($brand) > 100 || $model === '' || mb_strlen($model) > 100
            || !preg_match('/^[0-9]{4}$/D', $year) || (int)$year < 1900 || (int)$year > (int)date('Y') + 1) {
            return null;
        }
        $key = mb_strtolower(implode('|', $columns));
        $vehicles[$key] ??= array_combine(array_keys(partCompatibilityFields()), $columns);
    }
    return array_values($vehicles);
}

function partCompatibilitySelection(array $query): array
{
    $selection = [];
    foreach (array_keys(partCompatibilityFields()) as $key) {
        $value = $query[$key] ?? '';
        if (is_string($value) && trim($value) !== '' && mb_strlen($value) <= 100) {
            $selection[$key] = trim($value);
        }
    }
    return $selection;
}

function filterPartsByVehicle(array $products, array $selection): array
{
    $matches = [];
    $vehicles = [];
    $wanted = array_map('mb_strtolower', $selection);
    foreach ($products as $product) {
        $specifications = json_decode($product['specifications'], true) ?: [];
        $entries = parsePartCompatibility($specifications[PART_COMPATIBILITY_FIELD] ?? '') ?? [];
        $compatible = $wanted === [];
        foreach ($entries as $vehicle) {
            $normalized = array_map('mb_strtolower', $vehicle);
            $vehicles[implode('|', $normalized)] ??= $vehicle;
            $compatible = $compatible || array_diff_assoc($wanted, $normalized) === [];
        }
        if ($compatible) {
            $matches[] = $product;
        }
    }
    return [$matches, array_values($vehicles)];
}
