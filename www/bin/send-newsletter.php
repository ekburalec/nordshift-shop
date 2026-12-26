<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/app.php';
if (is_file(ROOT . 'config/local.php')) {
    require ROOT . 'config/local.php';
}
require ROOT . 'config/database.php';
require ROOT . 'config/mail.php';
require ROOT . 'app/core/db.php';
require ROOT . 'app/core/helpers.php';
require ROOT . 'app/core/error-logger.php';
require ROOT . 'app/services/newsletter.php';
require ROOT . 'app/services/mail.php';
require ROOT . 'app/models/newsletter.php';

[, $mode, $issue, $topic, $subject, $file, $email] = array_pad($argv, 7, null);
$email = $email === null ? null : strtolower(trim($email));
if (!in_array($mode, ['preview', 'send'], true)
    || $issue === null || !preg_match('/\A[a-z0-9][a-z0-9-]{0,63}\z/', $issue)
    || !isset(NEWSLETTER_TOPICS[$topic])
    || $subject === null || trim($subject) === '' || strpbrk($subject, "\r\n") !== false
    || $file === null || !is_file($file) || !is_readable($file)
    || ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL))
    || $argc > 7
) {
    fwrite(STDERR, "php bin/send-newsletter.php preview|send <выпуск> <тема> <тема-письма> <текстовый-файл> [email]\n");
    exit(2);
}

$body = file_get_contents($file);
if ($body === false || trim($body) === '') {
    fwrite(STDERR, "Текст выпуска пуст или недоступен.\n");
    exit(2);
}

if ($mode === 'send') {
    if ($email === null && newsletterSettings() === null) {
        fwrite(STDERR, "Общий выпуск доступен после включения подписки и публикации документов.\n");
        exit(2);
    }
    if (!defined('SITE_URL') || getSmtpConfigError(mailSettings()) !== '' || !mailSettings()['transport_enabled']) {
        fwrite(STDERR, "Для отправки нужны SITE_URL и включённый SMTP с рабочими настройками.\n");
        exit(2);
    }

    $lock = fopen(ROOT . 'storage/temp/newsletter.lock', 'c');
    if ($lock === false || !flock($lock, LOCK_EX | LOCK_NB)) {
        fwrite(STDERR, "Не удалось получить блокировку рассылки.\n");
        exit(2);
    }
}

$lastId = 0;
$count = 0;
$failed = 0;
while ($recipient = nextNewsletterRecipient($issue, NEWSLETTER_TOPICS[$topic]['bit'], $lastId, $email)) {
    $lastId = (int)$recipient['id'];
    if ($mode === 'send') {
        $url = siteUrl() . 'newsletter/unsubscribe?token=' . $recipient['unsubscribe_token'];
        if (!sendMail($recipient['email'], $subject, rtrim($body) . "\n\nОтписаться от рассылки:\n" . $url)) {
            $failed++;
            fwrite(STDERR, "SMTP не принял письмо для подписки № {$lastId}.\n");
            continue;
        }
        recordNewsletterDelivery($issue, $lastId);
    }
    $count++;
}

if ($mode === 'preview') {
    echo "Готовых к отправке подписок: {$count}.\n";
} else {
    echo "Принято SMTP: {$count}. Ошибок: {$failed}.\n";
}
exit($failed > 0 ? 1 : 0);
