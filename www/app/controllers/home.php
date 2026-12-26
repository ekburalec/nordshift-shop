<?php
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/helpers/catalog-collections.php';
require_once ROOT . 'app/services/home-video-reviews.php';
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
$videoSelection = require ROOT . 'config/video-reviews.php';
$videoReviews = prepareHomeVideoReviews($videoSelection);
renderTemplate('pages/home.tpl', [
    'storefront' => true, 'categories' => $homeCategories, 'railBrands' => $railBrands,
    'catalogNavigation' => $catalogNavigation,
    'collections' => getSnowmobileCollections(),
    'riderReviews' => $riderReviews,
    'videoReviews' => $videoReviews,
    'hasPublishedVideoReviews' => array_filter(array_column($videoReviews, 'url')) !== [],
    'categoryImages' => ['snowmobiles'=>'snowmobile.svg','helmets'=>'helmet.svg','suits'=>'suit.svg','boots'=>'boots.svg','spare_parts'=>'belt.svg','accessories'=>'box.svg'],
]);
