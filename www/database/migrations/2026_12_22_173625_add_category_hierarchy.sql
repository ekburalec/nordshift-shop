ALTER TABLE categories ADD COLUMN parent_id INTEGER REFERENCES categories(id) ON DELETE RESTRICT;
CREATE INDEX idx_categories_parent ON categories(parent_id, position);
INSERT INTO categories (title,slug,position,parent_id)
SELECT child.title,child.slug,child.position,root.id
FROM (
SELECT 'snowmobiles' AS root, 'Горные' AS title, 'mountain' AS slug, 1 AS position
UNION ALL SELECT 'snowmobiles','Утилитарные','utility',2
UNION ALL SELECT 'snowmobiles','Туристические','touring',3
UNION ALL SELECT 'snowmobiles','Спортивные','sport',4
UNION ALL SELECT 'snowmobiles','Детские','kids',5
UNION ALL SELECT 'equipment','Шлемы','helmets',1
UNION ALL SELECT 'equipment','Комбинезоны','suits',2
UNION ALL SELECT 'equipment','Ботинки','boots',3
UNION ALL SELECT 'equipment','Перчатки','gloves',4
UNION ALL SELECT 'spare_parts','Двигатель','engine',1
UNION ALL SELECT 'spare_parts','Вариатор','variator',2
UNION ALL SELECT 'spare_parts','Подвеска','suspension',3
UNION ALL SELECT 'spare_parts','Электрика','electrics',4
UNION ALL SELECT 'spare_parts','Расходники','consumables',5
UNION ALL SELECT 'spare_parts','Аксессуары','accessories',6
) child JOIN categories root ON root.slug=child.root;
CREATE TRIGGER categories_no_new_root BEFORE INSERT ON categories WHEN NEW.parent_id IS NULL
BEGIN SELECT RAISE(ABORT,'Cannot create a root category'); END;
CREATE TRIGGER categories_protect_root BEFORE UPDATE ON categories WHEN OLD.parent_id IS NULL AND (NEW.parent_id IS NOT NULL OR NEW.slug<>OLD.slug OR NEW.title<>OLD.title)
BEGIN SELECT RAISE(ABORT,'Root category is protected'); END;
CREATE TRIGGER categories_protect_root_delete BEFORE DELETE ON categories WHEN OLD.parent_id IS NULL
BEGIN SELECT RAISE(ABORT,'Root category is protected'); END;
CREATE TRIGGER categories_validate_move BEFORE UPDATE OF parent_id ON categories WHEN OLD.parent_id IS NOT NULL
BEGIN
  SELECT RAISE(ABORT,'Invalid category parent') WHERE NEW.parent_id IS NULL OR NEW.parent_id=OLD.id OR EXISTS(
    WITH RECURSIVE descendants(id) AS (SELECT OLD.id UNION ALL SELECT c.id FROM categories c JOIN descendants d ON c.parent_id=d.id)
    SELECT 1 FROM descendants WHERE id=NEW.parent_id);
  SELECT RAISE(ABORT,'Cannot move category across sections') WHERE (
    WITH RECURSIVE ancestors(id,parent_id) AS (SELECT id,parent_id FROM categories WHERE id=OLD.id UNION ALL SELECT c.id,c.parent_id FROM categories c JOIN ancestors a ON c.id=a.parent_id)
    SELECT id FROM ancestors WHERE parent_id IS NULL
  ) <> (
    WITH RECURSIVE ancestors(id,parent_id) AS (SELECT id,parent_id FROM categories WHERE id=NEW.parent_id UNION ALL SELECT c.id,c.parent_id FROM categories c JOIN ancestors a ON c.id=a.parent_id)
    SELECT id FROM ancestors WHERE parent_id IS NULL
  );
END;
