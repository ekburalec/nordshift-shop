<?php

function getProductVariants(int $productId): array
{
    $stmt = getDB()->prepare(
        "SELECT inventory.*, MAX(0, stock - reserved_stock) AS available_stock
         FROM (
            SELECT v.*, (
                SELECT COALESCE(SUM(quantity), 0) FROM order_items
                WHERE product_id = v.product_id AND variant_id = v.id AND stock_reservation_state = 'active'
            ) AS reserved_stock
            FROM product_variants v WHERE v.product_id = :product_id
         ) inventory ORDER BY id"
    );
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
