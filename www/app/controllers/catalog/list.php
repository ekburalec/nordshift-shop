<?php
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/services/product-images.php';
require_once ROOT . 'app/helpers/catalog-collections.php';
require_once ROOT . 'app/helpers/catalog-filters.php';
require_once ROOT . 'app/helpers/part-compatibility.php';
require_once ROOT . 'app/helpers/catalog-search.php';
require_once ROOT . 'app/helpers/catalog-results.php';
require_once ROOT . 'app/helpers/product-purchase.php';
$category = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : '';
$searchQuery = catalogSearchQuery($_GET['q'] ?? null);
$collections = getSnowmobileCollections();
$legacyCollection = $_GET['collection'] ?? null;
if ($category === '' && is_string($legacyCollection) && $legacyCollection !== '') {
    $category = 'snowmobiles';
}
$categories = getCategoryTree();
$catalogNavigation = $categories;
$selectedCategory = array_column($categories, null, 'slug')[$category] ?? null;
$categoriesById = array_column($categories, null, 'id');
$categoryAncestors = [];
for ($node = $categoriesById[$selectedCategory['parent_id'] ?? 0] ?? null;
    $node;
    $node = $categoriesById[$node['parent_id']] ?? null) {
    array_unshift($categoryAncestors, $node);
}
$section = $selectedCategory['root_slug'] ?? '';
$definitions = catalogFilterDefinitions($section);
$selection = catalogFilterSelection($definitions, $_GET);
if (isset($selection['brand'])) {
    $selection['brand'] = array_values(array_diff($selection['brand'], ['nordshift', 'nord-shift', UNSPECIFIED_BRAND_SLUG]));
    if ($selection['brand'] === []) {
        unset($selection['brand']);
    }
}
$catalogProducts = searchCatalogProducts(getPublishedProducts($category), $searchQuery);
$vehicleFilters = [];
$vehicleSelection = [];
$compatibleVehicles = [];
if ($section === 'spare_parts') {
    $vehicleFilters = partCompatibilityFields();
    $vehicleSelection = partCompatibilitySelection($_GET);
    [$catalogProducts, $compatibleVehicles] = filterPartsByVehicle($catalogProducts, $vehicleSelection);
}
$brandNames = array_column(getBrands(), 'title', 'slug');
$brandSlugs = array_column($catalogProducts, 'brand_slug');
if ($section === 'snowmobiles') {
    $brandSlugs = array_merge(snowmobileRailBrandSlugs(), $brandSlugs);
}
$brandOptions = array_intersect_key(array_flip($brandSlugs), $brandNames);
unset($brandOptions['nordshift'], $brandOptions['nord-shift'], $brandOptions[UNSPECIFIED_BRAND_SLUG]);
$filterLabels = ['brand' => $brandNames, 'collection' => $collections];
[$products, $filterGroups] = applyCatalogFilters(
    $catalogProducts, $definitions, $selection, array_keys($brandOptions)
);
$sort = catalogSortSelection($_GET['sort'] ?? null);
$sortOptions = CATALOG_SORT_OPTIONS;
$resultCount = count($products);
$pageCount = max(1, (int)ceil($resultCount / CATALOG_PAGE_SIZE));
$page = catalogPageSelection($_GET['page'] ?? null, $pageCount);
$products = array_slice(sortCatalogProducts($products, $sort), ($page - 1) * CATALOG_PAGE_SIZE, CATALOG_PAGE_SIZE);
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
$collectionTitle = implode(', ', array_intersect_key($collections, array_flip($selection['collection'] ?? [])));
$context = array_filter(['category' => $category],
    static fn(string $value): bool => $value !== '');
$filterQuery = catalogFilterQuery($definitions, $selection) + $vehicleSelection;
$sortQuery = $sort === 'default' ? [] : ['sort' => $sort];
$searchContext = $context + $filterQuery + $sortQuery;
if ($searchQuery !== '') {
    $context['q'] = $searchQuery;
}
$resetQuery = $context + $sortQuery;
$resetUrl = HOST . 'catalog' . ($resetQuery === [] ? '' : '?' . http_build_query($resetQuery));
$sortContext = $context + $filterQuery;
$pageUrls = [];
if ($pageCount > 1) {
    for ($number = 1; $number <= $pageCount; $number++) {
        $params = $sortContext + $sortQuery + ($number === 1 ? [] : ['page' => $number]);
        $pageUrls[$number] = HOST . 'catalog' . ($params === [] ? '' : '?' . http_build_query($params)) . '#catalog-results';
    }
}
$filterGroups = array_filter($filterGroups, static fn(array $group): bool =>
    $group['selected'] !== [] || $group['options'] !== [] || $group['bounds'] !== []
);
$additionalFilters = array_intersect_key($filterGroups, array_flip(['cooling', 'psm', 'mileage']));
$filterGroups = array_diff_key($filterGroups, $additionalFilters);
renderTemplate('pages/catalog/list.tpl', compact(
    'category', 'products', 'title', 'brandTitle', 'collectionTitle',
    'catalogNavigation', 'categoryAncestors', 'selectedCategory', 'filterGroups', 'additionalFilters', 'filterLabels', 'selection', 'resetUrl',
    'vehicleFilters', 'vehicleSelection', 'compatibleVehicles', 'searchQuery', 'searchContext',
    'sort', 'sortOptions', 'sortContext', 'sortQuery', 'resultCount', 'page', 'pageUrls'
) + ['storefront' => true]);
