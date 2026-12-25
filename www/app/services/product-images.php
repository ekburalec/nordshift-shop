<?php

require_once ROOT . 'app/models/product_images.php';
require_once ROOT . 'app/models/product_variants.php';
require_once ROOT . 'app/services/images.php';
require_once ROOT . 'app/validators/ImageValidator.php';

function productImageUploads(array $files): array
{
    $uploads = [];
    $names = $files['name'] ?? [];
    if (!is_array($names)) {
        return [['error' => UPLOAD_ERR_PARTIAL]];
    }
    foreach ($names as $index => $name) {
        $upload = [];
        foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $field) {
            $upload[$field] = $files[$field][$index] ?? null;
        }
        if (!isImageUploadEmpty($upload)) {
            $uploads[] = $upload;
        }
    }
    return $uploads;
}

function validateProductImages(array $uploads): array
{
    if (count($uploads) > 10) {
        return ['photos' => 'Выберите до 10 фотографий за одну загрузку.'];
    }
    foreach ($uploads as $upload) {
        $errors = validateImageUpload($upload, 'product_photo');
        if ($errors !== []) {
            return ['photos' => $errors['file']];
        }
    }
    return [];
}

function saveProductWithImages(array $data, array $uploads, array $removed, int $productId = 0): int
{
    $variants = $data['variants'] ?? null;
    unset($data['variants']);
    $newFiles = [];
    $pdo = getDB();
    try {
        foreach ($uploads as $upload) {
            $fileId = storeUploadedImage($upload, 'product_photo', currentUserId());
            if ($fileId === 0) {
                throw new RuntimeException('Product image upload failed');
            }
            $newFiles[] = $fileId;
        }
        $pdo->beginTransaction();
        if ($productId === 0) {
            $productId = createProduct($data);
        } else {
            updateProduct($productId, $data);
        }
        if ($variants !== null) {
            saveProductVariants($productId, $variants);
        }
        foreach ($removed as $imageId) {
            if (is_string($imageId) && ctype_digit($imageId)) {
                removeProductImage($productId, (int)$imageId);
            }
        }
        foreach ($newFiles as $fileId) {
            addProductImage($productId, $fileId);
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        foreach ($newFiles as $fileId) {
            deleteStoredImage($fileId);
        }
        throw $exception;
    }
    return $productId;
}

function getProductPhotoVariants(int $productId, string $variant): array
{
    $photos = [];
    foreach (getProductImages($productId) as $row) {
        $image = getImageVariant($row['variants'], $variant);
        if ($image !== null) {
            $photos[] = ['id' => (int)$row['id'], 'image' => $image];
        }
    }
    return $photos;
}
