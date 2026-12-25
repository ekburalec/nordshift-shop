<?php

function getCartOffer(int $productId, int $variantId): array|false
{
    $stmt = getDB()->prepare(
        "SELECT p.title, p.slug, p.price, p.stock, v.id AS variant_id, v.size, v.color, v.configuration,
                v.price AS variant_price, v.stock AS variant_stock,
                EXISTS (SELECT 1 FROM product_variants WHERE product_id = p.id) AS has_variants
         FROM products p
         LEFT JOIN product_variants v ON v.product_id = p.id AND v.id = :variant_id
         WHERE p.id = :product_id AND p.status = 'published'"
    );
    $stmt->execute(['product_id' => $productId, 'variant_id' => $variantId]);
    return $stmt->fetch();
}
