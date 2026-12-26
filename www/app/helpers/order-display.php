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
