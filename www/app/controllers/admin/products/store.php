<?php

if (isPostTooLarge()) {
    setFlash('error', 'Общий размер загрузки превышен. Выберите меньше файлов.');
    redirectTo('admin/products/create');
}

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}
$input = productFormInput();
$uploads = productImageUploads($_FILES['photos'] ?? []);
$errors = productFormErrors($input) + validateProductImages($uploads);
if ($errors !== []) {
    redirectProductForm($input, $errors);
}
try {
    $productId = saveProductWithImages(productDataForSave($input), $uploads, []);
} catch (Throwable $exception) {
    app_write_error_log('Products', $exception->getMessage(), __FILE__, __LINE__);
    redirectProductForm($input, ['photos' => 'Не удалось сохранить товар. Проверьте данные и повторите загрузку.']);
}
setFlash('success', 'Товар создан.');
setFlash('saved_product', (string)$productId);
redirectTo('admin/products');
