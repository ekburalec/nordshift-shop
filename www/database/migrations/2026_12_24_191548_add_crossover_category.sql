INSERT INTO categories (title, slug, position, parent_id)
SELECT 'Кроссоверы', 'crossover',
       COALESCE((SELECT MAX(child.position) FROM categories child WHERE child.parent_id = root.id), 0) + 1,
       root.id
FROM categories root
WHERE root.slug = 'snowmobiles' AND root.parent_id IS NULL
  AND NOT EXISTS (
      SELECT 1 FROM categories existing
      WHERE existing.slug = 'crossover'
         OR (existing.parent_id = root.id AND existing.title = 'Кроссоверы')
  );
