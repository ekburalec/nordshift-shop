<?php

if (!isPost() || isset($segments[1]) || !verifyCsrfToken($_POST['_csrf'] ?? null)) {
    abort404();
}

require_once ROOT . 'app/services/test-drive.php';
require_once ROOT . 'app/validators/TestDriveValidator.php';

$settings = testDriveSettings();
if ($settings === null) {
    abort404();
}

$key = $_POST['submission_key'] ?? null;
if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/D', $key)) {
    abort404();
}

if (findTestDriveRequestId($key) === null) {
    $input = testDriveInput($_POST);
    $errors = validateTestDriveInput($input, $settings, $_POST['consent_version'] ?? null);
    if ($errors !== []) {
        $input['consent'] = $input['consent'] && !isset($errors['consent']);
        $_SESSION['test_drive_form'] = ['input' => $input, 'errors' => $errors, 'key' => $key];
        redirectTo('#test-drive');
    }

    $input['phone'] = preg_replace('/[ ()-]/', '', $input['phone']);
    $id = createTestDriveRequest($input, $key, $settings['version']);
    if ($id !== null) {
        notifyTestDriveManager($id, $settings['recipient']);
    }
}

unset($_SESSION['test_drive_form']);
setFlash('test_drive_success', 'Заявка принята. Менеджер позвонит вам, чтобы согласовать дату и время.');
redirectTo('#test-drive');
