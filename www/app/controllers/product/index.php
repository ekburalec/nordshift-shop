<?php

if (!isGet() || !isset($segments[1]) || isset($segments[2])) {
    abort404();
}
$slug = $segments[1];
require ROOT . 'app/controllers/product/view.php';
