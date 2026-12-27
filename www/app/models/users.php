<?php

/*
Модель пользователей. Email хранится в нижнем регистре —
приводит его к нему вызывающий код (сервис входа, валидатор).
*/

function getUserByEmail(string $email): array|false
{
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getUserById(int $id): array|false
{
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateUserPasswordHash(int $id, string $passwordHash): void
{
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        'UPDATE users SET password_hash = :password_hash, updated_at = datetime(\'now\') WHERE id = :id'
    );
    $stmt->execute([
        ':password_hash' => $passwordHash,
        ':id'            => $id,
    ]);
}

function createCustomer(string $email, string $passwordHash, string $consentSnapshot): array|false
{
    $pdo = getDB();
    $stmt = $pdo->prepare(
        "INSERT INTO users (email, password_hash, role, registration_consent_at, registration_consent_snapshot)
         VALUES (:email, :password_hash, 'user', datetime('now'), :consent_snapshot)
         ON CONFLICT(email) DO NOTHING"
    );
    $stmt->execute([
        ':email' => $email,
        ':password_hash' => $passwordHash,
        ':consent_snapshot' => $consentSnapshot,
    ]);

    return $stmt->rowCount() === 1 ? getUserById((int)$pdo->lastInsertId()) : false;
}

function updateUserEmail(int $id, string $email): void
{
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        'UPDATE users SET email = :email, updated_at = datetime(\'now\') WHERE id = :id'
    );
    $stmt->execute([
        ':email' => $email,
        ':id'    => $id,
    ]);
}

function updateCustomerProfile(int $id, array $data): void
{
    $stmt = getDB()->prepare(
        "UPDATE users SET profile_name = :name, profile_phone = :phone, updated_at = datetime('now')
         WHERE id = :id AND role = 'user'"
    );
    $stmt->execute(['id' => $id, 'name' => $data['name'], 'phone' => $data['phone']]);
}
