<?php

const UNSPECIFIED_BRAND_SLUG = 'brand-unspecified';

function getBrands(): array
{
    return getDB()->query('SELECT brands.*, (SELECT COUNT(*) FROM products WHERE brand_id=brands.id) AS products_count FROM brands ORDER BY title COLLATE NOCASE')->fetchAll();
}

function getBrandById(int $id): array|false
{
    $stmt = getDB()->prepare('SELECT * FROM brands WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function createBrand(array $data): int
{
    $pdo = getDB();
    $stmt = $pdo->prepare('INSERT INTO brands(title,slug) VALUES (:title,:slug)');
    $stmt->execute($data);
    return (int)$pdo->lastInsertId();
}

function updateBrand(int $id, array $data): void
{
    $stmt = getDB()->prepare('UPDATE brands SET title=:title WHERE id=:id');
    $stmt->execute(['title'=>$data['title'], 'id'=>$id]);
}

function deleteBrand(int $id): void
{
    $stmt = getDB()->prepare('DELETE FROM brands WHERE id=:id');
    $stmt->execute(['id'=>$id]);
}
