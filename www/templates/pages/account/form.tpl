<?php
$heading = $isRegistration ? 'Создать аккаунт' : 'Войти в аккаунт';
$pageTitle = $heading . ' — ' . APP_NAME;
$pageDescription = $isRegistration ? 'Регистрация покупателя NORDSHIFT.' : 'Вход в личный кабинет NORDSHIFT.';
$formPath = $isRegistration ? 'account/register' : 'account/login';
?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page storefront-page--inner" id="main">
    <div class="storefront-page__heading">
        <h1><?= e($heading) ?></h1>
    </div>
    <form class="auth-form" method="post" action="<?= HOST . e($formPath) ?>">
        <?= csrfField() ?>
        <?php if (isset($errors['form'])): ?>
            <p class="field__error" role="alert"><?= e($errors['form']) ?></p>
        <?php elseif ($isRegistration && !$canRegister): ?>
            <p class="field__error" role="status">Регистрация временно недоступна.</p>
        <?php endif; ?>
        <div class="field">
            <label class="field__label" for="account-email">Email</label>
            <input class="input" id="account-email" name="email" type="email" autocomplete="username"
                value="<?= e($email) ?>" maxlength="254" required
                <?php if (isset($errors['email'])): ?>aria-invalid="true" aria-describedby="account-email-error"<?php endif; ?>>
            <?php if (isset($errors['email'])): ?>
                <p class="field__error" id="account-email-error" role="alert"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>
        <div class="field">
            <label class="field__label" for="account-password">Пароль</label>
            <input class="input" id="account-password" name="password" type="password" required
                autocomplete="<?= $isRegistration ? 'new-password' : 'current-password' ?>"
                <?php if ($isRegistration): ?>minlength="<?= (int)$passwordMinLength ?>"<?php endif; ?>
                <?php if (isset($errors['password'])): ?>aria-invalid="true" aria-describedby="account-password-error"
                <?php elseif ($isRegistration): ?>aria-describedby="account-password-hint"<?php endif; ?>>
            <?php if (isset($errors['password'])): ?>
                <p class="field__error" id="account-password-error" role="alert"><?= e($errors['password']) ?></p>
            <?php elseif ($isRegistration): ?>
                <p class="field__hint" id="account-password-hint">Не менее <?= (int)$passwordMinLength ?> символов.</p>
            <?php endif; ?>
        </div>
        <?php if ($isRegistration): ?>
            <div class="field">
                <label class="field__label" for="account-password-confirm">Повторите пароль</label>
                <input class="input" id="account-password-confirm" name="password_confirm" type="password"
                    autocomplete="new-password" required
                    <?php if (isset($errors['password_confirm'])): ?>aria-invalid="true" aria-describedby="account-password-confirm-error"<?php endif; ?>>
                <?php if (isset($errors['password_confirm'])): ?>
                    <p class="field__error" id="account-password-confirm-error" role="alert"><?= e($errors['password_confirm']) ?></p>
                <?php endif; ?>
            </div>
            <div class="field">
                <?php if ($canRegister): ?>
                    <input type="hidden" name="consent_version" value="<?= e($consentVersion) ?>">
                <?php endif; ?>
                <label class="field__control" for="account-consent">
                    <input id="account-consent" name="consent" type="checkbox" value="1"
                        <?php if (!$canRegister): ?>disabled
                        <?php else: ?>required
                            <?php if (isset($errors['consent'])): ?>aria-invalid="true" aria-describedby="account-consent-error"<?php endif; ?>
                        <?php endif; ?>>
                    Согласен на обработку персональных данных для создания и ведения личного кабинета
                </label>
                <?php if ($canRegister && isset($errors['consent'])): ?>
                    <p class="field__error" id="account-consent-error" role="alert"><?= e($errors['consent']) ?></p>
                <?php endif; ?>
                <?php if ($consentPage !== null || $policyPage !== null): ?>
                    <div class="auth-form__links">
                        <?php if ($consentPage !== null): ?>
                            <a class="nav__link" href="<?= HOST ?>pages/<?= e($consentPage['slug']) ?>" target="_blank" rel="noopener">
                                Текст согласия (в новой вкладке)
                            </a>
                        <?php endif; ?>
                        <?php if ($policyPage !== null): ?>
                            <a class="nav__link" href="<?= HOST ?>pages/<?= e($policyPage['slug']) ?>" target="_blank" rel="noopener">
                                Политика конфиденциальности (в новой вкладке)
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <button class="btn btn--primary" type="submit"<?= $isRegistration && !$canRegister ? ' disabled' : '' ?>>
            <?= e($heading) ?>
        </button>
        <div class="auth-form__links">
            <?php if ($isRegistration): ?>
                <a class="nav__link" href="<?= HOST ?>account/login">Уже есть аккаунт? Войти</a>
            <?php else: ?>
                <a class="nav__link" href="<?= HOST ?>account/register">Зарегистрироваться</a>
            <?php endif; ?>
        </div>
    </form>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
