<?php $pageTitle = ($checkout ? 'Оформление заказа' : 'Корзина') . ' — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page storefront-page--inner" id="main">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?= HOST ?>">Главная</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <?php if ($checkout): ?>
            <a href="<?= HOST ?>cart">Корзина</a>
            <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
            <span aria-current="page">Оформление заказа</span>
        <?php else: ?>
            <span aria-current="page">Корзина</span>
        <?php endif; ?>
    </nav>
    <div class="storefront-page__heading"><h1>Корзина</h1></div>
    <div class="cart-page__layout"<?= $checkout ? ' data-checkout-layout' : '' ?>>
        <?php if ($checkoutKey !== null): ?>
            <?php include ROOT . 'templates/components/checkout-form.tpl'; ?>
        <?php else: ?>
        <section aria-labelledby="cart-items-title">
            <h2 class="visually-hidden" id="cart-items-title">Товары в корзине</h2>
            <?php if ($checkout): ?>
                <p class="alert alert--warning" role="status"><?= e($checkoutErrors['form'] ?? match (true) {
                    $cart['items'] === [] => 'Добавьте товары в корзину, чтобы оформить заказ.',
                    $cart['has_unavailable'] => 'Исправьте отмеченные позиции, чтобы оформить заказ.',
                    default => 'Оформление временно недоступно.',
                }) ?></p>
                <a class="btn btn--link" href="<?= HOST ?>cart">Вернуться в корзину</a>
            <?php endif; ?>
            <?php include ROOT . 'templates/components/cart-items.tpl'; ?>
            <?php if ($cart['items'] !== []): ?>
                <a class="btn btn--link cart-page__feedback" href="<?= HOST ?>catalog">Продолжить покупки</a>
            <?php endif; ?>
        </section>
        <?php endif; ?>
        <?php if ($cart['items'] !== []): ?>
            <aside class="cart-summary cart-page__summary" aria-labelledby="cart-summary-title">
                <h2 id="cart-summary-title">Ваш заказ</h2>
                <dl>
                    <?php if ($checkoutKey !== null): ?>
                        <?php foreach ($cart['items'] as $item): ?>
                            <div>
                                <dt><?= e($item['title']) ?><?php if ($item['variant'] !== ''): ?>, <?= e($item['variant']) ?><?php endif; ?>, <?= (int)$item['quantity'] ?> шт.<?= $item['is_preorder'] ? ' · Предзаказ' : '' ?></dt>
                                <dd><?= e(formatPrice($item['subtotal'])) ?></dd>
                            </div>
                        <?php endforeach; ?>
                        <div>
                            <dt>Доставка</dt>
                            <dd data-summary-delivery aria-live="polite"><?= e(($checkoutInput['delivery_method'] ?? '') === 'transport'
                                ? 'По согласованию' : formatPrice(0)) ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="cart-page__total">
                        <dt><?= $cart['has_unavailable'] ? 'Доступные товары' : 'Итого за товары' ?></dt>
                        <dd><?= e(formatPrice($cart['total'])) ?></dd>
                    </div>
                </dl>
                <?php if ($checkoutKey !== null): ?>
                    <?php if ($cart['has_preorder']): ?>
                        <p class="field__hint">Заказ будет готов целиком после поступления позиций под предзаказ. Срок уточнит менеджер.</p>
                        <p class="field__hint" data-delivery-preorder hidden>Срок перевозки отсчитывается после готовности всех позиций к отправке.</p>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if (!$checkout): ?>
                    <?php if ($consentPage === null): ?>
                        <button class="btn btn--primary btn--full-width" type="button" disabled>Оформить заказ</button>
                        <?php if (!$cart['has_unavailable']): ?>
                            <p class="field__hint">Приём заказов пока недоступен.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <a class="btn btn--primary btn--full-width" href="<?= HOST ?>cart?checkout=1">Оформить заказ</a>
                    <?php endif; ?>
                <?php endif; ?>
            </aside>
        <?php endif; ?>
    </div>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
