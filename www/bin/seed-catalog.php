<?php

// Populate the local catalog with products for checking filters.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('ROOT', dirname(__DIR__) . '/');
require ROOT . 'config/database.php';
require ROOT . 'app/core/db.php';
require ROOT . 'app/models/brands.php';
require ROOT . 'app/models/categories.php';
require ROOT . 'app/models/products.php';

$categories = array_column(getCategoryTree(), 'id', 'slug');
$products = require ROOT . 'database/seeds/demo-catalog.php';
$productDetails = require ROOT . 'database/seeds/catalog-product-details.php';
$db = getDB();
$db->beginTransaction();

try {
    $brands = array_column(getBrands(), 'id', 'slug');
    $brandId = $brands[UNSPECIFIED_BRAND_SLUG]
        ?? createBrand(['title' => 'Не указан', 'slug' => UNSPECIFIED_BRAND_SLUG]);
    $existing = array_column(getAllProducts(), 'id', 'slug');
    $added = 0;

    foreach ($products as $product) {
        if (isset($existing[$product['slug']])) {
            continue;
        }

        $categoryId = $categories[$product['category']] ?? throw new RuntimeException(
            'Категория не найдена: ' . $product['category']
        );
        $details = $productDetails[$product['slug']] ?? [];
        $description = 'Демонстрационная карточка для проверки фильтров каталога.';
        if (isset($details['description'])) {
            $description .= "\n\n" . $details['description'];
        }
        $specifications = $product['specifications'] + ($details['specifications'] ?? []);
        createProduct([
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'title' => $product['title'] . ' (демо)',
            'slug' => $product['slug'],
            'price' => $product['price'],
            'description' => $description,
            'specifications' => json_encode($specifications, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'status' => 'published',
            'stock' => 0,
        ]);
        $added++;
    }

    $db->commit();
    echo "Добавлено демотоваров: {$added}.\n";
} catch (Throwable $error) {
    $db->rollBack();
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
