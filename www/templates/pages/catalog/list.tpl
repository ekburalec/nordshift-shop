<?php $pageTitle = $title . ($brandTitle ? ' — ' . $brandTitle : '') . ' — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru"><head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main id="main" class="storefront-page storefront-page--inner">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?= HOST ?>">Главная</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <?php foreach ($categoryAncestors as $ancestor): ?>
            <a href="<?= HOST ?>catalog?category=<?= e($ancestor['slug']) ?>"><?= e($ancestor['title']) ?></a>
            <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <?php endforeach; ?>
        <span aria-current="page"><?= e($selectedCategory['title'] ?? $title) ?></span>
    </nav>
    <div class="storefront-page__heading"><h1>Каталог</h1><p>Техника, экипировка и детали для вашей зимы</p></div>
    <div class="catalog-page">
        <aside class="catalog-page__filters" aria-labelledby="catalog-filters-title">
            <h2 class="catalog-page__filters-title" id="catalog-filters-title">
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#filter"></use></svg>
                Фильтры
            </h2>
            <form method="get" action="<?= HOST ?>catalog">
                <?php foreach ($filterGroups as $group): ?>
                    <?php include ROOT . 'templates/components/catalog-filter-group.tpl'; ?>
                <?php endforeach; ?>
                <?php if ($vehicleFilters !== []): ?>
                    <div class="catalog-page__category-fields" data-compatible-vehicles="<?= e(json_encode($compatibleVehicles, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>">
                        <h3>Ваша техника</h3>
                        <?php foreach ($vehicleFilters as $key => $label): ?>
                            <?php
                            $chosen = $vehicleSelection[$key] ?? '';
                            $vehicleOptions = array_unique(array_column($compatibleVehicles, $key));
                            if ($chosen !== '' && !in_array($chosen, $vehicleOptions, true)) {
                                $vehicleOptions[] = $chosen;
                            }
                            natcasesort($vehicleOptions);
                            ?>
                            <div class="field">
                                <label class="field__label" for="<?= e($key) ?>"><?= e($label) ?></label>
                                <select class="input" id="<?= e($key) ?>" name="<?= e($key) ?>" data-vehicle-filter<?= $vehicleOptions === [] ? ' disabled' : '' ?>>
                                    <option value="">Любой вариант</option>
                                    <?php foreach ($vehicleOptions as $option): ?>
                                        <option value="<?= e($option) ?>"<?= $option === $chosen ? ' selected' : '' ?>><?= e($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($compatibleVehicles === []): ?>
                            <p class="field__hint">В этом разделе пока нет данных о совместимости.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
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
                <?php if ($searchQuery !== ''): ?>
                    <input type="hidden" name="q" value="<?= e($searchQuery) ?>">
                <?php endif; ?>
                <?php if ($category !== ''): ?>
                    <input type="hidden" name="category" value="<?= e($category) ?>">
                <?php endif; ?>
                <?php if ($sortQuery !== []): ?>
                    <input type="hidden" name="sort" value="<?= e($sort) ?>">
                <?php endif; ?>
                <button class="btn btn--primary" type="submit">Показать товары</button>
                <a class="btn btn--link" href="<?= e($resetUrl) ?>">Сбросить фильтры</a>
            </form>
        </aside>
        <section id="catalog-results" class="product-collection product-collection--grid" aria-label="Товары" data-product-view="grid">
            <div class="catalog-toolbar">
                <p class="visually-hidden catalog-toolbar__result-count" role="status">Найдено: <?= (int)$resultCount ?>. Показано: <?= count($products) ?></p>
                <form class="catalog-toolbar__sort" method="get" action="<?= HOST ?>catalog#catalog-results" data-sort-form>
                    <?php foreach ($sortContext as $name => $values): ?>
                        <?php foreach ((array)$values as $value): ?>
                            <input type="hidden" name="<?= e(is_array($values) ? $name . '[]' : $name) ?>" value="<?= e((string)$value) ?>">
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <span class="catalog-toolbar__sort-label" id="sort-label">Сортировка</span>
                    <details class="catalog-toolbar__sort-dropdown" data-sort-dropdown>
                        <summary class="catalog-toolbar__sort-trigger" aria-labelledby="sort-label sort-value">
                            <span id="sort-value" data-sort-value><?= e($sortOptions[$sort]) ?></span>
                            <svg class="icon catalog-toolbar__sort-chevron" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </summary>
                        <fieldset class="catalog-toolbar__sort-options" aria-labelledby="sort-label">
                            <?php foreach ($sortOptions as $option => $label): ?>
                                <label class="catalog-toolbar__sort-option">
                                    <input type="radio" name="sort" value="<?= e($option) ?>"<?= $option === $sort ? ' checked' : '' ?>>
                                    <span><?= e($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                            <noscript><button class="btn btn--secondary btn--small btn--full-width" type="submit">Применить</button></noscript>
                        </fieldset>
                    </details>
                </form>
                <div class="catalog-toolbar__view-mode" role="group" aria-label="Вид каталога">
                    <?php foreach (['grid'=>'Плитка','list'=>'Список','table'=>'Таблица'] as $layout => $label): ?>
                        <button class="catalog-toolbar__view-button<?= $layout === 'grid' ? ' catalog-toolbar__view-button--active' : '' ?>" type="button" data-catalog-layout="<?= e($layout) ?>" aria-label="<?= e($label) ?>" title="<?= e($label) ?>" aria-pressed="<?= $layout === 'grid' ? 'true' : 'false' ?>" aria-controls="catalog-results" disabled><svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#<?= e($layout) ?>"></use></svg></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <p class="visually-hidden" data-view-feedback role="status"></p>
            <div class="catalog-page__selection">
                <p><?= e($title) ?><?= $brandTitle ? ' — ' . e($brandTitle) : '' ?><?= $collectionTitle ? ' — ' . e($collectionTitle) : '' ?><?php if ($searchQuery !== ''): ?> / Поиск «<?= e($searchQuery) ?>»<?php endif; ?></p>
                <button class="btn btn--link" type="button" disabled>Сохранить поиск</button>
            </div>
            <?php if ($products === []): ?><div class="catalog-page__empty"><h2>Товары не найдены</h2><p><?= $searchQuery !== '' ? 'Измените запрос или сбросьте фильтры.' : 'Измените параметры или сбросьте фильтры.' ?></p><a class="btn btn--secondary" href="<?= e($resetUrl) ?>">Сбросить фильтры</a></div><?php else: ?>
            <ul class="product-collection__product-cards"><?php foreach ($products as $product): ?><li class="product-collection__item"><?php include ROOT . 'templates/components/product-card.tpl'; ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
            <?php if ($pageUrls !== []): ?>
                <nav class="catalog-page__pagination" aria-label="Страницы каталога">
                    <?php foreach ($pageUrls as $number => $url): ?>
                        <a class="btn btn--<?= $number === $page ? 'primary' : 'secondary' ?>"
                            href="<?= e($url) ?>" aria-label="Страница <?= (int)$number ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= (int)$number ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body></html>
