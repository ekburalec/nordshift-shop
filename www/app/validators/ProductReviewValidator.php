<?php

const PRODUCT_REVIEW_BODY_LIMIT = 2000;

function productReviewInput(array $post, string $body): array
{
    return [
        'rating' => is_string($post['rating'] ?? null) ? trim($post['rating']) : '',
        'body' => $body,
        'consent' => ($post['consent'] ?? null) === '1',
    ];
}

function validateProductReview(array $input): array
{
    $errors = [];
    if (!in_array($input['rating'], ['1', '2', '3', '4', '5'], true)) {
        $errors['rating'] = 'Поставьте оценку от 1 до 5.';
    }
    if ($input['body'] === '' || !mb_check_encoding($input['body'], 'UTF-8')
        || str_contains($input['body'], "\0") || mb_strlen($input['body']) > PRODUCT_REVIEW_BODY_LIMIT) {
        $errors['body'] = 'Напишите отзыв длиной до ' . PRODUCT_REVIEW_BODY_LIMIT . ' символов.';
    }
    if (!$input['consent']) {
        $errors['consent'] = 'Подтвердите согласие на публикацию текста и оценки.';
    }
    return $errors;
}

function validProductReviewStatusChange(mixed $from, mixed $to): bool
{
    return ($from === 'pending' && in_array($to, ['published', 'rejected'], true))
        || ($from === 'published' && $to === 'rejected');
}
