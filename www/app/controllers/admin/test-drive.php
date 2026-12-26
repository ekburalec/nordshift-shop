<?php

requireAdmin();

if (!isGet()) {
    abort404();
}

require_once ROOT . 'app/models/test-drive.php';

renderTemplate('admin/pages/test-drive.tpl', [
    'pageTitle' => 'Заявки на тест-драйв — ' . APP_NAME,
    'requests' => getTestDriveRequests(),
    'notificationLabels' => [
        'pending' => 'Ожидает отправки',
        'sent' => 'Отправлено',
        'failed' => 'Ошибка отправки',
        'disabled' => 'Почта отключена',
    ],
]);
