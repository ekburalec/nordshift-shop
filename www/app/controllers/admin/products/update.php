<?php

if (isPostTooLarge()) {
    setFlash('error', 'Общий размер загрузки превышен. Выберите меньше файлов.');
    redirectTo('admin/products/' . $productId . '/edit');
}

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}
requireFound(getProductById($productId));
$input = productFormInput();
$uploads = productImageUploads($_FILES['photos'] ?? []);
$errors = productFormErrors($input, $productId) + validateProductImages($uploads);
if ($errors !== []) {
    redirectProductForm($input, $errors, $productId);
}
try {
    saveProductWithImages(productDataForSave($input, $productId), $uploads, $input['remove_photos'], $productId);
} catch (DomainException $exception) {
    if (!getProductById($productId)) {
        setFlash('error', 'Товар уже удалён.');
        redirectTo('admin/products');
    }
    redirectProductForm($input, ['inventory' => $exception->getMessage()], $productId);
} catch (Throwable $exception) {
    app_write_error_log('Products', $exception->getMessage(), __FILE__, __LINE__);
    redirectProductForm($input, ['photos' => 'Не удалось сохранить товар. Проверьте данные и повторите загрузку.'], $productId);
}
setFlash('success', 'Товар сохранён.');
setFlash('saved_product', (string)$productId);
redirectTo('admin/products');
