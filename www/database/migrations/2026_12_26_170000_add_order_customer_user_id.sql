ALTER TABLE orders ADD COLUMN customer_user_id INTEGER REFERENCES users(id) ON DELETE SET NULL;

CREATE INDEX idx_orders_customer_user_id_id ON orders(customer_user_id, id DESC)
    WHERE customer_user_id IS NOT NULL;
