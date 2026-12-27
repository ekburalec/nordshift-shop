<?php

require_once ROOT . 'app/helpers/catalog-results.php';

$statusLabels = productReviewStatusLabels();
$status = is_string($_GET['status'] ?? null) ? $_GET['status'] : 'pending';
if ($status !== '' && !isset($statusLabels[$status])) {
    $status = 'pending';
}
$pageSize = 20;
$pageCount = max(1, (int)ceil(countReviewsForModeration($status) / $pageSize));
$page = catalogPageSelection($_GET['page'] ?? null, $pageCount);

renderTemplate('admin/pages/reviews/list.tpl', [
    'pageTitle' => 'Отзывы о товарах — ' . APP_NAME,
    'reviews' => getReviewsForModeration($status, $pageSize, ($page - 1) * $pageSize),
    'statusLabels' => $statusLabels,
    'status' => $status,
    'page' => $page,
    'pageCount' => $pageCount,
    'success' => getFlash('product_review_moderated'),
    'error' => getFlash('product_review_moderation_error'),
]);
