<?php

$products = getAllProducts();
$categoryPaths = array_column(getCategoryTree(), 'path', 'id');
foreach ($products as &$product) {
    $product['category_title'] = $categoryPaths[$product['category_id']] ?? $product['category_title'];
    $product['cover'] = getProductPhotoVariants((int)$product['id'], 'card')[0]['image'] ?? null;
}
unset($product);
renderTemplate('admin/pages/products/list.tpl', [
    'products' => $products,
    'success' => getFlash('success'),
    'error' => getFlash('error'),
    'savedProductId' => (int)getFlash('saved_product'),
]);
