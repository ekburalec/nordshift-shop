<?php

function findTestDriveRequestId(string $key): ?int
{
    $stmt = getDB()->prepare('SELECT id FROM test_drive_requests WHERE submission_key = :key');
    $stmt->execute(['key' => $key]);
    $id = $stmt->fetchColumn();

    return $id === false ? null : (int) $id;
}

function createTestDriveRequest(array $input, string $key, string $consentVersion): ?int
{
    $db = getDB();
    $stmt = $db->prepare(
        'INSERT INTO test_drive_requests (submission_key, model, desired_date, customer_name, phone, city, consent_version)
         VALUES (:key, :model, :date, :name, :phone, :city, :version)
         ON CONFLICT(submission_key) DO NOTHING'
    );
    $stmt->execute([
        'key' => $key,
        'model' => $input['model'],
        'date' => $input['date'],
        'name' => $input['name'],
        'phone' => $input['phone'],
        'city' => $input['city'],
        'version' => $consentVersion,
    ]);

    return $stmt->rowCount() === 1 ? (int) $db->lastInsertId() : null;
}

function updateTestDriveNotificationStatus(int $id, string $status): void
{
    $stmt = getDB()->prepare('UPDATE test_drive_requests SET notification_status = :status WHERE id = :id');
    $stmt->execute(['id' => $id, 'status' => $status]);
}

function getTestDriveRequests(): array
{
    return getDB()->query(
        'SELECT id, model, desired_date, customer_name, phone, city, created_at, notification_status
         FROM test_drive_requests ORDER BY id DESC'
    )->fetchAll();
}
