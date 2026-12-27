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

CREATE TABLE customer_addresses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    address TEXT NOT NULL CHECK (length(address) BETWEEN 1 AND 300)
);

CREATE INDEX idx_customer_addresses_user ON customer_addresses(user_id, id);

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

CREATE TABLE newsletter_deliveries (
    issue TEXT NOT NULL,
    subscription_id INTEGER NOT NULL REFERENCES newsletter_subscriptions(id) ON DELETE CASCADE,
    sent_at TEXT NOT NULL,
    PRIMARY KEY (issue, subscription_id)
);

CREATE TABLE newsletter_subscriptions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    topic_mask INTEGER NOT NULL CHECK (topic_mask BETWEEN 1 AND 15),
    personal_consent_version TEXT NOT NULL,
    mailing_consent_version TEXT NOT NULL,
    consent_at TEXT NOT NULL,
    unsubscribe_token TEXT NOT NULL UNIQUE,
    unsubscribed_at TEXT
);

CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    product_id INTEGER NOT NULL CHECK (product_id > 0),
    variant_id INTEGER CHECK (variant_id > 0),
    product_title TEXT NOT NULL,
    variant_label TEXT NOT NULL DEFAULT '',
    unit_price INTEGER NOT NULL CHECK (unit_price >= 0),
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    line_total INTEGER NOT NULL CHECK (line_total = unit_price * quantity)
    , stock_reservation_state TEXT
    CHECK (stock_reservation_state IN ('active', 'released', 'consumed')), is_preorder INTEGER NOT NULL DEFAULT 0 CHECK (is_preorder IN (0, 1)));

CREATE INDEX idx_order_items_active_reservations
    ON order_items(product_id, variant_id)
    WHERE stock_reservation_state = 'active';

CREATE INDEX idx_order_items_order ON order_items(order_id, id);

CREATE TABLE order_status_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    previous_status TEXT CHECK (previous_status IN ('new', 'processing', 'shipped', 'completed', 'cancelled')),
    new_status TEXT NOT NULL CHECK (new_status IN ('new', 'processing', 'shipped', 'completed', 'cancelled')),
    admin_user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    admin_email TEXT NOT NULL DEFAULT '',
    comment TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX idx_order_status_history_order ON order_status_history(order_id, id);

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    checkout_key TEXT NOT NULL UNIQUE,
    status TEXT NOT NULL DEFAULT 'new' CHECK (status IN ('new', 'processing', 'shipped', 'completed', 'cancelled')),
    customer_name TEXT NOT NULL,
    customer_phone TEXT NOT NULL,
    customer_email TEXT NOT NULL,
    delivery_method TEXT NOT NULL CHECK (delivery_method IN ('pickup', 'transport')),
    delivery_city TEXT NOT NULL DEFAULT '',
    delivery_address TEXT NOT NULL DEFAULT '',
    payment_method TEXT NOT NULL CHECK (payment_method IN ('invoice', 'on-receipt')),
    customer_comment TEXT NOT NULL DEFAULT '',
    consent_at TEXT NOT NULL DEFAULT (datetime('now')),
    items_total INTEGER NOT NULL CHECK (items_total >= 0),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now')), customer_user_id INTEGER REFERENCES users(id) ON DELETE SET NULL, delivery_status TEXT
    CHECK (delivery_status IN ('pickup', 'quoted', 'manual')), delivery_cost_kopecks INTEGER
    CHECK (delivery_cost_kopecks >= 0), delivery_days_min INTEGER
    CHECK (delivery_days_min >= 0), delivery_days_max INTEGER
    CHECK (delivery_days_max >= delivery_days_min),
    CHECK (
    (delivery_method = 'pickup' AND delivery_city = '' AND delivery_address = '')
    OR (delivery_method = 'transport' AND delivery_city <> '' AND delivery_address <> '')
)
);

CREATE INDEX idx_orders_customer_user_id_id ON orders(customer_user_id, id DESC)
    WHERE customer_user_id IS NOT NULL;

CREATE INDEX idx_orders_status_id ON orders(status, id DESC);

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

CREATE TABLE product_reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    customer_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
    body TEXT NOT NULL CHECK (length(body) BETWEEN 1 AND 2000),
    status TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'published', 'rejected')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    moderated_at TEXT,
    moderated_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE (product_id, customer_id)
);

CREATE INDEX idx_product_reviews_published ON product_reviews (product_id, id DESC) WHERE status = 'published';

CREATE INDEX idx_product_reviews_status ON product_reviews (status, id DESC);

CREATE TABLE product_variants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    size TEXT NOT NULL DEFAULT '',
    color TEXT NOT NULL DEFAULT '',
    configuration TEXT NOT NULL DEFAULT '',
    price INTEGER NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL CHECK (stock >= 0), preorder_enabled INTEGER NOT NULL DEFAULT 0 CHECK (preorder_enabled IN (0, 1)),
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
    , collections TEXT NOT NULL DEFAULT '[]', stock INTEGER CHECK (stock >= 0), size_chart TEXT NOT NULL DEFAULT '', video_url TEXT NOT NULL DEFAULT '', preorder_enabled INTEGER NOT NULL DEFAULT 0 CHECK (preorder_enabled IN (0, 1)));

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

CREATE TABLE test_drive_requests (
    id INTEGER PRIMARY KEY,
    submission_key TEXT NOT NULL UNIQUE,
    model TEXT NOT NULL,
    desired_date TEXT NOT NULL,
    customer_name TEXT NOT NULL,
    phone TEXT NOT NULL,
    city TEXT NOT NULL,
    consent_version TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notification_status TEXT NOT NULL DEFAULT 'pending'
    CHECK (notification_status IN ('pending', 'sent', 'failed', 'disabled'))
);

CREATE TABLE used_snowmobile_defect_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES used_snowmobile_reports(product_id) ON DELETE CASCADE,
    file_id INTEGER REFERENCES files(id) ON DELETE SET NULL,
    UNIQUE (product_id, file_id)
);

CREATE INDEX idx_used_snowmobile_defect_images_file ON used_snowmobile_defect_images(file_id);

CREATE TABLE used_snowmobile_reports (
    product_id INTEGER PRIMARY KEY REFERENCES products(id) ON DELETE CASCADE,
    condition_description TEXT NOT NULL DEFAULT '',
    defects_status TEXT NOT NULL DEFAULT '' CHECK (defects_status IN ('', 'none_found', 'found')),
    defects TEXT NOT NULL DEFAULT '',
    documents TEXT NOT NULL DEFAULT '' CHECK (documents IN ('', 'psm', 'epsm', 'missing')),
    inspection_status TEXT NOT NULL DEFAULT '' CHECK (inspection_status IN ('', 'not_performed', 'performed')),
    inspection_date TEXT NOT NULL DEFAULT '',
    inspection_results TEXT NOT NULL DEFAULT '{}',
    inspection_notes TEXT NOT NULL DEFAULT ''
);

CREATE TABLE users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    email         TEXT    NOT NULL UNIQUE,
    password_hash TEXT    NOT NULL,
    role          TEXT    NOT NULL DEFAULT 'admin' CHECK (role IN ('admin', 'user')),
    created_at    TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at    TEXT    NOT NULL DEFAULT (datetime('now'))
    , registration_consent_at TEXT, registration_consent_snapshot TEXT, profile_name TEXT NOT NULL DEFAULT '', profile_phone TEXT NOT NULL DEFAULT '');

