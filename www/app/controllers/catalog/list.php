<?php
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/services/product-images.php';
require_once ROOT . 'app/helpers/catalog-collections.php';
$category = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : '';
$brand = is_string($_GET['brand'] ?? null) ? trim($_GET['brand']) : '';
$collection = is_string($_GET['collection'] ?? null) ? trim($_GET['collection']) : '';
$collections = getSnowmobileCollections();
if ($collection !== '' && $category === '') $category = 'snowmobiles';
$categories = getCategoryTree();
$catalogNavigation = $categories;
$selectedCategory = array_column($categories, null, 'slug')[$category] ?? null;
if ($selectedCategory && $selectedCategory['root_slug'] !== 'snowmobiles') $collection = '';
$brands = getBrands();
$products = getPublishedProducts($category, $brand, $collection);
foreach ($products as &$product) {
    $product['photos'] = getProductPhotoVariants((int)$product['id'], 'card');
    $product['isIllustration'] = $product['photos'] === [];
    if ($product['isIllustration']) {
        $assetName = ['snowmobiles' => 'snowmobile', 'equipment' => 'helmet', 'spare_parts' => 'belt'][$product['root_slug']] ?? null;
        if ($assetName !== null) {
            foreach (['', '-detail-1', '-detail-2'] as $suffix) {
                $src = asset('assets/img/' . $assetName . $suffix . '.svg');
                $product['photos'][] = ['image' => ['src' => $src, 'srcset' => $src . ' 400w', 'width' => 400, 'height' => 400]];
            }
        }
    }
}
unset($product);
$title = $selectedCategory['path'] ?? 'Каталог';
$brandTitle = array_column($brands, 'title', 'slug')[$brand] ?? '';
$collectionTitle = $collections[$collection] ?? '';
renderTemplate('pages/catalog/list.tpl', compact('categories','brands','category','brand','products','title','brandTitle','collections','collection','collectionTitle','catalogNavigation') + ['storefront'=>true]);
