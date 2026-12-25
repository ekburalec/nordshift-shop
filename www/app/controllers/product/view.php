<?php

require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/services/product-images.php';
require_once ROOT . 'app/helpers/part-compatibility.php';

$product = getProductBySlug($slug);
if (!$product || $product['status'] !== 'published') {
    abort404();
}
$photos = getProductPhotoVariants((int)$product['id'], 'full');
$specifications = json_decode($product['specifications'], true) ?: [];
$compatibleVehicles = parsePartCompatibility($specifications[PART_COMPATIBILITY_FIELD] ?? '') ?? [];
unset($specifications[PART_COMPATIBILITY_FIELD]);
$catalogNavigation = getCategoryTree();
$categoryPath = [];
$byId = array_column($catalogNavigation, null, 'id');
for ($node = $byId[$product['category_id']] ?? null; $node; $node = $byId[$node['parent_id']] ?? null) {
    array_unshift($categoryPath, $node);
}
$brandCatalogUrl = HOST . 'catalog?' . http_build_query([
    'category' => $product['category_slug'],
    'brand' => $product['brand_slug'],
]);
renderTemplate('pages/catalog/product.tpl', compact(
    'product', 'photos', 'specifications', 'catalogNavigation', 'categoryPath', 'brandCatalogUrl', 'compatibleVehicles'
) + ['storefront' => true]);
