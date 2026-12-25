<div data-cart-result data-count="<?= (int)$cartCount ?>">
    <div data-cart-result-items><?php include ROOT . 'templates/components/cart-items.tpl'; ?></div>
    <div data-cart-result-summary>
        <?php if ($cart['items'] !== []): ?>
            <p class="cart-drawer__total"><span><?= $cart['has_unavailable'] ? 'Доступные товары' : 'Итого' ?></span> <strong><?= e(formatPrice($cart['total'])) ?></strong></p>
        <?php endif; ?>
    </div>
</div>
