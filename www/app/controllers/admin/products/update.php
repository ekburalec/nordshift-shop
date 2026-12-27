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
$defectUploads = productDefectUploads($input['used_report']);
$errors = productFormErrors($input, $productId) + validateProductImages($uploads)
    + validateDefectPhotoUploads($defectUploads, $input['used_report']);
if ($errors !== []) {
    redirectProductForm($input, $errors, $productId);
}
try {
    saveProductWithImages(productDataForSave($input, $productId), $uploads, $input['remove_photos'], $productId, $defectUploads);
} catch (DomainException $exception) {
    if (!getProductById($productId)) {
        setFlash('error', 'Товар уже удалён.');
        redirectTo('admin/products');
    }
    redirectProductForm($input, ['product' => $exception->getMessage()], $productId);
} catch (Throwable $exception) {
    app_write_error_log('Products', $exception->getMessage(), __FILE__, __LINE__);
    redirectProductForm($input, ['photos' => 'Не удалось сохранить товар. Проверьте данные и повторите загрузку.'], $productId);
}
setFlash('success', 'Товар сохранён.');
setFlash('saved_product', (string)$productId);
redirectTo('admin/products');
