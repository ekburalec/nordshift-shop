<?php

require_once ROOT . 'app/models/orders.php';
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
            $item['title'], $item['variant'],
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

function submitGuestOrder(string $key, array $input): array
{
    if (isset($_SESSION['checkout_orders'][$key])) {
        $_SESSION['checkout_confirmation'] = $_SESSION['checkout_orders'][$key];
        return [];
    }

    $form = $_SESSION['checkout_form'] ?? null;
    if ($form === null || $form['key'] !== $key) {
        return ['form' => 'Форма устарела. Проверьте корзину и подтвердите заказ ещё раз.', 'consent' => 'Подтвердите согласие ещё раз.'];
    }

    $pdo = getDB();
    $pdo->beginTransaction();
    try {
        // Читаем каталог и условия согласия в той же транзакции, что создаёт заказ.
        $orderId = getOrderIdByCheckoutKey($key);
        if ($orderId === null) {
            $cart = getCartView();
            $consentPage = checkoutConsentPage();
            $errors = validateOrderData($input);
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
                $pdo->rollBack();
                return $errors;
            }
            $orderId = saveOrder($key, $input, $cart);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }

    $_SESSION['checkout_orders'][$key] = $orderId;
    $_SESSION['checkout_confirmation'] = $orderId;
    unset($_SESSION['cart'], $_SESSION['checkout_form'], $_SESSION['checkout_retry']);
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

function getGuestCheckoutOrder(int $orderId): array|false
{
    return in_array($orderId, $_SESSION['checkout_orders'] ?? [], true) ? getOrderById($orderId) : false;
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

        if ($adminId === null) {
            insertGuestOrderCancellation($orderId, $expectedStatus);
        } else {
            insertOrderStatusChange($orderId, $expectedStatus, $newStatus, $adminId, $comment);
        }
        $pdo->commit();

        return true;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

/*
Принимает актуальный снимок корзины из getCartView(). Сессией и проверкой
того, какую версию видел покупатель, управляет вызывающий код.
*/
function saveOrder(string $checkoutKey, array $customer, array $cart): int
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

    $pdo = getDB();
    $ownsTransaction = !$pdo->inTransaction();
    if ($ownsTransaction) {
        $pdo->beginTransaction();
    }
    try {
        $orderId = insertOrder($checkoutKey, $customer, $cart['total']);
        if ($orderId !== null) {
            insertOrderItems($orderId, $cart['items']);
            insertInitialOrderStatus($orderId);
        } else {
            $orderId = getOrderIdByCheckoutKey($checkoutKey);
            if ($orderId === null) {
                throw new RuntimeException('Не удалось найти заказ по ключу оформления.');
            }
        }
        if ($ownsTransaction) {
            $pdo->commit();
        }

        return $orderId;
    } catch (Throwable $error) {
        if ($ownsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}
