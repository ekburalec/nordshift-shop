<?php $pageTitle = 'Заказ № ' . (int)$order['id'] . ' — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page storefront-page--inner" id="main">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?= HOST ?>">Главная</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <a href="<?= HOST ?>cart">Корзина</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <span aria-current="page">Заказ</span>
    </nav>
    <section class="cart-page__success" aria-labelledby="order-success-title">
        <h1 id="order-success-title">Заказ №&nbsp;<?= (int)$order['id'] ?></h1>
        <p>Статус заказа — <strong><?= e($statusLabel) ?></strong></p>
        <?php if ($cancelError !== null): ?>
            <p class="alert alert--error" role="alert"><?= e($cancelError) ?></p>
        <?php endif; ?>
        <div class="cart-page__layout cart-page__confirmation-layout">
            <div>
                <section class="order-page__section" aria-labelledby="order-products-title">
                    <h2 id="order-products-title">Состав заказа</h2>
                    <dl class="order-page__facts">
                        <?php foreach ($items as $item): ?>
                            <div>
                                <dt>
                                    <strong><?= e($item['product_title']) ?></strong><?= $item['is_preorder'] ? ' · Предзаказ' : '' ?><br>
                                    <span class="field__hint">
                                        <?php if ($item['variant_label'] !== ''): ?><?= e($item['variant_label']) ?>, <?php endif; ?>
                                        <?= (int)$item['quantity'] ?> шт. по <?= e(formatPrice((int)$item['unit_price'])) ?>
                                    </span>
                                </dt>
                                <dd><?= e(formatPrice((int)$item['line_total'])) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </section>
                <section class="order-page__section" aria-labelledby="order-receipt-title">
                    <h2 id="order-receipt-title">Получатель и доставка</h2>
                    <dl class="order-page__facts">
                        <div><dt>Имя и фамилия</dt><dd><?= e($order['customer_name']) ?></dd></div>
                        <div><dt>Телефон</dt><dd><?= e($order['customer_phone']) ?></dd></div>
                        <div><dt>Email</dt><dd><?= e($order['customer_email']) ?></dd></div>
                        <div><dt>Способ получения</dt><dd><?= $isTransport ? 'Транспортная компания' : 'Самовывоз' ?></dd></div>
                        <?php if ($isTransport): ?>
                            <div><dt>Адрес доставки</dt><dd><?= e($order['delivery_city'] . ', ' . $order['delivery_address']) ?></dd></div>
                        <?php endif; ?>
                        <div><dt>Способ оплаты</dt><dd><?= e($paymentLabel) ?></dd></div>
                        <?php if ($order['customer_comment'] !== ''): ?>
                            <div><dt>Комментарий</dt><dd><?= e($order['customer_comment']) ?></dd></div>
                        <?php endif; ?>
                    </dl>
                </section>
            </div>
            <aside class="cart-summary cart-page__summary" aria-labelledby="order-summary-title">
                <h2 id="order-summary-title">Итог заказа</h2>
                <dl>
                    <div><dt>Итого за товары</dt><dd><?= e(formatPrice((int)$order['items_total'])) ?></dd></div>
                    <?php if ($deliveryLabel !== null): ?>
                        <div><dt>Доставка</dt><dd><?= e($deliveryLabel) ?></dd></div>
                    <?php endif; ?>
                </dl>
                <?php if ($deliveryNote !== null): ?>
                    <p class="field__hint"><?= e($deliveryNote) ?></p>
                <?php endif; ?>
                <a class="btn btn--primary" href="<?= HOST ?>catalog">Вернуться в каталог</a>
                <?php if ($canCancel): ?>
                    <details class="cart-page__cancel">
                        <summary class="btn btn--secondary btn--full-width">Отменить заказ</summary>
                        <form method="post" action="<?= HOST ?>cart/cancel">
                            <?= csrfField() ?>
                            <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                            <button class="btn btn--danger btn--full-width" type="submit">Подтвердить отмену</button>
                        </form>
                    </details>
                <?php endif; ?>
            </aside>
        </div>
    </section>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
