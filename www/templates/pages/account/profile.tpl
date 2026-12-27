<section class="storefront-page__section" id="profile" aria-labelledby="profile-title">
    <h2 id="profile-title">Профиль</h2>
    <form class="account-profile account-profile--personal-details" method="post" action="<?= HOST ?>account/profile">
        <?= csrfField() ?>
        <div class="field">
            <label class="field__label" for="profile-name">Имя</label>
            <input class="input" id="profile-name" name="name" data-part="name" autocomplete="name" maxlength="120"
                   value="<?= e($profile['name'] ?? '') ?>"<?php if (isset($profileErrors['name'])): ?> aria-invalid="true" aria-describedby="profile-name-error"<?php endif; ?>>
            <?php if (isset($profileErrors['name'])): ?>
                <span class="field__error" id="profile-name-error" role="alert"><?= e($profileErrors['name']) ?></span>
            <?php endif; ?>
        </div>
        <div class="field">
            <label class="field__label" for="profile-phone">Телефон</label>
            <input class="input" type="tel" id="profile-phone" name="phone" data-part="phone" autocomplete="tel" maxlength="24"
                   value="<?= e($profile['phone'] ?? '') ?>"<?php if (isset($profileErrors['phone'])): ?> aria-invalid="true" aria-describedby="profile-phone-error"<?php endif; ?>>
            <?php if (isset($profileErrors['phone'])): ?>
                <span class="field__error" id="profile-phone-error" role="alert"><?= e($profileErrors['phone']) ?></span>
            <?php endif; ?>
        </div>
        <div class="field">
            <label class="field__label" for="profile-email">Email для входа</label>
            <input class="input" type="email" id="profile-email" data-part="email" value="<?= e($email) ?>" readonly>
        </div>
        <button class="btn btn--primary" type="submit" data-part="save">Сохранить профиль</button>
        <?php if ($profileMessage !== null): ?>
            <div class="account-profile__feedback" data-part="feedback" role="status">
                <p class="component-feedback component-feedback--success"><?= e($profileMessage) ?></p>
            </div>
        <?php endif; ?>
    </form>
</section>
