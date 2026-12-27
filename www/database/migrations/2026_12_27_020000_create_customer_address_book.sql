ALTER TABLE users ADD COLUMN profile_name TEXT NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN profile_phone TEXT NOT NULL DEFAULT '';

CREATE TABLE customer_addresses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    address TEXT NOT NULL CHECK (length(address) BETWEEN 1 AND 300)
);

CREATE INDEX idx_customer_addresses_user ON customer_addresses(user_id, id);
