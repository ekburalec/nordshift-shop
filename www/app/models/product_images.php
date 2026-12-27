<?php

function getProductImages(int $productId): array
{
    $stmt = getDB()->prepare(
        'SELECT product_images.id, product_images.file_id, product_images.position, files.variants, files.original_name
         FROM product_images JOIN files ON files.id = product_images.file_id
         WHERE product_id = :id ORDER BY position, product_images.id'
    );
    $stmt->execute([':id' => $productId]);
    return $stmt->fetchAll();
}

function addProductImage(int $productId, int $fileId): void
{
    $stmt = getDB()->prepare(
        'INSERT INTO product_images (product_id, file_id, position)
         VALUES (:product_id, :file_id, COALESCE((SELECT MAX(position) + 1 FROM product_images WHERE product_id = :product_id), 1))'
    );
    $stmt->execute([':product_id' => $productId, ':file_id' => $fileId]);
}

function removeProductImage(int $productId, int $imageId): void
{
    $stmt = getDB()->prepare('DELETE FROM product_images WHERE product_id = :product_id AND id = :id');
    $stmt->execute([':product_id' => $productId, ':id' => $imageId]);
}
