<?php

require_once ROOT . 'app/validators/ProductReviewValidator.php';

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

$from = is_string($_POST['expected_status'] ?? null) ? trim($_POST['expected_status']) : '';
$to = is_string($_POST['status'] ?? null) ? trim($_POST['status']) : '';
if (validProductReviewStatusChange($from, $to) && updateProductReviewStatus($reviewId, $from, $to, currentUserId())) {
    setFlash('product_review_moderated', $to === 'published' ? 'Отзыв опубликован.' : 'Отзыв отклонён.');
    redirectTo('admin/reviews?status=' . $to);
}

setFlash('product_review_moderation_error', 'Не удалось изменить статус. Обновите список и проверьте отзыв.');
redirectTo('admin/reviews?status=');
