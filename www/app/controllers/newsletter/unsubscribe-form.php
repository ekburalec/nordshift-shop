<?php

if (!isGet()) {
    abort404();
}

require_once ROOT . 'app/models/newsletter.php';

header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$token = $_GET['token'] ?? null;
$subscription = is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token)
    ? findNewsletterSubscriptionByToken($token)
    : null;
$success = getFlash('newsletter_unsubscribed');

renderTemplate('pages/newsletter/unsubscribe.tpl', [
    'token' => is_string($token) ? $token : '',
    'canUnsubscribe' => $subscription !== null && $subscription['unsubscribed_at'] === null,
    'unsubscribed' => ($subscription['unsubscribed_at'] ?? null) !== null || ($token === null && $success !== null),
]);
