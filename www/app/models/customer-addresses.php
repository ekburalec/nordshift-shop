<?php

function getCustomerAddresses(int $userId): array
{
    $stmt = getDB()->prepare('SELECT id, address FROM customer_addresses WHERE user_id = :user_id ORDER BY id');
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
}

function getCustomerAddress(int $userId, int $id): array|false
{
    $stmt = getDB()->prepare('SELECT id, address FROM customer_addresses WHERE user_id = :user_id AND id = :id');
    $stmt->execute(['user_id' => $userId, 'id' => $id]);
    return $stmt->fetch();
}

function createCustomerAddress(int $userId, string $address): void
{
    $stmt = getDB()->prepare('INSERT INTO customer_addresses (user_id, address) VALUES (:user_id, :address)');
    $stmt->execute(['user_id' => $userId, 'address' => $address]);
}

function updateCustomerAddress(int $userId, int $id, string $address): bool
{
    $stmt = getDB()->prepare('UPDATE customer_addresses SET address = :address WHERE user_id = :user_id AND id = :id');
    $stmt->execute(['user_id' => $userId, 'id' => $id, 'address' => $address]);
    return $stmt->rowCount() > 0;
}

function deleteCustomerAddress(int $userId, int $id): bool
{
    $stmt = getDB()->prepare('DELETE FROM customer_addresses WHERE user_id = :user_id AND id = :id');
    $stmt->execute(['user_id' => $userId, 'id' => $id]);
    return $stmt->rowCount() > 0;
}
