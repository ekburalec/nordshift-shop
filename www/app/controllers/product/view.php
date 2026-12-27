<?php

require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/services/product-images.php';
require_once ROOT . 'app/helpers/part-compatibility.php';
require_once ROOT . 'app/helpers/product-purchase.php';
require_once ROOT . 'app/validators/ProductVariantValidator.php';
require_once ROOT . 'app/validators/ProductReviewValidator.php';
require_once ROOT . 'app/models/product_reviews.php';
require_once ROOT . 'app/helpers/product-review-display.php';
require_once ROOT . 'app/helpers/catalog-results.php';
require_once ROOT . 'app/helpers/used-snowmobile-report.php';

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
$editorialReviews = array_filter($riderReviews, static fn(array $review): bool => ($review['productSlug'] ?? '') === $slug);
$productId = (int)$product['id'];
$showUsedReport = isUsedSnowmobile($categoryPath[0]['slug'] ?? '', $specifications);
$usedReport = $showUsedReport ? getUsedSnowmobileReport($productId) : [];
$defectPhotos = ($usedReport['defects_status'] ?? '') === 'found' ? getDefectPhotoVariants($productId, 'full') : [];
$reviewSummary = getProductReviewSummary($productId);
$reviewPageSize = 10;
$reviewPageCount = max(1, (int)ceil($reviewSummary['review_count'] / $reviewPageSize));
$reviewPage = catalogPageSelection($_GET['review_page'] ?? null, $reviewPageCount);
$productReviews = getPublishedProductReviews($productId, $reviewPageSize, ($reviewPage - 1) * $reviewPageSize);
$reviewStatus = null;
$reviewFeedback = [];
$reviewMessage = null;
$canReview = false;
if (isCustomer()) {
    header('Cache-Control: private, no-store');
    $reviewStatus = getCustomerProductReviewStatus($productId, currentUserId());
    $canReview = $reviewStatus === null && customerCompletedProductOrder($productId, currentUserId());
    $feedbackKey = 'product_review_' . $productId;
    $reviewFeedback = $_SESSION[$feedbackKey] ?? [];
    unset($_SESSION[$feedbackKey]);
    $reviewMessage = getFlash($feedbackKey);
}
$showReviews = ($_GET['reviews'] ?? null) === '1';
renderTemplate('pages/catalog/product.tpl', compact(
    'product', 'photos', 'specifications', 'catalogNavigation', 'categoryPath', 'brandCatalogUrl', 'compatibleVehicles',
    'variants', 'availableStock', 'startingPrice', 'sizeChart', 'canCompare', 'showUsedReport', 'usedReport', 'defectPhotos',
    'productReviews', 'editorialReviews', 'reviewSummary', 'reviewPage', 'reviewPageCount',
    'reviewStatus', 'reviewFeedback', 'reviewMessage', 'canReview', 'showReviews'
) + ['storefront' => true]);
