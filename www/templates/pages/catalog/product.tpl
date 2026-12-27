<?php
$pageTitle = $product['title'] . ' — NORDSHIFT';
$pageDescription = truncateText($product['description'], 160);
$summarySpecs = array_intersect_key($specifications, array_flip([
    'Классификация',
    'Тип двигателя',
    'Объём двигателя (см³)',
    'Мощность (л.с.)',
]));
?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main id="main" class="storefront-page storefront-page--inner">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?= HOST ?>">Главная</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <a href="<?= HOST ?>catalog">Каталог</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <?php foreach ($categoryPath as $node): ?>
            <a href="<?= HOST ?>catalog?category=<?= e($node['slug']) ?>"><?= e($node['title']) ?></a>
            <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <?php endforeach; ?>
        <span aria-current="page"><?= e($product['title']) ?></span>
    </nav>
    <div class="product-page">
        <section class="product-gallery" aria-label="Фото и видео товара" data-product-gallery>
            <?php if ($photos !== []): ?>
                <div class="product-gallery__photos<?= count($photos) > 1 ? ' product-gallery__photos--with-thumbnails' : '' ?>">
                    <button class="product-page__zoom" type="button" data-modal="gallery-dialog" aria-label="Увеличить изображение товара">
                        <?php $image = $photos[0]['image']; $imageAlt = $product['title']; $imageClass = 'product-gallery__image'; $imageSizes = '(min-width: 900px) 50vw, 100vw'; $imagePriority = true; include ROOT . 'templates/components/responsive-image.tpl'; ?>
                        <span class="product-gallery__image-note" data-gallery-image-note<?= empty($photos[0]['generated']) ? ' hidden' : '' ?>>Сгенерированный ракурс</span>
                        <span class="product-page__zoom-icon" aria-hidden="true">
                            <svg class="icon" width="24" height="24" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#search"></use></svg>
                        </span>
                    </button>
                    <?php if (count($photos) > 1): ?>
                        <div class="product-gallery__thumbnails" role="group" aria-label="Фотографии товара">
                            <?php foreach ($photos as $index => $photo): ?>
                                <button class="product-gallery__thumbnail" type="button" data-gallery-source="<?= e($photo['image']['src']) ?>" data-gallery-srcset="<?= e($photo['image']['srcset']) ?>" aria-label="<?= !empty($photo['generated']) ? 'Сгенерированный ракурс' : 'Фото' ?> <?= $index + 1 ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"<?= !empty($photo['generated']) ? ' data-gallery-generated' : '' ?>>
                                    <?php $image = $photo['image']; $imageClass = 'product-gallery__thumbnail-image'; $imageAlt = ''; $imageSizes = '64px'; $imagePriority = false; include ROOT . 'templates/components/responsive-image.tpl'; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?><div class="media-placeholder product-gallery__empty"><span>Фото пока нет</span></div><?php endif; ?>
            <?php if ($product['video_url'] !== ''): ?>
                <div>
                    <a class="btn btn--secondary" href="<?= e($product['video_url']) ?>" target="_blank" rel="noopener noreferrer">
                        Видеообзор <span class="visually-hidden">(откроется в новой вкладке)</span>
                    </a>
                </div>
            <?php endif; ?>
        </section>
        <section class="product-page__purchase product-purchase-panel" aria-label="Информация о товаре">
            <?php if ($brandCatalogUrl !== null): ?>
                <p class="product-purchase-panel__brand"><a href="<?= e($brandCatalogUrl) ?>"><?= e($product['brand_title']) ?></a></p>
            <?php endif; ?>
            <h1><?= e($product['title']) ?></h1>
            <?php if ($summarySpecs !== []): ?>
                <dl class="product-page__summary">
                    <?php foreach ($summarySpecs as $label => $value): ?>
                        <div><dt><?= e($label) ?></dt><dd><?= e((string)$value) ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
            <?php include ROOT . 'templates/components/product-purchase.tpl'; ?>
            <?php include ROOT . 'templates/components/product-comparison-link.tpl'; ?>
        </section>
    </div>
    <div class="tabs product-page__details" data-tabs>
        <div class="tabs__list" role="tablist" aria-label="Информация о товаре" hidden>
            <button class="tabs__tab<?= $showReviews ? '' : ' tabs__tab--active' ?>" type="button" id="tab-description" role="tab"
                aria-selected="<?= $showReviews ? 'false' : 'true' ?>" aria-controls="description-panel"<?= $showReviews ? ' tabindex="-1"' : '' ?>>О товаре</button>
            <button class="tabs__tab" type="button" id="tab-specs" role="tab" aria-selected="false" aria-controls="specs-panel" tabindex="-1">Характеристики</button>
            <button class="tabs__tab<?= $showReviews ? ' tabs__tab--active' : '' ?>" type="button" id="tab-reviews" role="tab"
                aria-selected="<?= $showReviews ? 'true' : 'false' ?>" aria-controls="reviews-panel"<?= $showReviews ? '' : ' tabindex="-1"' ?>>Отзывы<?= $reviewSummary['review_count'] ? ' (' . (int)$reviewSummary['review_count'] . ')' : '' ?></button>
            <button class="tabs__tab" type="button" id="tab-payment" role="tab" aria-selected="false" aria-controls="payment-panel" tabindex="-1">Оплата</button>
            <button class="tabs__tab" type="button" id="tab-delivery" role="tab" aria-selected="false" aria-controls="delivery-panel" tabindex="-1">Доставка</button>
            <button class="tabs__tab" type="button" id="tab-warranty" role="tab" aria-selected="false" aria-controls="warranty-panel" tabindex="-1">Гарантия</button>
        </div>
        <section id="description-panel" class="tabs__panel" role="tabpanel" aria-labelledby="tab-description" tabindex="0">
            <h2>О товаре</h2>
            <?php if ($product['description'] !== ''): ?>
                <p><?= nl2br(e($product['description'])) ?></p>
            <?php else: ?>
                <p>Описание пока не добавлено.</p>
            <?php endif; ?>
            <?php if ($showUsedReport): ?>
                <?php include ROOT . 'templates/components/used-snowmobile-report.tpl'; ?>
            <?php endif; ?>
        </section>
        <section id="specs-panel" class="tabs__panel" role="tabpanel" aria-labelledby="tab-specs" tabindex="0">
            <h2>Характеристики</h2>
            <dl class="product-page__specs">
                <div><dt>Раздел</dt><dd><?= e($categoryPath[0]['title'] ?? $product['category_title']) ?></dd></div>
                <?php if (count($categoryPath) > 1): ?>
                    <div><dt>Категория</dt><dd><?= e($product['category_title']) ?></dd></div>
                <?php endif; ?>
                <div><dt>Бренд</dt><dd><?= e($product['brand_title']) ?></dd></div>
                <?php foreach ($specifications as $label => $value): ?>
                    <div><dt><?= e((string)$label) ?></dt><dd><?= e((string)$value) ?></dd></div>
                <?php endforeach; ?>
                <?php if ($compatibleVehicles !== []): ?>
                    <div>
                        <dt>Совместимая техника</dt>
                        <dd>
                            <?php foreach ($compatibleVehicles as $index => $vehicle): ?>
                                <?php if ($index > 0): ?><br><?php endif; ?>
                                <?= e($vehicle['garage-brand'] . ' ' . $vehicle['garage-model'] . ', ' . $vehicle['garage-year']) ?>
                            <?php endforeach; ?>
                        </dd>
                    </div>
                <?php endif; ?>
            </dl>
        </section>
        <section id="reviews-panel" class="tabs__panel" role="tabpanel" aria-labelledby="tab-reviews" tabindex="0">
            <?php include ROOT . 'templates/components/product-reviews.tpl'; ?>
        </section>
        <section id="payment-panel" class="tabs__panel" role="tabpanel" aria-labelledby="tab-payment" tabindex="0">
            <h2>Способы оплаты</h2>
            <dl class="product-page__options">
                <div><dt>По счёту</dt><dd>Выберите этот способ, если хотите оплатить заказ по выставленному счёту.</dd></div>
                <div><dt>При получении</dt><dd>Выберите оплату при передаче заказа.</dd></div>
            </dl>
        </section>
        <section id="delivery-panel" class="tabs__panel" role="tabpanel" aria-labelledby="tab-delivery" tabindex="0">
            <h2>Варианты доставки</h2>
            <dl class="product-page__options">
                <div>
                    <dt><svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#box"></use></svg> Самовывоз</dt>
                    <dd>Выберите самовывоз при оформлении. Место и время получения уточняются по заказу.</dd>
                </div>
                <div>
                    <dt><svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#truck"></use></svg> Транспортная компания</dt>
                    <dd>Укажите город и адрес. Стоимость и сроки перевозки согласовываются отдельно.</dd>
                </div>
            </dl>
            <figure class="product-page__delivery-map">
                <img src="<?= asset('assets/img/delivery-map.webp') ?>" alt="" width="1200" height="460" loading="lazy" decoding="async">
                <figcaption>Иллюстрация. Адреса и пункты выдачи уточняются по заказу.</figcaption>
            </figure>
        </section>
        <section id="warranty-panel" class="tabs__panel" role="tabpanel" aria-labelledby="tab-warranty" tabindex="0">
            <h2>Гарантия</h2>
            <dl class="product-page__options product-page__options--stacked">
                <div><dt>Срок и условия</dt><dd>При оформлении уточните, действует ли гарантия для выбранного товара, какой у неё срок и что она покрывает.</dd></div>
                <div><dt>Как обратиться</dt><dd>Если с товаром возникла проблема, подготовьте номер заказа, описание неисправности и фото, если они помогут её показать.</dd></div>
                <?php if (($specifications['Состояние'] ?? '') === 'С пробегом'): ?>
                    <div><dt>Техника с пробегом</dt><dd>Запросите условия для конкретного экземпляра и уточните, какие документы передаются вместе с ним.</dd></div>
                <?php endif; ?>
            </dl>
        </section>
    </div>
