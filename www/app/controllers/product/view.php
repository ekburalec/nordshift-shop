<?php

require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/services/product-images.php';
require_once ROOT . 'app/helpers/part-compatibility.php';
require_once ROOT . 'app/helpers/product-purchase.php';
require_once ROOT . 'app/validators/ProductVariantValidator.php';

$product = getProductBySlug($slug);
if (!$product || $product['status'] !== 'published') {
    abort404();
}
$photos = getProductPhotoVariants((int)$product['id'], 'full');
$variants = getProductVariants((int)$product['id']);
$availableStock = $variants === [] ? getProductStockAvailability((int)$product['id'])['available_stock'] : null;
$startingPrice = $variants === [] ? (int)$product['price'] : productStartingPrice($variants);
$specifications = json_decode($product['specifications'], true) ?: [];
$compatibleVehicles = parsePartCompatibility($specifications[PART_COMPATIBILITY_FIELD] ?? '') ?? [];
unset($specifications[PART_COMPATIBILITY_FIELD]);
$catalogNavigation = getCategoryTree();
$categoryPath = [];
$byId = array_column($catalogNavigation, null, 'id');
for ($node = $byId[$product['category_id']] ?? null; $node; $node = $byId[$node['parent_id']] ?? null) {
    array_unshift($categoryPath, $node);
}
$brandCatalogUrl = $product['brand_slug'] === UNSPECIFIED_BRAND_SLUG ? null : HOST . 'catalog?' . http_build_query([
    'category' => $product['category_slug'],
    'brand' => $product['brand_slug'],
]);
$sizeChart = ($categoryPath[0]['slug'] ?? '') === 'equipment' ? parseProductSizeChart($product['size_chart']) : [];
$canCompare = ($categoryPath[0]['slug'] ?? '') === 'snowmobiles';
$riderReviews = require ROOT . 'config/rider-reviews.php';
$productReviews = array_filter($riderReviews, static fn(array $review): bool => ($review['productSlug'] ?? '') === $slug);
renderTemplate('pages/catalog/product.tpl', compact(
    'product', 'photos', 'specifications', 'catalogNavigation', 'categoryPath', 'brandCatalogUrl', 'compatibleVehicles',
    'variants', 'availableStock', 'startingPrice', 'sizeChart', 'canCompare', 'productReviews'
) + ['storefront' => true]);
