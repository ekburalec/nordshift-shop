<?php
$addressAction = $editingAddress === null ? 'account/address' : 'account/address/' . (int)$editingAddress['id'] . '/edit';
?>
<section class="storefront-page__section" id="addresses" aria-labelledby="addresses-title">
    <h2 id="addresses-title">Адресная книга</h2>
    <div class="account-profile account-profile--address-book">
        <?php if ($addressMessage !== null): ?>
            <div class="account-profile__feedback" data-part="feedback" role="status">
                <p class="component-feedback component-feedback--success"><?= e($addressMessage) ?></p>
            </div>
        <?php endif; ?>
        <?php if ($addresses === []): ?>
            <p class="account-profile__saved-addresses" data-part="saved_addresses">Сохранённых адресов нет</p>
        <?php else: ?>
            <ul class="account-profile__saved-addresses" data-part="saved_addresses">
                <?php foreach ($addresses as $address): ?>
                    <li class="account-profile__address">
                        <p class="account-profile__address-text"><?= e($address['address']) ?></p>
                        <div class="account-profile__address-actions">
                            <a class="btn btn--ghost" href="<?= HOST ?>account?address=<?= (int)$address['id'] ?>#address-editor"
                               aria-label="Изменить адрес <?= e($address['address']) ?>">Изменить</a>
                            <form method="post" action="<?= HOST ?>account/address/<?= (int)$address['id'] ?>/delete">
                                <?= csrfField() ?>
                                <button class="btn btn--ghost" type="submit"
                                        aria-label="Удалить адрес <?= e($address['address']) ?>">Удалить</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form class="account-profile account-profile--address-book" id="address-editor" method="post" action="<?= HOST . $addressAction ?>">
            <?= csrfField() ?>
            <div class="field">
                <label class="field__label" for="address-value"><?= $editingAddress === null ? 'Новый адрес' : 'Редактировать адрес' ?></label>
                <input class="input" id="address-value" name="address" data-part="address_editor" autocomplete="street-address"
                       maxlength="300" required value="<?= e($addressValue) ?>"<?php if ($addressError !== null): ?> aria-invalid="true" aria-describedby="address-error"<?php endif; ?>>
                <?php if ($addressError !== null): ?>
                    <span class="field__error" id="address-error" role="alert"><?= e($addressError) ?></span>
                <?php endif; ?>
            </div>
            <button class="btn btn--primary" type="submit" data-part="save"><?= $editingAddress === null ? 'Добавить адрес' : 'Сохранить адрес' ?></button>
            <?php if ($editingAddress !== null): ?>
                <div><a class="btn btn--ghost" href="<?= HOST ?>account#addresses">Отмена</a></div>
            <?php endif; ?>
        </form>
    </div>
</section>
