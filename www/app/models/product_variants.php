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
        'INSERT INTO product_variants (product_id, size, color, configuration, price, stock, preorder_enabled)
         VALUES (:product_id, :size, :color, :configuration, :price, :stock, :preorder_enabled)
         ON CONFLICT (product_id, size, color, configuration)
         DO UPDATE SET price = excluded.price, stock = excluded.stock, preorder_enabled = excluded.preorder_enabled RETURNING id'
    );
    $retained = [];
    foreach ($variants as $variant) {
        $save->execute($variant + ['product_id' => $productId, 'preorder_enabled' => 0]);
        $retained[(int)$save->fetchColumn()] = true;
        $save->closeCursor();
    }
    $delete = $pdo->prepare(
        'DELETE FROM product_variants WHERE id = :id AND NOT EXISTS (
            SELECT 1 FROM order_items AS item JOIN orders AS shop_order ON shop_order.id = item.order_id
            WHERE item.product_id = :product_id AND item.variant_id = :id AND item.is_preorder = 1
              AND (item.stock_reservation_state IS NULL
                   OR (item.stock_reservation_state = \'consumed\' AND shop_order.status <> \'completed\'))
        )'
    );
    foreach ($existing as $variant) {
        if (!isset($retained[$variant['id']])) {
            $delete->execute(['id' => $variant['id'], 'product_id' => $productId]);
            if ($delete->rowCount() !== 1) {
                throw new DomainException('Вариант нельзя удалить или переименовать, пока на него есть действующий предзаказ.');
            }
        }
    }
}
