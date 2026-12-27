<?php

require_once ROOT . 'app/models/product_images.php';
require_once ROOT . 'app/models/product_variants.php';
require_once ROOT . 'app/services/images.php';
require_once ROOT . 'app/validators/ImageValidator.php';
require_once ROOT . 'app/helpers/product-purchase.php';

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
            // SQLite уже удерживает блокировку записи до проверки резерва и сохранения вариантов.
            assertProductStockCoversReservations($productId, $variants);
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

function assertProductStockCoversReservations(int $productId, ?array $variants): void
{
    $stock = getProductStockAvailability($productId);
    if ($stock['reserved_stock'] > 0
        && ($stock['physical_stock'] === null || $stock['physical_stock'] < $stock['reserved_stock'])) {
        throw new DomainException('Физический остаток товара должен быть не меньше резерва (' . $stock['reserved_stock'] . ' шт.).');
    }
    if ($variants === null) {
        return;
    }

    $submitted = [];
    foreach ($variants as $variant) {
        $submitted[productVariantKey($variant)] = (int)$variant['stock'];
    }
    foreach (getProductVariants($productId) as $variant) {
        if ($variant['reserved_stock'] === 0) {
            continue;
        }
        $quantity = $submitted[productVariantKey($variant)] ?? null;
        $label = productVariantLabel($variant);
        if ($quantity === null) {
            throw new DomainException('Вариант «' . $label . '» нельзя удалить или переименовать, пока на него есть резерв.');
        }
        if ($quantity < $variant['reserved_stock']) {
            throw new DomainException('Физический остаток варианта «' . $label . '» должен быть не меньше резерва (' . $variant['reserved_stock'] . ' шт.).');
        }
    }
}

function getProductPhotoVariants(int $productId, string $variant): array
{
    $photos = [];
    foreach (getProductImages($productId) as $row) {
        $image = getImageVariant($row['variants'], $variant);
        if ($image !== null) {
            $photos[] = [
                'id' => (int)$row['id'],
                'image' => $image,
                'generated' => preg_match('/-generated-angle-[234]\.webp$/D', $row['original_name']) === 1,
            ];
        }
    }
    return $photos;
}
