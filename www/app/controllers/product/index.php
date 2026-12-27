<?php

if (!isset($segments[1])) {
    abort404();
}
$slug = $segments[1];
if (isGet() && !isset($segments[2])) {
    require ROOT . 'app/controllers/product/view.php';
    return;
}
if (isPost() && ($segments[2] ?? '') === 'review' && !isset($segments[3])) {
    require ROOT . 'app/controllers/product/review.php';
    return;
}
abort404();
