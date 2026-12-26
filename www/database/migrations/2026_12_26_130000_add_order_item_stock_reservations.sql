ALTER TABLE order_items ADD COLUMN stock_reservation_state TEXT
    CHECK (stock_reservation_state IN ('active', 'released', 'consumed'));

CREATE INDEX idx_order_items_active_reservations
    ON order_items(product_id, variant_id)
    WHERE stock_reservation_state = 'active';
