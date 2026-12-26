<?php
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/helpers/catalog-collections.php';
require_once ROOT . 'app/services/home-video-reviews.php';
require_once ROOT . 'app/services/test-drive.php';
require_once ROOT . 'app/services/newsletter.php';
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
$testDrive = testDriveSettings();
$testDriveForm = $_SESSION['test_drive_form'] ?? [];
unset($_SESSION['test_drive_form']);
$newsletter = newsletterSettings();
$newsletterForm = $_SESSION['newsletter_form'] ?? [];
unset($_SESSION['newsletter_form']);
renderTemplate('pages/home.tpl', [
    'storefront' => true, 'categories' => $homeCategories, 'railBrands' => $railBrands,
    'catalogNavigation' => $catalogNavigation,
    'collections' => getSnowmobileCollections(),
    'riderReviews' => $riderReviews,
    'videoReviews' => $videoReviews,
    'hasPublishedVideoReviews' => array_filter(array_column($videoReviews, 'url')) !== [],
    'testDrive' => $testDrive,
    'testDriveInput' => $testDriveForm['input'] ?? [],
    'testDriveErrors' => $testDriveForm['errors'] ?? [],
    'testDriveKey' => $testDrive === null ? '' : ($testDriveForm['key'] ?? bin2hex(random_bytes(32))),
    'testDriveSuccess' => getFlash('test_drive_success'),
    'newsletter' => $newsletter,
    'newsletterTopics' => NEWSLETTER_TOPICS,
    'newsletterInput' => $newsletterForm['input'] ?? ['topics' => array_keys(NEWSLETTER_TOPICS)],
    'newsletterErrors' => $newsletterForm['errors'] ?? [],
    'newsletterSuccess' => getFlash('newsletter_success'),
    'categoryImages' => [
        'snowmobiles' => 'catalog/snowmobile.webp',
        'helmets' => 'catalog/helmet.webp',
        'suits' => 'catalog/suit.webp',
        'boots' => 'catalog/boots.webp',
        'spare_parts' => 'catalog/belt.webp',
        'accessories' => 'catalog/cargo-case.webp',
    ],
]);
