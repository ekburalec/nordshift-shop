<?php

require_once ROOT . 'app/models/categories.php';

const PEK_ROAD_TARIFF = 3;

function pekParcelPlaces(array $items, array $packages): ?array
{
    $places = [];
    $totalWeight = 0;
    foreach ($items as $item) {
        $key = $item['product_id'] . ':' . $item['variant_id'];
        $package = $packages[$key] ?? null;
        if (!is_array($package) || empty($package['packing_type']) || empty($package['measured_on'])) {
            return null;
        }

        $root = getCategoryRoot((int)$item['category_id']);
        if (!in_array($root['slug'] ?? null, ['equipment', 'spare_parts'], true)) {
            return null;
        }

        $measurements = [];
        foreach (['length' => 'length_mm', 'width' => 'width_mm', 'height' => 'height_mm', 'weight' => 'weight_g'] as $field => $measurement) {
            $value = $package[$measurement] ?? null;
            if (!is_int($value) || $value < 1) {
                return null;
            }
            // API округляет до сотых вверх. Проверяем ограничения по отправляемым параметрам.
            $measurements[$field] = (int)ceil($value / 10);
        }

        $quantity = $item['quantity'];
        $totalWeight += $measurements['weight'] * $quantity;
        ['length' => $length, 'width' => $width, 'height' => $height] = $measurements;
        if ($totalWeight > 1500 || max($length, $width, $height) > 200 || $length * $width * $height > 300000) {
            return null;
        }
        $place = array_map(static fn(int $measurement): float => $measurement / 100, $measurements);
        array_push($places, ...array_fill(0, $quantity, $place));
    }

    return $places ?: null;
}

function requestPekParcelQuote(array $items, string $city, string $address): ?array
{
    $login = defined('PEK_API_LOGIN') ? PEK_API_LOGIN : '';
    $key = defined('PEK_API_KEY') ? PEK_API_KEY : '';
    $warehouse = defined('PEK_SENDER_WAREHOUSE_ID') ? PEK_SENDER_WAREHOUSE_ID : '';
    if ($login === '' || $key === '' || $warehouse === '' || !defined('PEK_PARCEL_PACKAGES') || !function_exists('curl_init')) {
        return null;
    }

    $places = pekParcelPlaces($items, PEK_PARCEL_PACKAGES);
    if ($places === null) {
        return null;
    }

    $request = [
        'types' => [PEK_ROAD_TARIFF],
        'currencyCode' => '643',
        'senderWarehouseId' => $warehouse,
        'isPickUp' => false,
        'isDelivery' => true,
        'delivery' => ['address' => $city . ', ' . $address],
        'cargos' => $places,
    ];
    $curl = curl_init('https://kabinet.pecom.ru/api/v1/calculator/calculateprice/');
    curl_setopt_array($curl, [
        CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
        CURLOPT_USERNAME => $login,
        CURLOPT_PASSWORD => $key,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS => json_encode($request, JSON_UNESCAPED_UNICODE),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT => 5,
    ]);
    $body = curl_exec($curl);
    if (!is_string($body) || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) {
        return null;
    }

    $response = json_decode($body, true);
    return is_array($response) ? readPekParcelQuote($response) : null;
}

function readPekParcelQuote(array $response): ?array
{
    if (($response['hasError'] ?? null) !== false || !in_array($response['currencyCode'] ?? null, ['643', 643], true)) {
        return null;
    }

    $cost = null;
    foreach ((array)($response['transfers'] ?? []) as $tariff) {
        if (($tariff['type'] ?? null) !== PEK_ROAD_TARIFF || ($tariff['hasError'] ?? null) !== false) {
            continue;
        }
        $total = $tariff['costTotal'] ?? null;
        if (!is_numeric($total) || $total <= 0 || $total >= PHP_INT_MAX / 100) {
            return null;
        }
        foreach ((array)($tariff['services'] ?? []) as $service) {
            $deliveryCost = $service['cost'] ?? null;
            $name = $service['info'] ?? null;
            if (is_string($name) && str_starts_with($name, 'Доставка груза')
                && is_numeric($deliveryCost) && $deliveryCost > 0 && $deliveryCost <= $total) {
                $cost = (int)round($total * 100);
                break 2;
            }
        }
    }
    if ($cost === null || $cost === 0) {
        return null;
    }

    foreach ((array)($response['commonTerms'] ?? []) as $term) {
        if (($term['type'] ?? null) !== PEK_ROAD_TARIFF) {
            continue;
        }
        $minimums = [];
        $maximums = [];
        foreach ((array)($term['transportingWithDelivery'] ?? []) as $range) {
            if (!is_scalar($range) || !preg_match('/\A\s*([0-9]{1,3})(?:\s*[-–—]\s*([0-9]{1,3}))?\s*\z/u', (string)$range, $matches)) {
                return null;
            }
            $minimum = (int)$matches[1];
            $maximum = (int)($matches[2] ?? $matches[1]);
            if ($minimum > $maximum || $maximum === 0) {
                return null;
            }
            $minimums[] = $minimum;
            $maximums[] = $maximum;
        }
        if ($minimums !== []) {
            return ['cost_kopecks' => $cost, 'days_min' => min($minimums), 'days_max' => max($maximums)];
        }
    }

    return null;
}
