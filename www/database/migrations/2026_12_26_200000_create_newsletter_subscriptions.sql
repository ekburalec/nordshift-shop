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

CREATE TABLE newsletter_deliveries (
    issue TEXT NOT NULL,
    subscription_id INTEGER NOT NULL REFERENCES newsletter_subscriptions(id) ON DELETE CASCADE,
    sent_at TEXT NOT NULL,
    PRIMARY KEY (issue, subscription_id)
);
