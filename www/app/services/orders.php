<?php

require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/models/products.php';
require_once ROOT . 'app/services/order-notifications.php';
require_once ROOT . 'app/validators/OrderValidator.php';

function checkoutConsentPage(): ?array
{
    require_once ROOT . 'app/models/pages.php';

    $page = getPageBySlug('order-checkout-consent');
    return $page && $page['status'] === 'published' && trim($page['content']) !== '' ? $page : null;
}

function checkoutSnapshot(array $cart, array $consentPage): array
{
    return [
        'items' => array_map(static fn(array $item): array => [
            $item['product_id'], $item['variant_id'], $item['quantity'], $item['price'],
            $item['title'], $item['variant'], $item['is_preorder'], $item['category_id'],
        ], $cart['items']),
        'consent' => hash('sha256', serialize([$consentPage['id'], $consentPage['title'], $consentPage['content']])),
    ];
}

function checkoutFormKey(array $cart, array $consentPage): string
{
    $snapshot = checkoutSnapshot($cart, $consentPage);
    if (($_SESSION['checkout_form']['snapshot'] ?? null) !== $snapshot) {
        $_SESSION['checkout_form'] = ['key' => bin2hex(random_bytes(32)), 'snapshot' => $snapshot];
    }
    return $_SESSION['checkout_form']['key'];
}

function rememberCheckoutDelivery(array $input, ?array $quote): string
{
    $token = bin2hex(random_bytes(16));
    $quotes = &$_SESSION['checkout_form']['delivery_quotes'];
    $quotes ??= [];
    $quotes[$token] = [
        'city' => $input['delivery_city'],
        'address' => $input['delivery_address'],
        'terms' => $quote === null ? ['status' => 'manual'] : ['status' => 'quoted'] + $quote,
    ];
    $quotes = array_slice($quotes, -16, preserve_keys: true);

    return $token;
}

function checkoutDeliveryTerms(array $form, array $input): ?array
{
    if ($input['delivery_method'] === 'pickup') {
        return ['status' => 'pickup', 'cost_kopecks' => 0];
    }

    $token = $input['delivery_quote'] ?? '';
    $quote = $form['delivery_quotes'][$token] ?? null;
    if ($quote === null || $quote['city'] !== $input['delivery_city'] || $quote['address'] !== $input['delivery_address']) {
        return null;
    }

    return $quote['terms'];
}

function submitOrder(string $key, array $input, ?int $customerUserId): array
{
    if (isset($_SESSION['checkout_orders'][$key])) {
        $orderId = $_SESSION['checkout_orders'][$key];
        if (!getSessionCheckoutOrder($orderId)) {
            return ['form' => 'Откройте корзину и оформите заказ заново.'];
        }
        $_SESSION['checkout_confirmation'] = $orderId;
        return [];
    }

    $form = $_SESSION['checkout_form'] ?? null;
    if ($form === null || $form['key'] !== $key) {
        return ['form' => 'Форма устарела. Проверьте корзину и подтвердите заказ ещё раз.', 'consent' => 'Подтвердите согласие ещё раз.'];
    }

    $createdOrder = false;
    $pdo = getDB();
    // Получаем право записи до чтения остатков. Следующее оформление увидит уже записанный резерв.
    $pdo->exec('BEGIN IMMEDIATE');
    try {
        // Читаем каталог и условия согласия в той же транзакции, что создаёт заказ.
        $orderId = getOrderIdByCheckoutKey($key);
        if ($orderId === null) {
            $cart = getCartView();
            $consentPage = checkoutConsentPage();
            $errors = validateOrderData($input);
            if ($cart['has_preorder'] && $input['payment_method'] !== 'on-receipt') {
                $errors['payment_method'] = 'Предзаказ оплачивается при получении.';
            }
            if ($cart['items'] === [] || $cart['has_unavailable']) {
                $errors['form'] = 'Проверьте корзину перед оформлением заказа.';
            } elseif ($consentPage === null) {
                $errors['form'] = 'Оформление временно недоступно.';
                $errors['consent'] = 'Условия согласия сейчас недоступны.';
            } else {
                $snapshot = checkoutSnapshot($cart, $consentPage);
                if ($form['snapshot']['items'] !== $snapshot['items']) {
                    $errors['form'] = 'Состав корзины или цены изменились. Проверьте заказ и подтвердите его ещё раз.';
                }
                if ($form['snapshot']['consent'] !== $snapshot['consent']) {
                    $errors['consent'] = 'Условия согласия обновились. Прочитайте их и подтвердите согласие ещё раз.';
                }
            }

            if ($errors !== []) {
                $pdo->exec('ROLLBACK');
                return $errors;
            }
            $delivery = checkoutDeliveryTerms($form, $input);
            if ($delivery === null) {
                $pdo->exec('ROLLBACK');
                return ['delivery_quote' => 'Проверьте актуальные условия доставки и подтвердите заказ ещё раз.'];
            }
            $orderId = saveOrder($key, $input, $cart, $delivery, $customerUserId);
            $createdOrder = true;
        }
        $pdo->exec('COMMIT');
    } catch (Throwable $error) {
        $pdo->exec('ROLLBACK');
        throw $error;
    }

    $_SESSION['checkout_orders'][$key] = $orderId;
    $_SESSION['checkout_confirmation'] = $orderId;
    unset($_SESSION['cart'], $_SESSION['checkout_form'], $_SESSION['checkout_retry']);

    if ($createdOrder) {
        sendOrderConfirmation($orderId);
    }

    return [];
}

function allowedOrderStatusTransitions(string $status, string $deliveryMethod): array
{
    return match ($status) {
        'new' => ['processing', 'cancelled'],
        'processing' => [$deliveryMethod === 'pickup' ? 'completed' : 'shipped', 'cancelled'],
        'shipped' => ['completed'],
        default => [],
    };
}

