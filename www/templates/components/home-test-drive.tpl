<section class="storefront-page__section test-drive" id="test-drive" data-test-drive aria-labelledby="test-drive-title">
    <h2 class="test-drive__title storefront-page__section-title" id="test-drive-title">Запишитесь на тест-драйв</h2>
    <?php if ($testDriveSuccess !== null): ?>
        <p class="test-drive__feedback" role="status" tabindex="-1" data-drive-feedback><?= e($testDriveSuccess) ?></p>
        <a class="btn btn--secondary test-drive__restart" href="<?= HOST ?>?test-drive=new#test-drive">Заполнить снова</a>
    <?php else: ?>
        <?php if ($testDriveErrors !== []): ?>
            <div class="test-drive__feedback" role="alert" tabindex="-1" data-drive-feedback>
                <p>Проверьте данные заявки.</p>
                <ul class="test-drive__errors">
                    <?php foreach ($testDriveErrors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <ol class="test-drive__progress" aria-label="Этапы записи" hidden>
            <li class="test-drive__step" data-drive-progress>Шаг 1</li>
            <li class="test-drive__step" data-drive-progress>Шаг 2</li>
        </ol>
        <form class="test-drive__form" method="post" action="<?= HOST ?>test-drive"
            data-drive-initial-step="<?= $testDriveErrors !== [] && !isset($testDriveErrors['model']) && !isset($testDriveErrors['date']) ? 1 : 0 ?>">
            <?= csrfField() ?>
            <input type="hidden" name="submission_key" value="<?= e($testDriveKey) ?>">
            <input type="hidden" name="consent_version" value="<?= e($testDrive['version']) ?>">
            <fieldset class="test-drive__panel" data-drive-panel>
                <legend class="sr-only">Модель и желаемая дата</legend>
                <p data-drive-step-focus tabindex="-1">Укажите модель техники, которую хотите попробовать.</p>
                <div class="test-drive__fields">
                    <div class="field">
                        <label class="field__label" for="drive-model">Модель техники</label>
                        <select class="input" id="drive-model" name="drive-model" required<?= isset($testDriveErrors['model']) ? ' aria-invalid="true"' : '' ?>>
                            <option value="">Выберите модель</option>
                            <?php foreach ($testDrive['models'] as $model): ?>
                                <option value="<?= e($model) ?>"<?= ($testDriveInput['model'] ?? '') === $model ? ' selected' : '' ?>><?= e($model) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label class="field__label" for="drive-date">Желаемая дата</label>
                        <input class="input" id="drive-date" name="drive-date" type="date" required
                            min="<?= e($testDrive['today']) ?>" value="<?= e($testDriveInput['date'] ?? '') ?>"<?= isset($testDriveErrors['date']) ? ' aria-invalid="true"' : '' ?>>
                    </div>
                </div>
                <div class="test-drive__actions" data-drive-controls hidden>
                    <button class="btn btn--primary" type="submit">Далее</button>
                </div>
            </fieldset>
            <fieldset class="test-drive__panel" data-drive-panel>
                <legend class="sr-only">Контактные данные</legend>
                <h3 class="test-drive__heading" data-drive-step-focus tabindex="-1">Укажите свои контакты</h3>
                <div class="test-drive__fields test-drive__fields--contacts">
                    <div class="field">
                        <label class="field__label" for="drive-name">Имя</label>
                        <input class="input" id="drive-name" name="drive-name" type="text" autocomplete="given-name" maxlength="80" required
                            value="<?= e($testDriveInput['name'] ?? '') ?>"<?= isset($testDriveErrors['name']) ? ' aria-invalid="true"' : '' ?>>
                    </div>
                    <div class="field">
                        <label class="field__label" for="drive-phone">Номер телефона</label>
                        <input class="input" id="drive-phone" name="drive-phone" type="tel" autocomplete="tel" maxlength="30" required
                            value="<?= e($testDriveInput['phone'] ?? '') ?>"<?= isset($testDriveErrors['phone']) ? ' aria-invalid="true"' : '' ?>>
                    </div>
                    <div class="field">
                        <label class="field__label" for="drive-city">Город</label>
                        <select class="input" id="drive-city" name="drive-city" autocomplete="address-level2" required<?= isset($testDriveErrors['city']) ? ' aria-invalid="true"' : '' ?>>
                            <option value="">Выберите город</option>
                            <?php foreach ($testDrive['cities'] as $city): ?>
                                <option value="<?= e($city) ?>"<?= ($testDriveInput['city'] ?? '') === $city ? ' selected' : '' ?>><?= e($city) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <p class="test-drive__note">Менеджер перезвонит, чтобы согласовать дату и время тест-драйва.</p>
                <div>
                    <label class="field__control" for="drive-consent">
                        <input id="drive-consent" name="drive-consent" value="1" type="checkbox" required
                            <?= !empty($testDriveInput['consent']) ? 'checked' : '' ?><?= isset($testDriveErrors['consent']) ? ' aria-invalid="true"' : '' ?>>
                        Я даю согласие на обработку персональных данных и ознакомлен с политикой конфиденциальности.
                    </label>
                    <a class="btn btn--link" target="_blank" rel="noopener" href="<?= HOST ?>pages/<?= e($testDrive['consent']) ?>">Текст согласия</a>
                    <a class="btn btn--link" target="_blank" rel="noopener" href="<?= HOST ?>pages/<?= e($testDrive['policy']) ?>">Политика конфиденциальности</a>
                </div>
                <div class="test-drive__actions">
                    <button class="btn btn--secondary" type="button" data-drive-back hidden>Назад</button>
                    <button class="btn btn--primary" type="submit">Записаться</button>
                </div>
            </fieldset>
        </form>
    <?php endif; ?>
</section>
