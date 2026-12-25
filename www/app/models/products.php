<?php

require_once ROOT . 'app/helpers/catalog-collections.php';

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
         ) SELECT products.*, categories.title AS category_title, categories.slug AS category_slug, tree.root_slug AS root_slug,
                brands.title AS brand_title, brands.slug AS brand_slug
         FROM products JOIN categories ON categories.id = products.category_id
         JOIN brands ON brands.id = products.brand_id JOIN tree ON tree.id=categories.id
         WHERE products.status = :status AND (:category = \'\' OR products.category_id IN (SELECT id FROM selected))
           AND (:brand = \'\' OR brands.slug = :brand)
         ORDER BY products.id DESC'
    );
    $stmt->execute([':status' => 'published', ':category' => $category, ':brand' => $brand]);
    $products = $stmt->fetchAll();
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

function createProduct(array $data): int
{
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO products (category_id, brand_id, title, slug, price, description, specifications, status, collections)
         VALUES (:category_id, :brand_id, :title, :slug, :price, :description, :specifications, :status, :collections)'
    );
    $stmt->execute($data + ['collections' => '[]']);
    return (int)$pdo->lastInsertId();
}

function updateProduct(int $id, array $data): void
{
    $stmt = getDB()->prepare(
        'UPDATE products SET category_id = :category_id, brand_id = :brand_id, title = :title,
         slug = :slug, price = :price, description = :description, specifications = :specifications,
         status = :status, collections = COALESCE(:collections, collections), updated_at = datetime(\'now\') WHERE id = :id'
    );
    $stmt->execute($data + ['id' => $id, 'collections' => null]);
}
