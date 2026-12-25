-- Фактическая структура базы database/database.sqlite.
--
-- Файл машинный: его выгружает php bin/dump-schema.php.
-- Руками не правится и миграцией не является — схему меняют
-- только файлы из database/migrations/.
--
-- Описание таблиц и смысл колонок — .docs/app/database-schema.md

CREATE TABLE brands (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL UNIQUE,
    slug TEXT NOT NULL UNIQUE
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    position INTEGER NOT NULL DEFAULT 1
    , parent_id INTEGER REFERENCES categories(id) ON DELETE RESTRICT);

CREATE INDEX idx_categories_parent ON categories(parent_id, position);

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

CREATE TABLE files (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    module        TEXT    NOT NULL,
    preset        TEXT    NOT NULL DEFAULT '',
    original_name TEXT    NOT NULL DEFAULT '',
    mime_type     TEXT    NOT NULL,
    stored_bytes  INTEGER NOT NULL DEFAULT 0,
    variants      TEXT    NOT NULL DEFAULT '{}',
    uploaded_by   INTEGER REFERENCES users(id) ON DELETE SET NULL,
    created_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX idx_files_module ON files(module, created_at);

CREATE TABLE login_attempts (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    email      TEXT    NOT NULL,
    ip         TEXT    NOT NULL,
    created_at TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX idx_login_attempts_lookup ON login_attempts(email, ip, created_at);

CREATE TABLE pages (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    title         TEXT    NOT NULL,
    slug          TEXT    NOT NULL UNIQUE,
    excerpt       TEXT    NOT NULL DEFAULT '',
    content       TEXT    NOT NULL DEFAULT '',
    status        TEXT    NOT NULL DEFAULT 'draft' CHECK (status IN ('draft', 'published')),
    position      INTEGER NOT NULL DEFAULT 1,
    cover_file_id INTEGER REFERENCES files(id) ON DELETE SET NULL,
    created_at    TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX idx_pages_status ON pages(status, position);

CREATE TABLE password_resets (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    token_hash TEXT    NOT NULL UNIQUE,
    expires_at TEXT    NOT NULL,
    used_at    TEXT    NOT NULL DEFAULT '',
    created_at TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX idx_password_resets_user ON password_resets(user_id);

CREATE TABLE posts (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    title         TEXT    NOT NULL,
    slug          TEXT    NOT NULL UNIQUE,
    excerpt       TEXT    NOT NULL DEFAULT '',
    content       TEXT    NOT NULL DEFAULT '',
    status        TEXT    NOT NULL DEFAULT 'draft' CHECK (status IN ('draft', 'published')),
    position      INTEGER NOT NULL DEFAULT 1,
    cover_file_id INTEGER REFERENCES files(id) ON DELETE SET NULL,
    created_at    TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX idx_posts_status ON posts(status, position);

CREATE TABLE product_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    file_id INTEGER REFERENCES files(id) ON DELETE SET NULL,
    position INTEGER NOT NULL DEFAULT 1,
    UNIQUE (product_id, file_id)
);

CREATE INDEX idx_product_images_file ON product_images(file_id);

CREATE INDEX idx_product_images_product ON product_images(product_id, position);

CREATE TABLE product_variants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    size TEXT NOT NULL DEFAULT '',
    color TEXT NOT NULL DEFAULT '',
    configuration TEXT NOT NULL DEFAULT '',
    price INTEGER NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL CHECK (stock >= 0),
    CHECK (size <> '' OR color <> '' OR configuration <> ''),
    UNIQUE (product_id, size, color, configuration)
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
    , collections TEXT NOT NULL DEFAULT '[]', stock INTEGER CHECK (stock >= 0), size_chart TEXT NOT NULL DEFAULT '');

CREATE INDEX idx_products_brand ON products(brand_id);

CREATE INDEX idx_products_category ON products(category_id);

CREATE INDEX idx_products_status ON products(status, created_at);

CREATE TABLE schema_migrations (
    filename   TEXT PRIMARY KEY,
    checksum   TEXT NOT NULL DEFAULT '',
    applied_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE settings (
    key        TEXT PRIMARY KEY,
    value      TEXT NOT NULL DEFAULT '',
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    email         TEXT    NOT NULL UNIQUE,
    password_hash TEXT    NOT NULL,
    role          TEXT    NOT NULL DEFAULT 'admin' CHECK (role IN ('admin', 'user')),
    created_at    TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

