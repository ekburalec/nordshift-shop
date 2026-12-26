<?php

function getOrders(?string $number, string $status): array
{
    $stmt = getDB()->prepare(
        'SELECT id, created_at, customer_name, payment_method, status, items_total
         FROM orders
         WHERE (:number IS NULL OR id = :number)
           AND (:status = \'\' OR status = :status)
         ORDER BY id DESC'
    );
    $stmt->execute(['number' => $number, 'status' => $status]);

    return $stmt->fetchAll();
}

function getOrderById(int $orderId): array|false
{
    $stmt = getDB()->prepare(
        'SELECT id, status, customer_name, customer_phone, customer_email, delivery_method,
                delivery_city, delivery_address, payment_method, customer_comment, items_total, created_at
         FROM orders WHERE id = :order_id'
    );
    $stmt->execute(['order_id' => $orderId]);

    return $stmt->fetch();
}

function getOrderItems(int $orderId): array
{
    $stmt = getDB()->prepare(
        'SELECT product_title, variant_label, unit_price, quantity, line_total
         FROM order_items WHERE order_id = :order_id ORDER BY id'
    );
    $stmt->execute(['order_id' => $orderId]);

    return $stmt->fetchAll();
}

function getOrderStatusHistory(int $orderId): array
{
    $stmt = getDB()->prepare(
        'SELECT previous_status, new_status, admin_email, comment, created_at
         FROM order_status_history WHERE order_id = :order_id ORDER BY id'
    );
    $stmt->execute(['order_id' => $orderId]);

    return $stmt->fetchAll();
}

function getOrderStockItems(int $orderId, string $state): array
{
    $stmt = getDB()->prepare(
        'SELECT product_id, variant_id, quantity FROM order_items
         WHERE order_id = :order_id AND stock_reservation_state = :state ORDER BY id'
    );
    $stmt->execute(['order_id' => $orderId, 'state' => $state]);

    return $stmt->fetchAll();
}

function updateOrderStockState(int $orderId, string $fromState, string $toState): void
{
    $stmt = getDB()->prepare(
        'UPDATE order_items SET stock_reservation_state = :to_state
         WHERE order_id = :order_id AND stock_reservation_state = :from_state'
    );
    $stmt->execute(['order_id' => $orderId, 'from_state' => $fromState, 'to_state' => $toState]);
}

function updateOrderStatus(int $orderId, string $expectedStatus, string $newStatus): bool
{
    $stmt = getDB()->prepare(
        "UPDATE orders SET status = :new_status, updated_at = datetime('now')
         WHERE id = :order_id AND status = :expected_status"
    );
    $stmt->execute([
        'order_id' => $orderId,
        'expected_status' => $expectedStatus,
        'new_status' => $newStatus,
    ]);

    return $stmt->rowCount() === 1;
}

function insertGuestOrderCancellation(int $orderId, string $previousStatus): void
{
    $stmt = getDB()->prepare(
        'INSERT INTO order_status_history (order_id, previous_status, new_status, comment)
         VALUES (:order_id, :previous_status, :new_status, :comment)'
    );
    $stmt->execute([
        'order_id' => $orderId,
        'previous_status' => $previousStatus,
        'new_status' => 'cancelled',
        'comment' => 'Заказ отменён покупателем.',
    ]);
}

function insertOrderStatusChange(int $orderId, string $previousStatus, string $newStatus, int $adminId, string $comment): void
{
    $stmt = getDB()->prepare(
        "INSERT INTO order_status_history (order_id, previous_status, new_status, admin_user_id, admin_email, comment)
         SELECT :order_id, :previous_status, :new_status, id, email, :comment
         FROM users WHERE id = :admin_id AND role = 'admin'"
    );
    $stmt->execute([
        'order_id' => $orderId,
        'previous_status' => $previousStatus,
        'new_status' => $newStatus,
        'admin_id' => $adminId,
        'comment' => $comment,
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException('Не найден администратор для записи в историю заказа.');
    }
}

function getOrderIdByCheckoutKey(string $checkoutKey): ?int
{
    $stmt = getDB()->prepare('SELECT id FROM orders WHERE checkout_key = :checkout_key');
    $stmt->execute(['checkout_key' => $checkoutKey]);
    $id = $stmt->fetchColumn();

    return $id === false ? null : (int)$id;
}

function insertOrder(string $checkoutKey, array $customer, int $total): ?int
{
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO orders (
            checkout_key, customer_name, customer_phone, customer_email, delivery_method, delivery_city,
            delivery_address, payment_method, customer_comment, items_total
        ) VALUES (
            :checkout_key, :customer_name, :customer_phone, :customer_email, :delivery_method, :delivery_city,
            :delivery_address, :payment_method, :customer_comment, :items_total
        ) ON CONFLICT(checkout_key) DO NOTHING'
    );
    $stmt->execute([
        'checkout_key' => $checkoutKey,
        'customer_name' => $customer['customer_name'],
        'customer_phone' => $customer['customer_phone'],
        'customer_email' => $customer['customer_email'],
        'delivery_method' => $customer['delivery_method'],
        'delivery_city' => $customer['delivery_city'],
        'delivery_address' => $customer['delivery_address'],
        'payment_method' => $customer['payment_method'],
        'customer_comment' => $customer['customer_comment'],
        'items_total' => $total,
    ]);

    return $stmt->rowCount() === 1 ? (int)$pdo->lastInsertId() : null;
}

function insertOrderItems(int $orderId, array $items): void
{
    $stmt = getDB()->prepare(
        'INSERT INTO order_items (order_id, product_id, variant_id, product_title, variant_label, unit_price, quantity,
                                  line_total, stock_reservation_state)
         VALUES (:order_id, :product_id, :variant_id, :product_title, :variant_label, :unit_price, :quantity,
                 :line_total, :stock_reservation_state)'
    );
    foreach ($items as $item) {
        $stmt->execute([
            'order_id' => $orderId,
            'product_id' => $item['product_id'],
            'variant_id' => $item['variant_id'] ?: null,
            'product_title' => $item['title'],
            'variant_label' => $item['variant'],
            'unit_price' => $item['price'],
            'quantity' => $item['quantity'],
            'line_total' => $item['subtotal'],
            'stock_reservation_state' => $item['stock'] === null ? null : 'active',
        ]);
    }
}

function insertInitialOrderStatus(int $orderId): void
{
    $stmt = getDB()->prepare(
        'INSERT INTO order_status_history (order_id, new_status, created_at)
         SELECT id, status, created_at FROM orders WHERE id = :order_id'
    );
    $stmt->execute(['order_id' => $orderId]);
}
