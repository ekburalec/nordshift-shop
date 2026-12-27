<?php

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

try {
    if (deleteProduct($productId)) {
        setFlash('success', 'Товар удалён.');
    } elseif (getProductById($productId)) {
        setFlash('error', 'Товар связан с резервом, действующим предзаказом или возвратом в остаток. Его можно снять с публикации.');
    } else {
        setFlash('error', 'Товар уже удалён.');
    }
} catch (PDOException $exception) {
    app_write_error_log('Products', $exception->getMessage(), __FILE__, __LINE__);
    setFlash('error', 'Не удалось удалить товар. Повторите попытку.');
}

redirectTo('admin/products');
