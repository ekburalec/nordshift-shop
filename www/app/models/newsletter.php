<?php

function saveNewsletterSubscription(string $email, int $topics, array $versions, string $token): void
{
    $statement = getDB()->prepare(
        'INSERT INTO newsletter_subscriptions (
            email, topic_mask, personal_consent_version, mailing_consent_version, consent_at, unsubscribe_token
        ) VALUES (:email, :topics, :personal, :mailing, CURRENT_TIMESTAMP, :token)
        ON CONFLICT(email) DO UPDATE SET
            topic_mask = excluded.topic_mask,
            personal_consent_version = excluded.personal_consent_version,
            mailing_consent_version = excluded.mailing_consent_version,
            consent_at = excluded.consent_at,
            unsubscribed_at = NULL
        WHERE newsletter_subscriptions.unsubscribed_at IS NOT NULL
            OR newsletter_subscriptions.topic_mask <> excluded.topic_mask
            OR newsletter_subscriptions.personal_consent_version <> excluded.personal_consent_version
            OR newsletter_subscriptions.mailing_consent_version <> excluded.mailing_consent_version'
    );
    $statement->execute([
        ':email' => $email,
        ':topics' => $topics,
        ':personal' => $versions['personal'],
        ':mailing' => $versions['mailing'],
        ':token' => $token,
    ]);
}

function findNewsletterSubscriptionByToken(string $token): ?array
{
    $statement = getDB()->prepare(
        'SELECT id, unsubscribed_at FROM newsletter_subscriptions WHERE unsubscribe_token = :token'
    );
    $statement->execute([':token' => $token]);

    return $statement->fetch() ?: null;
}

function unsubscribeNewsletter(string $token): void
{
    $statement = getDB()->prepare(
        'UPDATE newsletter_subscriptions SET unsubscribed_at = CURRENT_TIMESTAMP
         WHERE unsubscribe_token = :token AND unsubscribed_at IS NULL'
    );
    $statement->execute([':token' => $token]);
}

function nextNewsletterRecipient(string $issue, int $topic, int $afterId, ?string $email): ?array
{
    $statement = getDB()->prepare(
        'SELECT id, email, unsubscribe_token FROM newsletter_subscriptions AS subscription
         WHERE id > :after_id AND unsubscribed_at IS NULL AND (topic_mask & :topic) <> 0
             AND (:email IS NULL OR email = :email)
             AND NOT EXISTS (
                 SELECT 1 FROM newsletter_deliveries
                 WHERE issue = :issue AND subscription_id = subscription.id
             )
         ORDER BY id LIMIT 1'
    );
    $statement->execute([
        ':after_id' => $afterId,
        ':topic' => $topic,
        ':email' => $email,
        ':issue' => $issue,
    ]);

    return $statement->fetch() ?: null;
}

function recordNewsletterDelivery(string $issue, int $subscriptionId): void
{
    $statement = getDB()->prepare(
        'INSERT INTO newsletter_deliveries (issue, subscription_id, sent_at)
         VALUES (:issue, :subscription, CURRENT_TIMESTAMP)'
    );
    $statement->execute([':issue' => $issue, ':subscription' => $subscriptionId]);
}
