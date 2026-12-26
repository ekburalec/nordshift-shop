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
