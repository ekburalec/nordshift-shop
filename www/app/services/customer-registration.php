<?php

require_once ROOT . 'app/models/pages.php';

function customerRegistrationDocuments(): array
{
    $consent = getPublishedNonemptyPage('account-registration-consent');
    $policy = getPublishedNonemptyPage('privacy-policy');
    $snapshot = $consent === null ? null : json_encode([
        'slug' => $consent['slug'],
        'title' => $consent['title'],
        'content' => $consent['content'],
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

    return [
        'consent' => $consent,
        'policy' => $policy,
        'snapshot' => $snapshot,
        'version' => $snapshot === null ? '' : hash('sha256', $snapshot),
    ];
}
