<?php

require_once ROOT . 'app/helpers/catalog-collections.php';
require_once ROOT . 'app/helpers/product-review-display.php';

function getAllProducts(): array
{
    return getDB()->query(
        'SELECT products.*, categories.title AS category_title, brands.title AS brand_title
         FROM products JOIN categories ON categories.id = products.category_id
         JOIN brands ON brands.id = products.brand_id ORDER BY products.id DESC'
    )->fetchAll();
}

function getPublishedProducts(string $category = '', string $brand = '', string $collection = ''): array
{
    $stmt = getDB()->prepare(
        'WITH RECURSIVE selected(id) AS (
            SELECT id FROM categories WHERE slug=:category
            UNION ALL SELECT c.id FROM categories c JOIN selected s ON c.parent_id=s.id
         ), tree(id,root_slug) AS (
            SELECT id,slug FROM categories WHERE parent_id IS NULL
            UNION ALL SELECT c.id,t.root_slug FROM categories c JOIN tree t ON c.parent_id=t.id
         ), reservations AS (
            SELECT product_id, variant_id, SUM(quantity) AS quantity
            FROM order_items WHERE stock_reservation_state = \'active\'
            GROUP BY product_id, variant_id
         ), variant_inventory AS (
            SELECT v.*, MAX(0, v.stock - COALESCE(r.quantity, 0)) AS available_stock
            FROM product_variants v LEFT JOIN reservations r ON r.product_id = v.product_id AND r.variant_id = v.id
         ), variants AS (
            SELECT product_id, COUNT(*) AS variant_count, CAST(TOTAL(available_stock) AS INTEGER) AS variant_available_stock,
                   MAX(CASE WHEN available_stock = 0 THEN preorder_enabled ELSE 0 END) AS variant_preorder,
                   COALESCE(MIN(CASE WHEN available_stock > 0 THEN price END), MIN(price)) AS variant_price,
                   json_group_array(DISTINCT size) AS variant_sizes,
                   json_group_array(DISTINCT color) AS variant_colors
            FROM variant_inventory GROUP BY product_id
         ), review_stats AS (
            SELECT product_id, COUNT(*) AS review_count, AVG(rating) AS review_average
            FROM product_reviews WHERE status = \'published\' GROUP BY product_id
         ) SELECT products.*, categories.title AS category_title, categories.slug AS category_slug, tree.root_slug AS root_slug,
                CASE WHEN products.stock IS NOT NULL THEN MAX(0, products.stock - COALESCE(r.quantity, 0)) END AS available_stock,
                variants.variant_count, variants.variant_available_stock, variants.variant_preorder,
                variants.variant_price, variants.variant_sizes, variants.variant_colors,
                COALESCE(review_stats.review_count, 0) AS review_count, review_stats.review_average,
                brands.title AS brand_title, brands.slug AS brand_slug
         FROM products JOIN categories ON categories.id = products.category_id
         JOIN brands ON brands.id = products.brand_id JOIN tree ON tree.id=categories.id
         LEFT JOIN variants ON variants.product_id = products.id
         LEFT JOIN review_stats ON review_stats.product_id = products.id
         LEFT JOIN reservations r ON r.product_id = products.id AND r.variant_id IS NULL
         WHERE products.status = :status AND (:category = \'\' OR products.category_id IN (SELECT id FROM selected))
           AND (:brand = \'\' OR brands.slug = :brand)
         ORDER BY products.id DESC'
    );
    $stmt->execute([':status' => 'published', ':category' => $category, ':brand' => $brand]);
    $products = $stmt->fetchAll();
    foreach ($products as &$product) {
        $product['price'] = $product['variant_price'] ?? $product['price'];
    }
    unset($product);
    if ($collection === '') {
        return $products;
    }
    return array_values(array_filter($products,
        static fn(array $product): bool => productMatchesSnowmobileCollection($product, $collection)));
}

function getProductById(int $id): array|false
{
    $stmt = getDB()->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getPublishedProductsForFavorites(array $ids): array
{
    $stmt = getDB()->prepare(
        "SELECT products.id, products.title, products.slug
         FROM json_each(:ids) AS selected
         JOIN products ON products.id = selected.value
         WHERE products.status = 'published'
         ORDER BY selected.key"
    );
    $stmt->execute([':ids' => json_encode($ids)]);
    return $stmt->fetchAll();
}

function getPublishedSnowmobilesForComparison(array $ids): array
{
    $stmt = getDB()->prepare(
        "WITH RECURSIVE snowmobile_categories(id) AS (
            SELECT id FROM categories WHERE slug = 'snowmobiles' AND parent_id IS NULL
            UNION ALL
            SELECT categories.id FROM categories
            JOIN snowmobile_categories ON categories.parent_id = snowmobile_categories.id
         )
         SELECT products.id, products.title, products.slug, products.price, products.specifications,
                brands.title AS brand_title
         FROM json_each(:ids) AS selected
         JOIN products ON products.id = selected.value
         JOIN snowmobile_categories ON snowmobile_categories.id = products.category_id
         JOIN brands ON brands.id = products.brand_id
         WHERE products.status = 'published'
         ORDER BY selected.key"
    );
    $stmt->execute([':ids' => json_encode($ids, JSON_THROW_ON_ERROR)]);
    return $stmt->fetchAll();
}

// Физический остаток и активные резервы читаются одним запросом.
function getProductStockAvailability(int $productId, ?int $variantId = null): array|false
{
    $stmt = getDB()->prepare(
        "WITH inventory AS (
            SELECT stock FROM products WHERE id = :product_id AND :variant_id IS NULL
            UNION ALL
            SELECT stock FROM product_variants WHERE product_id = :product_id AND id = :variant_id
        )
        SELECT stock AS physical_stock, (
            SELECT COALESCE(SUM(quantity), 0)
            FROM order_items
            WHERE product_id = :product_id AND variant_id IS :variant_id
              AND stock_reservation_state = 'active'
        ) AS reserved_stock
        FROM inventory"
    );
    $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
    $stmt->bindValue(':variant_id', $variantId, $variantId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $stmt->execute();
    $availability = $stmt->fetch();
    if ($availability === false) {
        return false;
    }

    $physicalStock = $availability['physical_stock'];
    $availability['available_stock'] = $physicalStock === null
        ? null
        : max(0, $physicalStock - $availability['reserved_stock']);

    return $availability;
}

function getProductBySlug(string $slug): array|false
{
    $stmt = getDB()->prepare(
        'SELECT products.*, categories.title AS category_title, categories.slug AS category_slug,
                brands.title AS brand_title, brands.slug AS brand_slug
         FROM products JOIN categories ON categories.id = products.category_id
         JOIN brands ON brands.id = products.brand_id WHERE products.slug = :slug'
    );
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

function adjustProductStock(int $productId, ?int $variantId, int $quantity): bool
{
    $pdo = getDB();
    if ($variantId === null) {
        $stmt = $pdo->prepare(
            'UPDATE products SET stock = stock + :quantity
             WHERE id = :product_id AND stock IS NOT NULL AND stock + :quantity >= 0'
        );
    } else {
        $stmt = $pdo->prepare(
            'UPDATE product_variants SET stock = stock + :quantity
             WHERE id = :variant_id AND product_id = :product_id AND stock + :quantity >= 0'
        );
        $stmt->bindValue(':variant_id', $variantId, PDO::PARAM_INT);
    }
    $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
    $stmt->bindValue(':quantity', $quantity, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->rowCount() === 1;
}

function createProduct(array $data): int
{
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO products (category_id, brand_id, title, slug, price, description, specifications, status, collections,
                               stock, size_chart, video_url, preorder_enabled)
         VALUES (:category_id, :brand_id, :title, :slug, :price, :description, :specifications, :status, :collections,
                 :stock, :size_chart, :video_url, :preorder_enabled)'
    );
    $stmt->execute($data + ['collections' => '[]', 'stock' => null, 'size_chart' => '', 'video_url' => '', 'preorder_enabled' => 0]);
    return (int)$pdo->lastInsertId();
}

function updateProduct(int $id, array $data): void
{
    $stmt = getDB()->prepare(
        'UPDATE products SET category_id = :category_id, brand_id = :brand_id, title = :title,
         slug = :slug, price = :price, description = :description, specifications = :specifications,
         status = :status, collections = COALESCE(:collections, collections), stock = :stock,
         size_chart = :size_chart, video_url = COALESCE(:video_url, video_url),
         preorder_enabled = COALESCE(:preorder_enabled, preorder_enabled),
         updated_at = datetime(\'now\') WHERE id = :id'
    );
    $stmt->execute($data + ['id' => $id, 'collections' => null, 'stock' => null, 'size_chart' => '', 'video_url' => null, 'preorder_enabled' => null]);
    if ($stmt->rowCount() === 0) {
        throw new DomainException('Товар уже удалён.');
    }
}

function deleteProduct(int $id): bool
{
    $stmt = getDB()->prepare(
        "DELETE FROM products WHERE id = :id AND NOT EXISTS (
             SELECT 1 FROM order_items AS item JOIN orders AS shop_order ON shop_order.id = item.order_id
             WHERE item.product_id = products.id
               AND (item.stock_reservation_state = 'active'
                    OR (item.stock_reservation_state = 'consumed' AND shop_order.status <> 'completed')
                    OR (item.is_preorder = 1 AND item.stock_reservation_state IS NULL))
         )"
    );
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() === 1;
}
