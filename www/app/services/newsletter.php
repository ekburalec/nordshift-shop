<?php

require_once ROOT . 'app/models/pages.php';

// Биты тем хранятся в БД. При изменении списка не переиспользовать старые значения.
const NEWSLETTER_TOPICS = [
    'equipment' => ['label' => 'Техника', 'bit' => 1],
    'hunting' => ['label' => 'Охота', 'bit' => 2],
    'fishing' => ['label' => 'Рыбалка', 'bit' => 4],
    'tourism' => ['label' => 'Туризм', 'bit' => 8],
];

function newsletterSettings(): ?array
{
    if (!defined('NEWSLETTER_ENABLED') || NEWSLETTER_ENABLED !== true) {
        return null;
    }

    $policy = getPublishedNonemptyPage('privacy-policy');
    $personal = getPublishedNonemptyPage('newsletter-personal-consent');
    $mailing = getPublishedNonemptyPage('newsletter-mailing-consent');
    if ($policy === null || $personal === null || $mailing === null) {
        return null;
    }

    // Изменение политики обновляет версию согласия на обработку данных.
    return [
        'policy' => $policy['slug'],
        'personal' => $personal['slug'],
        'mailing' => $mailing['slug'],
        'versions' => [
            'personal' => hash('sha256', serialize([$personal['title'], $personal['content'], $policy['title'], $policy['content']])),
            'mailing' => hash('sha256', serialize([$mailing['title'], $mailing['content']])),
        ],
    ];
}
