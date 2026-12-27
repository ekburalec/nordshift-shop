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
