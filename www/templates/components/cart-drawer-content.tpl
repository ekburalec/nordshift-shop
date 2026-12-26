<div data-cart-result data-count="<?= (int)$cartCount ?>">
    <div data-cart-result-items><?php include ROOT . 'templates/components/cart-items.tpl'; ?></div>
    <div data-cart-result-summary>
        <?php if ($cart['items'] !== []): ?>
            <p class="cart-drawer__total"><span><?= $cart['has_unavailable'] ? 'Доступные товары' : 'Итого' ?></span> <strong><?= e(formatPrice($cart['total'])) ?></strong></p>
            <?php if ($checkoutAvailable): ?>
                <a class="btn btn--primary btn--full-width" href="<?= HOST ?>cart?checkout=1">Оформить заказ</a>
            <?php elseif (!$cart['has_unavailable']): ?>
                <p class="field__hint">Приём заказов пока недоступен.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
