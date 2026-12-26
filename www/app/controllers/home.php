<?php
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/helpers/catalog-collections.php';
$brands = array_column(getBrands(), 'title', 'slug');
$railBrands = [];
$catalogNavigation = getCategoryTree();
$tiles = array_column($catalogNavigation, null, 'slug');
$homeCategories = [];
foreach (['snowmobiles','helmets','suits','boots','spare_parts','accessories'] as $slug) {
    if (isset($tiles[$slug])) $homeCategories[] = $tiles[$slug];
}
foreach (snowmobileRailBrandSlugs() as $slug) {
    if (isset($brands[$slug])) $railBrands[$slug] = $slug === 'rm' ? 'RM' : $brands[$slug];
}
$riderReviews = require ROOT . 'config/rider-reviews.php';
renderTemplate('pages/home.tpl', [
    'storefront' => true, 'categories' => $homeCategories, 'railBrands' => $railBrands,
    'catalogNavigation' => $catalogNavigation,
    'collections' => getSnowmobileCollections(),
    'riderReviews' => $riderReviews,
    'categoryImages' => ['snowmobiles'=>'snowmobile.svg','helmets'=>'helmet.svg','suits'=>'suit.svg','boots'=>'boots.svg','spare_parts'=>'belt.svg','accessories'=>'box.svg'],
]);
