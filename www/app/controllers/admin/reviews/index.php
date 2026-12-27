<?php

requireAdmin();
header('Cache-Control: private, no-store');

require_once ROOT . 'app/models/product_reviews.php';
require_once ROOT . 'app/helpers/product-review-display.php';

if (isGet() && !isset($segments[2])) {
    require ROOT . 'app/controllers/admin/reviews/list.php';
    return;
}
if (isPost() && ($segments[3] ?? '') === 'status' && !isset($segments[4])) {
    $reviewId = requireNumericId($segments[2]);
    require ROOT . 'app/controllers/admin/reviews/status.php';
    return;
}
abort404();
