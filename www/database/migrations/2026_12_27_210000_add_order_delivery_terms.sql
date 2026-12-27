ALTER TABLE orders ADD COLUMN delivery_status TEXT
    CHECK (delivery_status IN ('pickup', 'quoted', 'manual'));
ALTER TABLE orders ADD COLUMN delivery_cost_kopecks INTEGER
    CHECK (delivery_cost_kopecks >= 0);
ALTER TABLE orders ADD COLUMN delivery_days_min INTEGER
    CHECK (delivery_days_min >= 0);
ALTER TABLE orders ADD COLUMN delivery_days_max INTEGER
    CHECK (delivery_days_max >= delivery_days_min);
