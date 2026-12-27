<?php
$cardStock = $product['variant_available_stock'] ?? $product['available_stock'];
$cardPreorder = productCanPreorder($cardStock, (bool)($product['variant_preorder'] ?? $product['preorder_enabled']));
$cardPhotoLimit = 4;
$cardPhotos = array_slice($product['photos'], 0, $cardPhotoLimit);
$cardPhotoCount = count($cardPhotos);
?>
<article class="product-card product-card--default product-card--grid<?= $cardStock === 0 ? ' product-card--out-of-stock' : '' ?>" data-product-card>
    <div class="product-card__gallery">
        <a class="product-card__media" href="<?= HOST ?>product/<?= e($product['slug']) ?>" aria-label="<?= e($product['title']) ?>">
            <?php if ($cardPhotos): ?>
                <?php
                $image = $cardPhotos[0]['image'];
                $imageClass = 'product-card__image';
                $imageAlt = ($product['isIllustration'] ? 'Схематичное изображение: ' : '') . $product['title'];
                $imageSizes = '(min-width: 900px) 240px, (min-width: 440px) 50vw, 100vw';
                $imagePriority = false;
                include ROOT . 'templates/components/responsive-image.tpl';
                ?>
                <span class="product-card__image-note" data-card-image-note<?= empty($cardPhotos[0]['generated']) ? ' hidden' : '' ?>>Сгенерированный ракурс</span>
            <?php else: ?>
                <div class="media-placeholder" data-part="image">
                    <svg class="icon icon--lg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8" cy="8" r="1"/>
                        <path d="m3 17 6-6 5 5 3-3 4 4"/>
                    </svg>
                    <span>Фото не добавлено</span>
                </div>
            <?php endif; ?>
        </a>
        <?php if ($cardPhotoCount > 0): ?>
            <div class="product-card__media-indicators" data-part="media_indicators"
                 <?php if ($cardPhotoCount > 1): ?>role="group" aria-label="Изображения товара"<?php else: ?>aria-hidden="true"<?php endif; ?>>
                <?php for ($index = 0; $index < $cardPhotoLimit; $index++): ?>
                    <?php if ($cardPhotoCount > 1 && $index < $cardPhotoCount): ?>
                        <?php $photo = $cardPhotos[$index]; ?>
                        <button class="product-card__indicator product-card__indicator--interactive<?= $index === 0 ? ' product-card__indicator--active' : '' ?>" type="button" aria-label="<?= !empty($photo['generated']) ? 'Сгенерированный ракурс' : ($product['isIllustration'] ? 'Иллюстрация' : 'Фото') ?> <?= $index + 1 ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>" data-card-src="<?= e($photo['image']['src']) ?>" data-card-srcset="<?= e($photo['image']['srcset']) ?>"<?= !empty($photo['generated']) ? ' data-card-generated' : '' ?>></button>
                    <?php else: ?>
                        <span class="product-card__indicator product-card__indicator--static<?= $index === 0 ? ' product-card__indicator--active' : '' ?>" aria-hidden="true"></span>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="product-card__body">
        <h2 class="product-card__title" data-part="title">
            <a href="<?= HOST ?>product/<?= e($product['slug']) ?>"><?= e($product['title']) ?></a>
        </h2>
        <div class="product-card__meta">
            <span class="product-card__availability" data-part="availability">
                <span class="product-card__availability-mark" aria-hidden="true"></span><?= e(productStockLabel($cardStock, $cardPreorder)) ?>
            </span>
            <p class="product-card__review-count" data-part="review_count"><?= e(productReviewRatingLabel(
                $product['review_count'] ?? 0, $product['review_average'] ?? null
            )) ?></p>
        </div>
    </div>
    <div class="product-card__purchase">
        <div class="product-card__prices">
            <p class="product-card__price" data-part="price"><?= $product['variant_count'] ? 'от ' : '' ?><?= e(formatPrice((int)$product['price'])) ?></p>
            <p class="product-card__financing" data-part="financing" role="note" aria-label="Условия кредита пока не заданы">
                В кредит
                <span class="product-card__financing-value">По запросу</span>
            </p>
        </div>
        <div class="product-card__purchase-controls">
            <a class="btn btn--primary product-card__details-link" href="<?= HOST ?>product/<?= e($product['slug']) ?>" data-part="details_link">Подробнее<span class="visually-hidden"> о товаре <?= e($product['title']) ?></span></a>
            <?php if ($product['variant_count']): ?>
                <a class="btn btn--secondary product-card__purchase-action" data-part="purchase_action"
                    href="<?= HOST ?>product/<?= e($product['slug']) ?>#product-variant">Выбрать вариант</a>
            <?php else: ?>
                <form method="post" action="<?= HOST ?>cart/update" data-cart-form>
                    <?= csrfField() ?>
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="hidden" name="variant_id" value="0">
                    <button class="btn btn--secondary product-card__purchase-action" data-part="purchase_action"
                        type="submit" name="operation" value="add" <?= $cardStock === 0 && !$cardPreorder ? 'disabled' : '' ?>><?= $cardPreorder ? 'Предзаказать' : 'В корзину' ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <div class="product-card__actions">
        <button class="btn btn--ghost product-card__action product-card__favorite" type="button"
            data-favorite="<?= (int)$product['id'] ?>" aria-pressed="false" aria-haspopup="dialog" title="В избранное">
            <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                <use href="<?= asset('assets/img/icons/sprite.svg') ?>#heart"></use>
            </svg>
            <span class="visually-hidden">В избранное: <?= e($product['title']) ?></span>
        </button>
        <?php if ($product['root_slug'] === 'snowmobiles'): ?>
            <?php $comparisonButtonClass = 'btn btn--ghost product-card__action product-card__compare'; ?>
            <?php $comparisonIconOnly = true; ?>
            <?php include ROOT . 'templates/components/product-comparison-button.tpl'; ?>
        <?php endif; ?>
    </div>
</article>
