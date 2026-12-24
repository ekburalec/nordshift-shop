CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    position INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE brands (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL UNIQUE,
    slug TEXT NOT NULL UNIQUE
);

CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL REFERENCES categories(id),
    brand_id INTEGER NOT NULL REFERENCES brands(id),
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    price INTEGER NOT NULL CHECK (price >= 0),
    description TEXT NOT NULL DEFAULT '',
    specifications TEXT NOT NULL DEFAULT '{}',
    status TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('draft', 'published')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE product_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    file_id INTEGER REFERENCES files(id) ON DELETE SET NULL,
    position INTEGER NOT NULL DEFAULT 1,
    UNIQUE (product_id, file_id)
);

CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_brand ON products(brand_id);
CREATE INDEX idx_products_status ON products(status, created_at);
CREATE INDEX idx_product_images_product ON product_images(product_id, position);
CREATE INDEX idx_product_images_file ON product_images(file_id);

INSERT INTO categories (title, slug, position) VALUES
    ('Снегоходы', 'snowmobiles', 1), ('Экипировка', 'equipment', 2), ('Запчасти', 'spare_parts', 3);

INSERT INTO brands (title, slug) VALUES
    ('BRP', 'brp'), ('Yamaha', 'yamaha'), ('Polaris', 'polaris'), ('Arctic Cat', 'arctic-cat'),
    ('Stels', 'stels'), ('Русская Механика', 'rm'), ('Sharmax', 'sharmax'),
    ('Darex Moto', 'darex-moto'), ('IRBIS', 'irbis'), ('MotoLand', 'motoland'),
    ('509', '509'), ('FXR', 'fxr'), ('Klim', 'klim'), ('Gates', 'gates'), ('Motul', 'motul');
