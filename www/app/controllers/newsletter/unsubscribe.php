<?php

if (!isPost() || !verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

require_once ROOT . 'app/models/newsletter.php';

$token = $_POST['token'] ?? null;
if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token) || findNewsletterSubscriptionByToken($token) === null) {
    abort404();
}

header('Referrer-Policy: no-referrer');
unsubscribeNewsletter($token);
setFlash('newsletter_unsubscribed', 'Вы отписались от рассылки.');
redirectTo('newsletter/unsubscribe');
