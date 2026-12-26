<?php

if (!isPost() || !verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

require_once ROOT . 'app/validators/NewsletterValidator.php';
require_once ROOT . 'app/models/newsletter.php';

$settings = newsletterSettings();
if ($settings === null) {
    abort404();
}

$input = newsletterInput($_POST);
$errors = validateNewsletterInput($input, $_POST, $settings['versions']);
if ($errors !== []) {
    foreach ($settings['versions'] as $consent => $version) {
        $input[$consent] = $input[$consent] && !isset($errors[$consent]);
    }
    $input['email'] = substr($input['email'], 0, 254);
    $input['topics'] = array_values(array_intersect(array_keys(NEWSLETTER_TOPICS), $input['topics']));
    $_SESSION['newsletter_form'] = ['input' => $input, 'errors' => $errors];
    redirectTo('#newsletter');
}

$topics = array_intersect_key(NEWSLETTER_TOPICS, array_flip($input['topics']));
saveNewsletterSubscription($input['email'], array_sum(array_column($topics, 'bit')), $settings['versions'], bin2hex(random_bytes(32)));

unset($_SESSION['newsletter_form']);
setFlash('newsletter_success', 'Подписка сохранена.');
redirectTo('#newsletter');
