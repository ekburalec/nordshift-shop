<?php

function getProductVariants(int $productId): array
{
    $stmt = getDB()->prepare('SELECT * FROM product_variants WHERE product_id = :product_id ORDER BY id');
    $stmt->execute(['product_id' => $productId]);
    return $stmt->fetchAll();
}

function saveProductVariants(int $productId, array $variants): void
{
    $pdo = getDB();
    $existing = getProductVariants($productId);
    $save = $pdo->prepare(
        'INSERT INTO product_variants (product_id, size, color, configuration, price, stock)
         VALUES (:product_id, :size, :color, :configuration, :price, :stock)
         ON CONFLICT (product_id, size, color, configuration)
         DO UPDATE SET price = excluded.price, stock = excluded.stock RETURNING id'
    );
    $retained = [];
    foreach ($variants as $variant) {
        $save->execute($variant + ['product_id' => $productId]);
        $retained[(int)$save->fetchColumn()] = true;
        $save->closeCursor();
    }
    $delete = $pdo->prepare('DELETE FROM product_variants WHERE id = :id');
    foreach ($existing as $variant) {
        if (!isset($retained[$variant['id']])) {
            $delete->execute(['id' => $variant['id']]);
        }
    }
}
