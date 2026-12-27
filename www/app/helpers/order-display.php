<?php

function orderStatusLabels(): array
{
    return [
        'new' => 'Новый',
        'processing' => 'В обработке',
        'shipped' => 'Передан в доставку',
        'completed' => 'Завершён',
        'cancelled' => 'Отменён',
    ];
}

function orderPaymentLabels(): array
{
    return [
        'invoice' => 'По счёту',
        'on-receipt' => 'При получении',
    ];
}

function formatOrderDate(string $utcDate): string
{
    return date('d.m.Y, H:i', strtotime($utcDate . ' UTC'));
}

const ORDER_DELIVERY_PREORDER_NOTE = 'Срок перевозки отсчитывается после готовности всех позиций к отправке.';

function formatPekDeliveryQuote(int $costKopecks, int $daysMin, int $daysMax): string
{
    $days = $daysMin === $daysMax ? (string)$daysMin : $daysMin . '–' . $daysMax;
    $kopecks = $costKopecks % 100;
    $amount = number_format(intdiv($costKopecks, 100), 0, '', ' ');
    if ($kopecks !== 0) {
        $amount .= ',' . str_pad((string)$kopecks, 2, '0', STR_PAD_LEFT);
    }
    return 'ПЭК · ' . $amount . ' ' . APP_CURRENCY_SYMBOL . ' · ' . $days . ' сут.';
}

function orderDeliveryTermsLabel(array $order): ?string
{
    return match ($order['delivery_status']) {
        'pickup' => formatPrice(0),
        'quoted' => formatPekDeliveryQuote(
            (int)$order['delivery_cost_kopecks'], (int)$order['delivery_days_min'], (int)$order['delivery_days_max']
        ),
        default => $order['delivery_method'] === 'transport' ? 'По согласованию' : null,
    };
}

function orderDeliveryPreorderNote(array $order): ?string
{
    return $order['delivery_method'] === 'transport' && $order['has_preorder'] && $order['delivery_status'] !== null
        ? ORDER_DELIVERY_PREORDER_NOTE : null;
}
