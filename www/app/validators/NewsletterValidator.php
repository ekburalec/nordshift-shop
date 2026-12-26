<?php

require_once ROOT . 'app/services/newsletter.php';

function newsletterInput(array $post): array
{
    $email = $post['email'] ?? '';
    $topics = $post['topics'] ?? [];

    return [
        'email' => is_string($email) ? strtolower(trim($email)) : '',
        'topics' => is_array($topics) ? array_values(array_filter($topics, 'is_string')) : [],
        'validTopics' => is_array($topics) && count(array_filter($topics, 'is_string')) === count($topics),
        'personal' => ($post['personal'] ?? null) === '1',
        'mailing' => ($post['mailing'] ?? null) === '1',
    ];
}

function validateNewsletterInput(array $input, array $post, array $versions): array
{
    $errors = [];
    if (strlen($input['email']) > 254 || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email.';
    }
    if (!$input['validTopics'] || $input['topics'] === [] || array_diff($input['topics'], array_keys(NEWSLETTER_TOPICS)) !== []) {
        $errors['topics'] = 'Выберите хотя бы одну тему из списка.';
    }
    foreach ($versions as $consent => $version) {
        if (($post[$consent . '_version'] ?? null) !== $version) {
            $errors[$consent] = 'Документ обновился. Ознакомьтесь с ним и подтвердите согласие.';
        } elseif (!$input[$consent]) {
            $errors[$consent] = 'Подтвердите согласие.';
        }
    }

    return $errors;
}
