<?php
$fieldErrorAttributes = static fn(string $field): string => isset($checkoutErrors[$field])
    ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"' : '';
?>
<section class="cart-page__checkout" aria-labelledby="checkout-title">
    <h2 id="checkout-title">Оформление заказа</h2>
    <a class="btn btn--link" href="<?= HOST ?>cart">Вернуться в корзину</a>
    <?php if ($checkoutErrors !== []): ?>
        <p class="alert alert--error" role="alert"><?= e($checkoutErrors['form'] ?? $checkoutErrors['delivery_quote'] ?? 'Проверьте отмеченные поля.') ?></p>
    <?php endif; ?>
    <form class="checkout-form" action="<?= HOST ?>cart/checkout" method="post" data-checkout-form
        data-delivery-quote-url="<?= HOST ?>cart/delivery-quote">
        <?= csrfField() ?>
        <input type="hidden" name="checkout_key" value="<?= e($checkoutKey) ?>">
        <input type="hidden" name="delivery_quote" value="<?= e($deliveryQuoteToken) ?>">
        <fieldset>
            <legend>Получатель</legend>
            <div class="cart-page__fields">
                <?php foreach ([
                    'customer_first_name' => ['Имя', 'text', 'given-name', ORDER_NAME_PART_LIMIT],
                    'customer_last_name' => ['Фамилия', 'text', 'family-name', ORDER_NAME_PART_LIMIT],
                    'customer_phone' => ['Телефон', 'tel', 'tel', 24],
                    'customer_email' => ['Email', 'email', 'email', 254],
                ] as $field => [$label, $type, $autocomplete, $limit]): ?>
                    <div class="field">
                        <label class="field__label" for="<?= e($field) ?>"><?= e($label) ?></label>
                        <input class="input" id="<?= e($field) ?>" name="<?= e($field) ?>" type="<?= e($type) ?>"
                            autocomplete="<?= e($autocomplete) ?>" maxlength="<?= (int)$limit ?>" required
                            value="<?= e($checkoutInput[$field] ?? '') ?>"<?= $fieldErrorAttributes($field) ?>>
                        <?php if (isset($checkoutErrors[$field])): ?>
                            <p class="field__error" id="<?= e($field) ?>-error"><?= e($checkoutErrors[$field]) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <fieldset>
            <legend>Доставка</legend>
            <div class="field">
                <label class="field__label" for="delivery-method">Способ получения</label>
                <select class="input" id="delivery-method" name="delivery_method" data-delivery-method<?= $fieldErrorAttributes('delivery_method') ?>>
                    <option value="pickup" <?= ($checkoutInput['delivery_method'] ?? '') === 'pickup' ? 'selected' : '' ?>>Самовывоз</option>
                    <option value="transport" <?= ($checkoutInput['delivery_method'] ?? '') === 'transport' ? 'selected' : '' ?>>Транспортная компания</option>
                </select>
                <?php if (isset($checkoutErrors['delivery_method'])): ?>
                    <p class="field__error" id="delivery_method-error"><?= e($checkoutErrors['delivery_method']) ?></p>
                <?php endif; ?>
            </div>
            <div class="cart-page__address" data-delivery-address>
                <p class="field__hint">Заполните адрес для доставки транспортной компанией.</p>
                <?php foreach ([
                    'delivery_city' => ['Населённый пункт', 'address-level2', 120],
                    'delivery_address' => ['Адрес доставки', 'street-address', 300],
                ] as $field => [$label, $autocomplete, $limit]): ?>
                    <div class="field">
                        <label class="field__label" for="<?= e($field) ?>"><?= e($label) ?></label>
                        <input class="input" id="<?= e($field) ?>" name="<?= e($field) ?>" type="text"
                            autocomplete="<?= e($autocomplete) ?>" maxlength="<?= (int)$limit ?>"
                            value="<?= e($checkoutInput[$field] ?? '') ?>"<?= $fieldErrorAttributes($field) ?>>
                        <?php if (isset($checkoutErrors[$field])): ?>
                            <p class="field__error" id="<?= e($field) ?>-error"><?= e($checkoutErrors[$field]) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <fieldset>
            <legend>Оплата</legend>
            <div class="field">
                <label class="field__label" for="payment-method">Способ оплаты</label>
                <select class="input" id="payment-method" name="payment_method"<?= $fieldErrorAttributes('payment_method') ?>>
                    <?php if (!$cart['has_preorder']): ?>
                        <option value="invoice" <?= ($checkoutInput['payment_method'] ?? '') === 'invoice' ? 'selected' : '' ?>>По счёту</option>
                    <?php endif; ?>
                    <option value="on-receipt" <?= ($checkoutInput['payment_method'] ?? '') === 'on-receipt' ? 'selected' : '' ?>>При получении</option>
                </select>
                <?php if (isset($checkoutErrors['payment_method'])): ?>
                    <p class="field__error" id="payment_method-error"><?= e($checkoutErrors['payment_method']) ?></p>
                <?php endif; ?>
            </div>
        </fieldset>
        <div class="field">
            <label class="field__label" for="order-comment">Комментарий к заказу</label>
            <textarea class="input" id="order-comment" name="customer_comment" rows="3" maxlength="1000"<?= $fieldErrorAttributes('customer_comment') ?>><?= e($checkoutInput['customer_comment'] ?? '') ?></textarea>
            <?php if (isset($checkoutErrors['customer_comment'])): ?>
                <p class="field__error" id="customer_comment-error"><?= e($checkoutErrors['customer_comment']) ?></p>
            <?php endif; ?>
        </div>
        <div class="field">
            <label class="field__control" for="order-consent">
                <input id="order-consent" name="consent" value="1" type="checkbox" required
                    <?= !empty($checkoutInput['consent']) ? 'checked' : '' ?><?= $fieldErrorAttributes('consent') ?>>
                Согласен на обработку персональных данных
            </label>
            <?php if (isset($checkoutErrors['consent'])): ?>
                <p class="field__error" id="consent-error"><?= e($checkoutErrors['consent']) ?></p>
            <?php endif; ?>
            <a class="btn btn--link" href="<?= HOST ?>pages/<?= e($consentPage['slug']) ?>" target="_blank" rel="noopener">
                Прочитать условия согласия (в новой вкладке)
            </a>
        </div>
        <button class="btn btn--primary btn--large" type="submit">Подтвердить заказ</button>
    </form>
</section>
