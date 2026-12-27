<?php

require_once ROOT . 'app/models/pages.php';
require_once ROOT . 'app/models/test-drive.php';

function testDriveSettings(): ?array
{
    if (!defined('TEST_DRIVE_ENABLED') || TEST_DRIVE_ENABLED !== true) {
        return null;
    }

    $models = defined('TEST_DRIVE_MODELS') ? TEST_DRIVE_MODELS : [];
    $cities = defined('TEST_DRIVE_CITIES')
        ? TEST_DRIVE_CITIES
        : array_keys(require ROOT . 'config/storefront-cities.php');
    $recipient = defined('TEST_DRIVE_MANAGER_EMAIL') ? TEST_DRIVE_MANAGER_EMAIL : '';
    if ($models === [] || $cities === [] || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        return null;
    }

    $consent = getPublishedNonemptyPage('test-drive-consent');
    $policy = getPublishedNonemptyPage('privacy-policy');
    if ($consent === null || $policy === null) {
        return null;
    }

    return [
        'models' => $models,
        'cities' => $cities,
        'recipient' => $recipient,
        'consent' => $consent['slug'],
        'policy' => $policy['slug'],
        'version' => hash('sha256', serialize([$consent['title'], $consent['content'], $policy['title'], $policy['content']])),
        'today' => (new DateTimeImmutable('today', new DateTimeZone('Asia/Yekaterinburg')))->format('Y-m-d'),
    ];
}

function notifyTestDriveManager(int $id, string $recipient): void
{
    require_once ROOT . 'app/services/mail.php';

    $status = 'failed';
    try {
        $transportEnabled = mailSettings()['transport_enabled'];
        $adminPath = defined('SITE_URL') ? siteUrl() . 'admin/test-drive' : '/admin/test-drive';
        if (sendMail(
            $recipient,
            APP_NAME . ' — заявка на тест-драйв № ' . $id,
            "Поступила заявка на тест-драйв № {$id}. Откройте список заявок в админке:\n"
                . $adminPath
        )) {
            $status = $transportEnabled ? 'sent' : 'disabled';
        }
    } catch (Throwable $exception) {
        app_write_error_log('Mail', 'Не удалось обработать уведомление по заявке № ' . $id, __FILE__, __LINE__);
    }

    updateTestDriveNotificationStatus($id, $status);
}
