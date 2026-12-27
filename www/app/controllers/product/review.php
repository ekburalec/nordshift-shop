<?php

requireCustomer();
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/models/product_reviews.php';
require_once ROOT . 'app/validators/ProductReviewValidator.php';

$product = getProductBySlug($slug);
if (!$product || $product['status'] !== 'published') {
    abort404();
}

$productId = (int)$product['id'];
$customerId = currentUserId();
$feedbackKey = 'product_review_' . $productId;
$returnPath = 'product/' . $product['slug'] . '?reviews=1#reviews-panel';
if (!customerCompletedProductOrder($productId, $customerId)) {
    setFlash($feedbackKey, 'Отзыв можно оставить после получения своего заказа с этим товаром.');
    redirectTo($returnPath);
}

$input = productReviewInput($_POST, is_string($_POST['body'] ?? null) ? postText('body') : '');
$errors = validateProductReview($input);
if ($errors !== []) {
    $input['body'] = mb_check_encoding($input['body'], 'UTF-8')
        ? mb_substr(str_replace("\0", '', $input['body']), 0, PRODUCT_REVIEW_BODY_LIMIT)
        : '';
    $_SESSION[$feedbackKey] = ['input' => $input, 'errors' => $errors];
    redirectTo($returnPath);
}

if (!insertProductReview($productId, $customerId, (int)$input['rating'], $input['body'])) {
    setFlash($feedbackKey, 'Вы уже оставили отзыв об этом товаре или товар снят с публикации.');
}
redirectTo($returnPath);
