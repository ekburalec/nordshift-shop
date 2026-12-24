<?php $pageTitle = $title . ($brandTitle ? ' — ' . $brandTitle : '') . ' — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru"><head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main id="main" class="storefront-page storefront-page--inner">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки"><a href="<?= HOST ?>">Главная</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($title) ?></span></nav>
    <div class="storefront-page__heading"><h1>Каталог</h1><p>Техника, экипировка и детали для вашей зимы</p></div>
    <div class="catalog-page">
        <details class="catalog-page__filters" open>
            <summary>
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#filter"></use></svg>
                Фильтры
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#chevron"></use></svg>
            </summary>
            <form method="get" action="<?= HOST ?>catalog">
                <fieldset class="filter-range" disabled>
                    <legend class="filter-group__title">Цена, ₽</legend>
                    <div class="filter-range__track"><input type="range" min="0" max="100" value="0" aria-label="Минимальная цена"><input type="range" min="0" max="100" value="100" aria-label="Максимальная цена"></div>
                    <div class="filter-range__values"><div class="field"><label class="field__label" for="price-min">Цена от</label><input class="input" id="price-min" type="number"></div><div class="field"><label class="field__label" for="price-max">Цена до</label><input class="input" id="price-max" type="number"></div></div>
                </fieldset>
                <fieldset class="filter-group">
                    <legend class="filter-group__title">Категория</legend>
                    <div class="filter-group__options">
                        <label class="field__control filter-group__option"><input type="radio" name="category" value="" <?= $category === '' ? 'checked' : '' ?>><span>Все разделы</span></label>
                        <?php foreach ($categories as $item): ?><label class="field__control filter-group__option"><input type="radio" name="category" value="<?= e($item['slug']) ?>" <?= $item['slug'] === $category ? 'checked' : '' ?>><span><?= e($item['path']) ?></span></label><?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset class="filter-group">
                    <legend class="filter-group__title">Бренд</legend>
                    <div class="filter-group__options">
                        <label class="field__control filter-group__option"><input type="radio" name="brand" value="" <?= $brand === '' ? 'checked' : '' ?>><span>Все бренды</span></label>
                        <?php foreach ($brands as $item): ?><label class="field__control filter-group__option"><input type="radio" name="brand" value="<?= e($item['slug']) ?>" <?= $item['slug'] === $brand ? 'checked' : '' ?>><span><?= e($item['title']) ?></span></label><?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset class="filter-group">
                    <legend class="filter-group__title">Подборка снегоходов</legend>
                    <div class="filter-group__options">
                        <label class="field__control filter-group__option"><input type="radio" name="collection" value="" <?= $collection === '' ? 'checked' : '' ?>><span>Все подборки</span></label>
                        <?php foreach ($collections as $slug => $label): ?><label class="field__control filter-group__option"><input type="radio" name="collection" value="<?= e($slug) ?>" <?= $slug === $collection ? 'checked' : '' ?>><span><?= e($label) ?></span></label><?php endforeach; ?>
                    </div>
                </fieldset>
                <button class="btn btn--primary" type="submit">Показать товары</button>
                <a class="btn btn--link" href="<?= HOST ?>catalog">Сбросить фильтры</a>
            </form>
        </details>
        <section class="product-collection product-collection--grid" aria-label="Товары">
            <div class="catalog-toolbar">
                <p class="visually-hidden catalog-toolbar__result-count" role="status">Найдено товаров: <?= count($products) ?></p>
                <div class="catalog-toolbar__sort">
                    <span class="catalog-toolbar__sort-label" id="sort-label">Сортировка</span>
                    <div class="catalog-toolbar__sort-dropdown"><button class="catalog-toolbar__sort-trigger" type="button" disabled aria-labelledby="sort-label sort-value"><span id="sort-value">По умолчанию</span><svg class="icon catalog-toolbar__sort-chevron" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
                </div>
                <div class="catalog-toolbar__view-mode" role="group" aria-label="Вид каталога">
                    <?php foreach (['grid'=>'Плитка','list'=>'Список','table'=>'Таблица'] as $layout => $label): ?>
                        <button class="catalog-toolbar__view-button<?= $layout === 'grid' ? ' catalog-toolbar__view-button--active' : '' ?>" type="button" aria-label="<?= e($label) ?>" title="<?= e($label) ?>" aria-pressed="<?= $layout === 'grid' ? 'true' : 'false' ?>" <?= $layout === 'grid' ? 'aria-disabled="true"' : 'disabled' ?>><svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#<?= e($layout) ?>"></use></svg></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="catalog-page__selection"><p><?= e($title) ?><?= $brandTitle ? ' — ' . e($brandTitle) : '' ?><?= $collectionTitle ? ' — ' . e($collectionTitle) : '' ?></p><button class="btn btn--link" type="button" disabled>Сохранить поиск</button></div>
            <?php if ($products === []): ?><div class="catalog-page__empty"><h2>Товаров пока нет</h2><p>Выберите другой раздел или бренд.</p><a class="btn btn--secondary" href="<?= HOST ?>catalog">Весь каталог</a></div><?php else: ?>
            <ul class="product-collection__product-cards"><?php foreach ($products as $product): ?><li class="product-collection__item"><?php include ROOT . 'templates/components/product-card.tpl'; ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body></html>
