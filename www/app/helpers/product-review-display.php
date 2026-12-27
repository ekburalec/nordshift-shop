<?php

function productReviewStatusLabels(): array
{
    return ['pending' => 'На модерации', 'published' => 'Опубликован', 'rejected' => 'Отклонён'];
}

function productReviewRatingLabel(int $count, ?float $average): string
{
    if ($count === 0 || $average === null) {
        return 'Нет оценок';
    }
    return number_format($average, 1, ',', '') . ' из 5 · ' . $count . ' ' . pluralRu($count, 'отзыв', 'отзыва', 'отзывов');
}
