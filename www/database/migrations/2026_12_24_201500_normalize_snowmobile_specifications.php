<?php

return static function (PDO $pdo): void {
    $products = $pdo->query(
        "WITH RECURSIVE snowmobile_categories(id) AS (
            SELECT id FROM categories WHERE slug = 'snowmobiles' AND parent_id IS NULL
            UNION ALL
            SELECT c.id FROM categories c JOIN snowmobile_categories parent ON c.parent_id = parent.id
        )
        SELECT p.id, p.slug, p.specifications, p.collections FROM products p
        JOIN snowmobile_categories c ON c.id = p.category_id"
    )->fetchAll(PDO::FETCH_ASSOC);
    $update = $pdo->prepare(
        'UPDATE products SET specifications = :specifications, collections = :collections WHERE id = :id'
    );
    $classification = [
        'Кроссовер' => 'Кроссоверы', 'Спортивный' => 'Спортивные',
        'Утилитарный' => 'Утилитарные', 'Горный' => 'Горные', 'Туристический' => 'Туристические',
    ];
    $compoundColors = ['polaris' => 'Чёрный / красный', 'summit' => 'Чёрный / оранжевый'];
    $lengths = ['long' => 'Длинный', 'short' => 'Короткий', 'mini' => 'Мини'];
    $jsonFlags = JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE;

    foreach ($products as $product) {
        $specifications = json_decode($product['specifications'], true, flags: JSON_THROW_ON_ERROR);
        $collections = json_decode($product['collections'], true, flags: JSON_THROW_ON_ERROR);
        if (isset($specifications['Тип'])) {
            $oldType = $specifications['Тип'];
            $specifications['Классификация'] ??= $classification[$oldType] ?? $oldType;
            unset($specifications['Тип']);
        }
        if (isset($specifications['Год'])) {
            $specifications['Год выпуска'] ??= $specifications['Год'];
            unset($specifications['Год']);
        }
        if (mb_strtolower($specifications['Состояние'] ?? '') === 'новый') {
            $specifications['Состояние'] = 'Новый';
        }
        $stroke = $specifications['Тактность'] ?? null;
        if (in_array((string)$stroke, ['2', '4'], true)) {
            $specifications['Тактность'] = $stroke . '-тактный';
        }

        $slug = $product['slug'];
        if ($slug === 'polaris-650-switchback') {
            if (in_array($specifications['Тип техники'] ?? '', ['Кроссовер', 'Кроссоверы'], true)) {
                unset($specifications['Тип техники']);
            }
            if (($specifications['Двигатель'] ?? '') === '2 цилиндра') {
                $specifications['Двигатель'] = 'Polaris 650 Patriot';
            }
        }
        if (isset($compoundColors[$slug]) && ($specifications['Цвет техники'] ?? '') === $compoundColors[$slug]) {
            $specifications['Цвет техники'] = 'Чёрный';
        }

        $dimensions = $specifications['Габаритный тип'] ?? '';
        if ($dimensions === '' && in_array('large', $collections, true)) {
            $specifications['Габаритный тип'] = 'Большой';
        }
        if (($specifications['Длина техники'] ?? '') === '') {
            $length = in_array($dimensions, $lengths, true) ? $dimensions : '';
            foreach ($collections as $collection) {
                if ($length === '' && isset($lengths[$collection])) {
                    $length = $lengths[$collection];
                }
            }
            if ($length !== '') {
                $specifications['Длина техники'] = $length;
            }
        }
        $manualCollections = array_values(array_intersect($collections, ['hunting', 'fishing']));
        $update->execute([
            'id' => $product['id'],
            'specifications' => json_encode((object)$specifications, $jsonFlags),
            'collections' => json_encode($manualCollections, $jsonFlags),
        ]);
    }
};
