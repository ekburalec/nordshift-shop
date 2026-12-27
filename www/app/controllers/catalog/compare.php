<?php

require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/models/product_variants.php';
require_once ROOT . 'app/helpers/product-comparison.php';
require_once ROOT . 'app/helpers/product-purchase.php';
require_once ROOT . 'app/validators/ComparisonProductIdsValidator.php';

header('Cache-Control: no-store');

$ids = validateComparisonProductIds($_GET['ids'] ?? '');
$products = [];
$omittedIds = [];
$feedback = '';

if ($ids === null) {
    http_response_code(400);
    $feedback = 'Список сравнения повреждён. Откройте сравнение из каталога.';
} elseif ($ids !== []) {
    $products = getPublishedSnowmobilesForComparison($ids);
    $omittedIds = array_values(array_diff($ids, array_column($products, 'id')));
    if ($omittedIds !== []) {
        $feedback = 'Список сравнения изменился. Некоторые снегоходы больше недоступны.';
    }
}

foreach ($products as &$product) {
    $productId = (int)$product['id'];
    $variants = getProductVariants($productId);
    $stock = $variants === []
        ? (getProductStockAvailability($productId)['available_stock'] ?? null)
        : array_sum(array_column($variants, 'available_stock'));
    $product['price_label'] = $variants === []
        ? formatPrice((int)$product['price'])
        : 'от ' . formatPrice(productStartingPrice($variants));
    $product['stock_label'] = productStockLabel($stock);
}
unset($product);

renderTemplate('pages/catalog/compare.tpl', [
    'storefront' => true,
    'products' => $products,
    'rows' => buildProductComparisonRows($products),
    'omittedIds' => $omittedIds,
    'feedback' => $feedback,
]);
