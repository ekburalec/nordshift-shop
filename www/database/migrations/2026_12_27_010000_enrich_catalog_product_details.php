<?php

return function (PDO $pdo): void {
    $details = require __DIR__ . '/../seeds/catalog-product-details.php';
    $find = $pdo->prepare('SELECT description, specifications FROM products WHERE slug = :slug');
    $update = $pdo->prepare(
        'UPDATE products SET description = :description, specifications = :specifications,
            updated_at = datetime(\'now\') WHERE slug = :slug'
    );

    $sourceDescriptions = [
        'Демонстрационный товар из прототипа NORDSHIFT. Цена и характеристики приведены для проверки каталога.',
        'Демонстрационная карточка NORDSHIFT. Цена и характеристики условные.',
        'Демонстрационная карточка для проверки фильтров каталога.',
    ];

    foreach ($details as $slug => $content) {
        $find->execute(['slug' => $slug]);
        $product = $find->fetch(PDO::FETCH_ASSOC);
        if (!$product) {
            continue;
        }

        $description = trim($product['description']);
        $firstLine = rtrim(explode("\n", $description, 2)[0], "\r");
        $isSeedDescription = in_array($firstLine, $sourceDescriptions, true);
        $isSwitchbackDescription = $slug === 'polaris-650-switchback'
            && $description === 'Polaris 650 Switchback — снегоход-кроссовер для укатанных трасс и выездов на рыхлый снег';
        if (!$isSeedDescription && !$isSwitchbackDescription && $description !== '') {
            continue;
        }

        $currentSpecifications = json_decode($product['specifications'], true, 512, JSON_THROW_ON_ERROR);
        $specifications = $currentSpecifications + ($content['specifications'] ?? []);
        $updatedDescription = $description;
        if (!str_contains($description, $content['description'])) {
            $updatedDescription = $description === '' ? $content['description'] : $description . "\n\n" . $content['description'];
        }
        if ($updatedDescription === $description && $specifications === $currentSpecifications) {
            continue;
        }

        $update->execute([
            'slug' => $slug,
            'description' => $updatedDescription,
            'specifications' => json_encode($specifications, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
    }
};
