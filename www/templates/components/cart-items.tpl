<?php if ($cartError !== null): ?><p class="alert alert--error" role="alert"><?= e($cartError) ?></p><?php endif; ?>
<?php if ($cart['items'] === []): ?>
    <div class="cart-page__empty"><p>Корзина пуста.</p><a class="btn btn--secondary" href="<?= HOST ?>catalog">Перейти в каталог</a></div>
<?php endif; ?>
<?php if ($cart['has_preorder']): ?>
    <p class="field__hint">Заказ будет готов целиком после поступления позиций под предзаказ. Срок уточнит менеджер.</p>
<?php endif; ?>
<?php foreach ($cart['items'] as $item): ?>
    <article class="cart-page__item">
        <?php if ($item['photo'] !== null): ?>
            <?php $image = $item['photo']; $imageAlt = ''; $imageClass = 'cart-page__image'; $imageSizes = '120px'; include ROOT . 'templates/components/responsive-image.tpl'; ?>
        <?php else: ?>
            <div class="media-placeholder cart-page__image" aria-hidden="true">
                <svg class="icon" width="24" height="24"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#box"></use></svg>
            </div>
        <?php endif; ?>
        <div class="cart-page__item-detail">
            <h3><?php if ($item['slug'] !== null): ?><a href="<?= HOST ?>product/<?= e($item['slug']) ?>"><?= e($item['title']) ?></a><?php else: ?><?= e($item['title']) ?><?php endif; ?></h3>
            <?php if ($item['variant'] !== ''): ?><p><?= e($item['variant']) ?></p><?php endif; ?>
            <?php if ($item['price'] !== null): ?><p><?= e(formatPrice($item['price'])) ?> за шт.</p><?php endif; ?>
            <?php if ($item['is_preorder']): ?><p>Предзаказ</p>
            <?php elseif ($item['error'] === ''): ?><p><?= e(productStockLabel($item['stock'])) ?></p><?php endif; ?>
            <?php if ($item['price_changed']): ?><p class="cart-page__feedback">Цена изменилась.</p><?php endif; ?>
        </div>
        <div class="cart-page__item-actions">
            <?php if ($item['subtotal'] !== null): ?><strong><?= e(formatPrice($item['subtotal'])) ?></strong><?php endif; ?>
            <form class="cart-page__quantity" method="post" action="<?= HOST ?>cart/update" data-cart-form data-cart-line="<?= (int)$item['product_id'] ?>:<?= (int)$item['variant_id'] ?>">
                <?= csrfField() ?>
                <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                <input type="hidden" name="variant_id" value="<?= (int)$item['variant_id'] ?>">
                <button class="btn btn--ghost cart-page__quantity-button" type="submit" name="operation" value="decrease"
                    aria-label="Уменьшить количество" <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>
                    <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#minus"></use></svg>
                </button>
                <span><span class="visually-hidden">Количество: </span><span><?= (int)$item['quantity'] ?></span></span>
                <button class="btn btn--ghost cart-page__quantity-button" type="submit" name="operation" value="increase"
                    aria-label="Увеличить количество" <?= $item['can_increase'] ? '' : 'disabled' ?>>
                    <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#plus"></use></svg>
                </button>
                <button class="btn btn--ghost cart-page__quantity-button" type="submit" name="operation" value="remove" aria-label="Удалить товар">
                    <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#trash"></use></svg>
                </button>
            </form>
        </div>
        <?php if ($item['error'] !== ''): ?><p class="alert alert--error cart-page__item-error"><?= e($item['error']) ?></p><?php endif; ?>
    </article>
<?php endforeach; ?>
