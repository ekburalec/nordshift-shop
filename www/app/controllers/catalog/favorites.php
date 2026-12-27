<?php

require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/validators/FavoriteProductIdsValidator.php';

$ids = validateFavoriteProductIds($_GET['ids'] ?? '');
if ($ids === null) {
    jsonResponse(['error' => 'Некорректный список товаров.'], 400);
}

header('Cache-Control: no-store');
$products = [];
foreach (getPublishedProductsForFavorites($ids) as $product) {
    $products[] = [
        'id' => (string)$product['id'],
        'title' => $product['title'],
        'url' => HOST . 'product/' . rawurlencode($product['slug']),
    ];
}
jsonResponse(['products' => $products]);
