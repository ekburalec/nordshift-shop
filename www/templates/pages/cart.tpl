<?php $pageTitle = 'Корзина — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page storefront-page--inner" id="main">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?= HOST ?>">Главная</a><span aria-hidden="true">/</span><span aria-current="page">Корзина</span>
    </nav>
    <div class="storefront-page__heading"><h1>Корзина</h1></div>
    <div class="cart-page__layout">
        <section aria-labelledby="cart-items-title">
            <h2 class="visually-hidden" id="cart-items-title">Товары в корзине</h2>
            <?php include ROOT . 'templates/components/cart-items.tpl'; ?>
            <?php if ($cart['items'] !== []): ?>
                <a class="btn btn--link cart-page__feedback" href="<?= HOST ?>catalog">Продолжить покупки</a>
            <?php endif; ?>
        </section>
        <?php if ($cart['items'] !== []): ?>
            <aside class="cart-summary cart-page__summary" aria-labelledby="cart-summary-title">
                <h2 id="cart-summary-title">Ваш заказ</h2>
                <dl><div class="cart-page__total"><dt><?= $cart['has_unavailable'] ? 'Доступные товары' : 'Итого' ?></dt><dd><?= e(formatPrice($cart['total'])) ?></dd></div></dl>
                <button class="btn btn--primary" type="button" disabled>Оформить заказ</button>
            </aside>
        <?php endif; ?>
    </div>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
