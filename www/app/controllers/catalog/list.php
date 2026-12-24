<?php
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/services/product-images.php';
require_once ROOT . 'app/helpers/catalog-collections.php';
require_once ROOT . 'app/helpers/catalog-filters.php';
$category = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : '';
$collection = is_string($_GET['collection'] ?? null) ? trim($_GET['collection']) : '';
$collections = getSnowmobileCollections();
if ($collection !== '' && $category === '') $category = 'snowmobiles';
$categories = getCategoryTree();
$catalogNavigation = $categories;
$selectedCategory = array_column($categories, null, 'slug')[$category] ?? null;
if ($selectedCategory && $selectedCategory['root_slug'] !== 'snowmobiles') $collection = '';
$brands = getBrands();
$brandNames = array_column($brands, 'title', 'slug');
$definitions = catalogFilterDefinitions($selectedCategory['root_slug'] ?? '');
$selection = catalogFilterSelection($definitions, $_GET);
$categoryLinks = [];
$selectedCategoryId = $selectedCategory['id'] ?? null;
$categoryLinksTitle = $selectedCategoryId === null ? 'Разделы' : 'Подкатегории';
foreach ($categories as $node) {
    if ($node['parent_id'] !== $selectedCategoryId) {
        continue;
    }
    $query = ['category' => $node['slug']];
    if ($node['root_slug'] === 'snowmobiles' && $collection !== '') {
        $query['collection'] = $collection;
    }
    if (!empty($selection['brand'])) {
        $query['brand'] = $selection['brand'];
    }
    $categoryLinks[] = ['title' => $node['title'], 'url' => HOST . 'catalog?' . http_build_query($query)];
}
[$products, $filterGroups] = applyCatalogFilters(
    getPublishedProducts($category, '', $collection), $definitions, $selection, $brandNames, $categories
);
foreach ($products as &$product) {
    $product['photos'] = getProductPhotoVariants((int)$product['id'], 'card');
    $product['isIllustration'] = $product['photos'] === [];
    if ($product['isIllustration']) {
        $assetName = match ($product['category_slug']) {
            'suits' => 'suit',
            'boots' => 'boots',
            'gloves' => 'gloves',
            'engine' => 'oil',
            'accessories' => 'box',
            default => ['snowmobiles' => 'snowmobile', 'equipment' => 'helmet', 'spare_parts' => 'belt'][$product['root_slug']] ?? null,
        };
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
$brandTitle = implode(', ', array_intersect_key($brandNames, array_flip($selection['brand'] ?? [])));
$collectionTitle = $collections[$collection] ?? '';
$context = array_filter(['category' => $category, 'collection' => $collection],
    static fn(string $value): bool => $value !== '');
$resetUrl = HOST . 'catalog' . ($context === [] ? '' : '?' . http_build_query($context));
$additionalFilters = array_intersect_key($filterGroups, array_flip(['cooling', 'psm', 'mileage']));
$filterGroups = array_diff_key($filterGroups, $additionalFilters);
renderTemplate('pages/catalog/list.tpl', compact(
    'category', 'products', 'title', 'brandTitle', 'collection', 'collectionTitle',
    'catalogNavigation', 'categoryLinks', 'categoryLinksTitle', 'filterGroups', 'additionalFilters',
    'brandNames', 'selection', 'resetUrl'
) + ['storefront' => true]);
