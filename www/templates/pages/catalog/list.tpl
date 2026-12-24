<?php $pageTitle = $title . ($brandTitle ? ' — ' . $brandTitle : '') . ' — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru"><head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main id="main" class="storefront-page storefront-page--inner">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки"><a href="<?= HOST ?>">Главная</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($title) ?></span></nav>
    <div class="storefront-page__heading"><h1>Каталог</h1><p>Техника, экипировка и детали для вашей зимы</p></div>
    <div class="catalog-page">
        <aside class="catalog-page__filters" aria-labelledby="catalog-filters-title">
            <h2 class="catalog-page__filters-title" id="catalog-filters-title">
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#filter"></use></svg>
                Фильтры
            </h2>
            <?php if ($categoryLinks !== []): ?>
                <nav class="catalog-page__categories" aria-labelledby="catalog-categories-title">
                    <h3 id="catalog-categories-title"><?= e($categoryLinksTitle) ?></h3>
                    <ul class="catalog-page__category-links" role="list">
                        <?php foreach ($categoryLinks as $link): ?>
                            <li><a class="catalog-page__category-link" href="<?= e($link['url']) ?>"><?= e($link['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            <form method="get" action="<?= HOST ?>catalog">
                <?php foreach ($filterGroups as $group): ?>
                    <?php include ROOT . 'templates/components/catalog-filter-group.tpl'; ?>
                <?php endforeach; ?>
                <?php if ($additionalFilters !== []): ?>
                    <details class="filter-panel__more"<?= array_intersect_key($selection, $additionalFilters) ? ' open' : '' ?>>
                        <summary>Дополнительные параметры</summary>
                        <div class="filter-panel__groups">
                            <?php foreach ($additionalFilters as $group): ?>
                                <?php include ROOT . 'templates/components/catalog-filter-group.tpl'; ?>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endif; ?>
                <?php if ($category !== ''): ?>
                    <input type="hidden" name="category" value="<?= e($category) ?>">
                <?php endif; ?>
                <?php if ($collection !== ''): ?>
                    <input type="hidden" name="collection" value="<?= e($collection) ?>">
                <?php endif; ?>
                <button class="btn btn--primary" type="submit">Показать товары</button>
                <a class="btn btn--link" href="<?= e($resetUrl) ?>">Сбросить фильтры</a>
            </form>
        </aside>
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