function getSessionCheckoutOrder(int $orderId): array|false
{
    if (!in_array($orderId, $_SESSION['checkout_orders'] ?? [], true)) {
        return false;
    }

    $order = getOrderById($orderId);
    if ($order && $order['customer_user_id'] !== null
        && (!isCustomer() || currentUserId() !== (int)$order['customer_user_id'])) {
        return false;
    }

    return $order;
}

function canGuestCancelOrder(string $status): bool
{
    return in_array($status, ['new', 'processing', 'shipped'], true);
}

function cancelGuestOrder(array $order): ?string
{
    if ($order['status'] === 'cancelled') {
        return null;
    }
    if (!canGuestCancelOrder($order['status'])) {
        return 'Полученный заказ нельзя отменить.';
    }

    return persistOrderStatusChange((int)$order['id'], $order['status'], 'cancelled', null, '')
        ? null : 'Статус заказа изменился. Проверьте его перед отменой.';
}

function changeOrderStatus(array $order, string $expectedStatus, string $newStatus, int $adminId, string $comment): ?string
{
    $conflict = 'Статус уже изменился. Проверьте текущий статус заказа.';
    if ($order['status'] !== $expectedStatus) {
        return $conflict;
    }

    if (!in_array($newStatus, allowedOrderStatusTransitions($expectedStatus, $order['delivery_method']), true)) {
        return 'Этот переход недоступен для текущего статуса и способа получения.';
    }

    return persistOrderStatusChange((int)$order['id'], $expectedStatus, $newStatus, $adminId, $comment)
        ? null : $conflict;
}

function persistOrderStatusChange(int $orderId, string $expectedStatus, string $newStatus, ?int $adminId, string $comment): bool
{
    $pdo = getDB();
    $pdo->beginTransaction();
    try {
        // Первой операцией в транзакции сверяем статус и записываем новый.
        if (!updateOrderStatus($orderId, $expectedStatus, $newStatus)) {
            $pdo->rollBack();
            return false;
        }

        if ($newStatus === 'cancelled' && $expectedStatus !== 'shipped') {
            updateOrderStockState($orderId, 'active', 'released');
            updateOrderStockState($orderId, null, 'released');
        } elseif ($newStatus === 'shipped' || ($newStatus === 'completed' && $expectedStatus === 'processing')) {
            $items = getOrderStockItems($orderId, 'active');
            adjustOrderStock($items, returning: false);
            updateOrderStockState($orderId, 'active', 'consumed');
            $preorders = getOrderStockItems($orderId, null);
            foreach ($preorders as $item) {
                $availability = getProductStockAvailability($item['product_id'], $item['variant_id']);
                if (($availability['available_stock'] ?? 0) < $item['quantity']) {
                    throw new DomainException('Дождитесь поступления свободного остатка для предзаказа.');
                }
            }
            adjustOrderStock($preorders, returning: false);
            updateOrderStockState($orderId, null, 'consumed');
        }

        if ($adminId === null) {
            insertGuestOrderCancellation($orderId, $expectedStatus);
        } else {
            insertOrderStatusChange($orderId, $expectedStatus, $newStatus, $adminId, $comment);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }

    sendOrderStatusNotification($orderId, $newStatus);

    return true;
}

function returnCancelledOrderStock(int $orderId, int $adminId): ?string
{
    $pdo = getDB();
    $pdo->beginTransaction();
    try {
        // Сначала получаем право записи и проверяем статус, затем читаем списанные позиции.
        if (!updateOrderStatus($orderId, 'cancelled', 'cancelled')) {
            $pdo->rollBack();
            return 'Возврат в остаток доступен только для отменённого заказа.';
        }

        $items = getOrderStockItems($orderId, 'consumed');
        if ($items === []) {
            $pdo->rollBack();
            return 'В этом заказе нет товаров, ожидающих возврата в остаток.';
        }

        adjustOrderStock($items, returning: true);
        updateOrderStockState($orderId, 'consumed', 'released');
        insertOrderStatusChange($orderId, 'cancelled', 'cancelled', $adminId, 'Товары возвращены в остаток.');
        $pdo->commit();

        return null;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function adjustOrderStock(array $items, bool $returning): void
{
    foreach ($items as $item) {
        $quantity = $returning ? $item['quantity'] : -$item['quantity'];
        if (!adjustProductStock($item['product_id'], $item['variant_id'], $quantity)) {
            throw new DomainException('Проверьте наличие товара, варианта и физический остаток в каталоге.');
        }
    }
}

/*
Принимает актуальный снимок из getCartView().
Вызывающий код проверяет остатки и сохраняет заказ в одной транзакции записи.
*/
function saveOrder(string $checkoutKey, array $customer, array $cart, array $delivery, ?int $customerUserId): int
{
    if ($checkoutKey === '' || validateOrderData($customer) !== [] || $cart['items'] === [] || $cart['has_unavailable']) {
        throw new InvalidArgumentException('Данные заказа или состав корзины некорректны.');
    }

    if (isset($customer['customer_first_name'], $customer['customer_last_name'])) {
        $customer['customer_name'] = $customer['customer_first_name'] . ' ' . $customer['customer_last_name'];
    }
    $customer['customer_comment'] ??= '';
    if ($customer['delivery_method'] === 'pickup') {
        $customer['delivery_city'] = '';
        $customer['delivery_address'] = '';
    }

    $orderId = insertOrder($checkoutKey, $customer, $cart['total'], $delivery, $customerUserId);
    if ($orderId === null) {
        throw new RuntimeException('Заказ с этим ключом уже существует.');
    }
    insertOrderItems($orderId, $cart['items']);
    insertInitialOrderStatus($orderId);

    return $orderId;
}
