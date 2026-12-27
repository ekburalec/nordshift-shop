<?php $preorder = $variants === [] && productCanPreorder($availableStock, (bool)$product['preorder_enabled']); ?>
<form class="product-purchase-panel" method="post" action="<?= HOST ?>cart/update" data-cart-form data-product-purchase>
    <?= csrfField() ?>
    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
    <div aria-live="polite">
        <p class="product-page__price" data-purchase-price><?= $variants === [] ? '' : 'от ' ?><?= e(formatPrice($startingPrice)) ?></p>
        <p data-purchase-stock><?= $variants === [] ? e(productStockLabel($availableStock, $preorder)) : 'Выберите вариант, чтобы узнать наличие.' ?></p>
        <p class="field__hint" data-purchase-preorder-note<?= $preorder ? '' : ' hidden' ?>>Срок поступления уточнит менеджер. Оплата при получении.</p>
    </div>
    <?php if ($variants !== []): ?>
        <div class="field">
            <label class="field__label" for="product-variant">Вариант</label>
            <select class="input" id="product-variant" name="variant_id" data-purchase-variant required>
                <option value="" data-price="<?= e('от ' . formatPrice($startingPrice)) ?>" data-stock="Выберите вариант, чтобы узнать наличие.">Выберите вариант</option>
                <?php foreach ($variants as $variant): ?>
                    <?php
                    $priceLabel = formatPrice((int)$variant['price']);
                    $variantPreorder = productCanPreorder($variant['available_stock'], (bool)$variant['preorder_enabled']);
                    $stockLabel = productStockLabel($variant['available_stock'], $variantPreorder);
                    ?>
                    <option value="<?= (int)$variant['id'] ?>" data-price="<?= e($priceLabel) ?>"
                        data-preorder="<?= $variantPreorder ? '1' : '0' ?>"
                        data-stock="<?= e($stockLabel) ?>" data-available="<?= $variant['available_stock'] > 0 ? '1' : '0' ?>">
                        <?= e(productVariantLabel($variant) . ' — ' . $priceLabel . ($variant['available_stock'] === 0 ? ' (' . $stockLabel . ')' : '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php else: ?>
        <input type="hidden" name="variant_id" value="0">
    <?php endif; ?>
    <div class="product-page__actions">
        <button class="btn btn--primary" type="submit" name="operation" value="add" data-purchase-submit
            <?= $variants === [] && $availableStock === 0 && !$preorder ? 'disabled' : '' ?>><?= $preorder ? 'Предзаказать' : 'В корзину' ?></button>
        <div class="product-page__secondary-actions">
            <button class="btn btn--secondary btn--small product-page__favorite" type="button"
                data-favorite="<?= (int)$product['id'] ?>" aria-pressed="false" aria-haspopup="dialog" title="В избранное">
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                    <use href="<?= asset('assets/img/icons/sprite.svg') ?>#heart"></use>
                </svg>
                <span data-favorite-label>В избранное</span>
            </button>
            <?php if ($canCompare): ?>
                <?php $comparisonButtonClass = 'btn btn--secondary btn--small product-page__compare'; ?>
                <?php $comparisonIconOnly = false; ?>
                <?php include ROOT . 'templates/components/product-comparison-button.tpl'; ?>
            <?php endif; ?>
        </div>
        <?php if ($sizeChart): ?>
            <button class="btn btn--secondary" type="button" data-modal="size-chart-dialog">Таблица размеров</button>
        <?php endif; ?>
    </div>
</form>
