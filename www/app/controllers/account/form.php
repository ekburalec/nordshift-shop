<?php

require_once ROOT . 'app/validators/CustomerAuthValidator.php';
require_once ROOT . 'app/services/customer-registration.php';

$form = $_SESSION['customer_auth_form'][$action] ?? [];
unset($_SESSION['customer_auth_form'][$action]);

$isRegistration = $action === 'register';
$documents = $isRegistration ? customerRegistrationDocuments() : null;

renderTemplate('pages/account/form.tpl', [
    'storefront' => true,
    'isRegistration' => $isRegistration,
    'canRegister' => isset($documents['consent'], $documents['policy']),
    'consentPage' => $documents['consent'] ?? null,
    'policyPage' => $documents['policy'] ?? null,
    'consentVersion' => $documents['version'] ?? '',
    'errors' => $form['errors'] ?? [],
    'email' => $form['email'] ?? '',
    'passwordMinLength' => CUSTOMER_PASSWORD_MIN_LENGTH,
]);
