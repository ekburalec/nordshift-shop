<?php

function getCategories(): array
{
    return getDB()->query('SELECT * FROM categories WHERE parent_id IS NULL ORDER BY position, id')->fetchAll();
}

function getCategoryTree(): array
{
    return getDB()->query(
        "WITH RECURSIVE tree AS (
            SELECT c.*, c.slug AS root_slug, c.title AS root_title, c.title AS path, 0 AS depth,
                printf('%010d-%010d', c.position, c.id) AS sort_path
            FROM categories c WHERE parent_id IS NULL
            UNION ALL
            SELECT c.*, t.root_slug, t.root_title, t.path || ' / ' || c.title, t.depth + 1,
                t.sort_path || '/' || printf('%010d-%010d', c.position, c.id)
            FROM categories c JOIN tree t ON c.parent_id=t.id
        ) SELECT tree.*, (SELECT COUNT(*) FROM products WHERE category_id=tree.id) AS products_count
        FROM tree ORDER BY sort_path"
    )->fetchAll();
}

function getCategoryById(int $id): array|false
{
    $stmt = getDB()->prepare('SELECT * FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getCategoryRoot(int $id): array|false
{
    $stmt = getDB()->prepare('WITH RECURSIVE ancestors AS (
        SELECT * FROM categories WHERE id=:id
        UNION ALL SELECT c.* FROM categories c JOIN ancestors a ON c.id=a.parent_id
    ) SELECT * FROM ancestors WHERE parent_id IS NULL');
    $stmt->execute(['id'=>$id]);
    return $stmt->fetch();
}

function createCategory(array $data): int
{
    $pdo = getDB();
    $stmt = $pdo->prepare('INSERT INTO categories(title,slug,position,parent_id) VALUES (:title,:slug,:position,:parent_id)');
    $stmt->execute($data);
    return (int)$pdo->lastInsertId();
}

function updateCategory(int $id, array $data): void
{
    $stmt = getDB()->prepare('UPDATE categories SET title=:title,position=:position,parent_id=:parent_id WHERE id=:id');
    unset($data['slug']);
    $stmt->execute($data + ['id'=>$id]);
}

function deleteCategory(int $id): void
{
    $stmt = getDB()->prepare('DELETE FROM categories WHERE id=:id');
    $stmt->execute(['id'=>$id]);
}
