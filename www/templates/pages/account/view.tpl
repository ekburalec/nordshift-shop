<?php
$pageTitle = 'Личный кабинет — ' . APP_NAME;
$pageDescription = 'Личный кабинет покупателя NORDSHIFT.';
?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page storefront-page--inner" id="main">
    <div class="storefront-page__heading">
        <h1>Личный кабинет</h1>
    </div>
    <form method="post" action="<?= HOST ?>account/logout">
        <?= csrfField() ?>
        <button class="btn btn--ghost" type="submit">Выйти</button>
    </form>
    <?php include ROOT . 'templates/pages/account/profile.tpl'; ?>
    <?php include ROOT . 'templates/pages/account/addresses.tpl'; ?>
    <section class="storefront-page__section" aria-labelledby="account-orders-title">
        <div class="storefront-page__heading">
            <h2 id="account-orders-title">История заказов</h2>
            <?php if ($orders === []): ?>
                <p>В вашем аккаунте пока нет заказов.</p>
                <div><a class="btn btn--secondary" href="<?= HOST ?>catalog">Перейти в каталог</a></div>
            <?php endif; ?>
        </div>
        <?php foreach ($orders as $order): ?>
            <article class="order-card order-page__section">
                <div>
                    <h3 class="order-card__order-number">Заказ №&nbsp;<?= (int)$order['id'] ?></h3>
                    <p class="order-card__date"><?= e(formatOrderDate($order['created_at'])) ?></p>
                </div>
                <p class="order-card__status">Статус — <strong><?= e($statusLabels[$order['status']]) ?></strong></p>
                <ul class="order-card__items">
                    <?php foreach ($order['items'] as $item): ?>
                        <li>
                            <?= e($item['product_title']) ?><?php if ($item['variant_label'] !== ''): ?>, <?= e($item['variant_label']) ?><?php endif; ?>
                            · <?= (int)$item['quantity'] ?>&nbsp;шт.<?= $item['is_preorder'] ? ' · Предзаказ' : '' ?>
                            <?php if ($item['review_product_slug'] !== null): ?>
                                <a href="<?= HOST ?>product/<?= e($item['review_product_slug']) ?>?reviews=1#reviews-panel">Отзывы о товаре</a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="order-card__total">Итого за товары — <strong><?= e(formatPrice((int)$order['items_total'])) ?></strong></p>
                <p>Получение — <?= e($order['delivery_label']) ?></p>
                <?php if ($order['delivery_note'] !== null): ?>
                    <p class="field__hint"><?= e($order['delivery_note']) ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