</main>
<?php if ($sizeChart): ?>
<dialog class="modal" id="size-chart-dialog" data-dialog aria-labelledby="size-chart-heading">
    <div class="modal__header">
        <h2 id="size-chart-heading">Таблица размеров</h2>
        <button class="btn btn--ghost" type="button" data-modal-close aria-label="Закрыть таблицу размеров">
            <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#close"></use></svg>
        </button>
    </div>
    <div class="modal__body">
        <table class="table table--size-chart">
            <thead><tr><th scope="col">Размер</th><th scope="col">Мерки</th></tr></thead>
            <tbody><?php foreach ($sizeChart as [$size, $measurements]): ?>
                <tr><th scope="row"><?= e($size) ?></th><td><?= e($measurements) ?></td></tr>
            <?php endforeach; ?></tbody>
        </table>
    </div>
</dialog>
<?php endif; ?>
<?php if ($photos !== []): ?>
<dialog class="modal modal--lg" id="gallery-dialog" data-dialog aria-labelledby="gallery-heading">
    <div class="modal__header"><h2 id="gallery-heading">Фото товара</h2><button class="btn btn--ghost" type="button" data-modal-close aria-label="Закрыть окно"><svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#close"></use></svg></button></div>
    <div class="modal__body" data-gallery-enlarged>
        <?php $image = $photos[0]['image']; $imageClass = 'product-page__enlarged'; $imageAlt = $product['title']; $imageSizes = '90vw'; $imagePriority = false; include ROOT . 'templates/components/responsive-image.tpl'; ?>
    </div>
    <?php if (count($photos) > 1): ?>
        <div class="modal__footer product-gallery__controls" role="group" aria-label="Перелистывание фотографий">
            <button class="btn btn--secondary" type="button" data-gallery-previous aria-label="Предыдущее фото">Назад</button>
            <span role="status" data-gallery-position>1 из <?= count($photos) ?></span>
            <button class="btn btn--secondary" type="button" data-gallery-next aria-label="Следующее фото">Вперёд</button>
        </div>
    <?php endif; ?>
</dialog>
<?php endif; ?>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body></html>
