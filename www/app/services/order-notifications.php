<?php

require_once ROOT . 'app/helpers/order-display.php';
require_once ROOT . 'app/models/orders.php';
require_once ROOT . 'app/services/mail.php';

function sendOrderConfirmation(int $orderId): void
{
    try {
        $order = getOrderById($orderId);
        if ($order === false) {
            throw new RuntimeException('Заказ не найден.');
        }

        $subject = APP_NAME . ': заказ №' . $orderId . ' оформлен';
        $lines = ['Ваш заказ №' . $orderId . ' оформлен.', '', 'Состав заказа:'];
        foreach (getOrderItems($orderId) as $item) {
            $title = $item['product_title'];
            if ($item['variant_label'] !== '') {
                $title .= ' (' . $item['variant_label'] . ')';
            }
            if ($item['is_preorder']) {
                $title .= ' · Предзаказ';
            }
            $lines[] = $title . ' — ' . $item['quantity'] . ' шт. × ' . formatPrice($item['unit_price'])
                . ' = ' . formatPrice($item['line_total']);
        }

        $isTransport = $order['delivery_method'] === 'transport';
        $lines[] = '';
        $lines[] = 'Сумма товаров: ' . formatPrice($order['items_total']);
        $lines[] = 'Способ получения: ' . ($isTransport ? 'Транспортная компания' : 'Самовывоз');
        $lines[] = 'Способ оплаты: ' . orderPaymentLabels()[$order['payment_method']];
        if ($order['has_preorder']) {
            $lines[] = 'Заказ будет готов целиком после поступления позиций под предзаказ. Срок уточнит менеджер.';
        }
        $deliveryLabel = orderDeliveryTermsLabel($order);
        if ($deliveryLabel !== null) {
            $lines[] = 'Доставка: ' . $deliveryLabel;
        }
        $deliveryNote = orderDeliveryPreorderNote($order);
        if ($deliveryNote !== null) {
            $lines[] = $deliveryNote;
        }

        sendMail($order['customer_email'], $subject, implode("\n", $lines));
    } catch (Throwable $error) {
        app_write_error_log(
            'Mail',
            'Не удалось отправить подтверждение заказа №' . $orderId . ': ' . $error->getMessage(),
            $error->getFile(),
            $error->getLine()
        );
    }
}

function sendOrderStatusNotification(int $orderId, string $newStatus): void
{
    try {
        $order = getOrderById($orderId);
        if ($order === false) {
            throw new RuntimeException('Заказ не найден.');
        }

        $statusLabel = orderStatusLabels()[$newStatus];
        $subject = APP_NAME . ': изменился статус заказа №' . $orderId;
        $body = 'Новый статус заказа №' . $orderId . ': ' . $statusLabel . '.';

        sendMail($order['customer_email'], $subject, $body);
    } catch (Throwable $error) {
        app_write_error_log(
            'Mail',
            'Не удалось отправить уведомление о статусе заказа №' . $orderId . ': ' . $error->getMessage(),
            $error->getFile(),
            $error->getLine()
        );
    }
}
