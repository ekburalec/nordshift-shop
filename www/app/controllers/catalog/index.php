<?php
if (!isGet() || isset($segments[2])) {
    abort404();
}

if (($segments[1] ?? '') === 'favorites') {
    require ROOT . 'app/controllers/catalog/favorites.php';
    return;
}

if (isset($segments[1])) {
    abort404();
}
require ROOT . 'app/controllers/catalog/list.php';
