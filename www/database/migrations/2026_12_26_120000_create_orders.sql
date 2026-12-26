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
    updated_at TEXT NOT NULL DEFAULT (datetime('now')),
    CHECK (
        (delivery_method = 'pickup' AND delivery_city = '' AND delivery_address = '')
        OR (delivery_method = 'transport' AND delivery_city <> '' AND delivery_address <> '')
    )
);

CREATE INDEX idx_orders_status_id ON orders(status, id DESC);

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
);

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
