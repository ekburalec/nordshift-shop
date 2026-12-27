<?php

function getCartOffer(int $productId, int $variantId): array|false
{
    $stmt = getDB()->prepare(
        "SELECT p.title, p.slug, p.price, p.category_id, v.id AS variant_id, v.size, v.color, v.configuration,
                v.price AS variant_price, COALESCE(v.preorder_enabled, p.preorder_enabled) AS preorder_enabled,
                MAX(0, COALESCE(v.stock, p.stock) - (
                    SELECT COALESCE(SUM(quantity), 0) FROM order_items
                    WHERE product_id = p.id AND variant_id IS v.id AND stock_reservation_state = 'active'
                )) AS available_stock,
                EXISTS (SELECT 1 FROM product_variants WHERE product_id = p.id) AS has_variants
         FROM products p
         LEFT JOIN product_variants v ON v.product_id = p.id AND v.id = :variant_id
         WHERE p.id = :product_id AND p.status = 'published'"
    );
    $stmt->execute(['product_id' => $productId, 'variant_id' => $variantId]);
    return $stmt->fetch();
}
