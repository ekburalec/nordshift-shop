ALTER TABLE products ADD COLUMN preorder_enabled INTEGER NOT NULL DEFAULT 0 CHECK (preorder_enabled IN (0, 1));
ALTER TABLE product_variants ADD COLUMN preorder_enabled INTEGER NOT NULL DEFAULT 0 CHECK (preorder_enabled IN (0, 1));
ALTER TABLE order_items ADD COLUMN is_preorder INTEGER NOT NULL DEFAULT 0 CHECK (is_preorder IN (0, 1));
