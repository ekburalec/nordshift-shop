<?php $pageTitle = 'Сравнение снегоходов — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru"><head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main id="main" class="storefront-page storefront-page--inner">
    <nav class="storefront-page__breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?= HOST ?>">Главная</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <a href="<?= HOST ?>catalog?category=snowmobiles">Снегоходы</a>
        <?php include ROOT . 'templates/components/breadcrumb-arrow.tpl'; ?>
        <span aria-current="page">Сравнение</span>
    </nav>
    <div class="storefront-page__heading"><h1>Сравнение снегоходов</h1></div>
    <div class="comparison-table" data-comparison-page data-comparison-omitted="<?= e(json_encode($omittedIds, JSON_THROW_ON_ERROR)) ?>">
        <?php if ($feedback !== '' || count($products) < 2): ?>
            <div class="comparison-table__feedback" role="status">
                <?php if ($feedback !== ''): ?>
                    <p><?= e($feedback) ?></p>
                <?php endif; ?>
                <?php if ($products === []): ?>
                    <p>Выберите в каталоге два или больше снегоходов кнопкой «Сравнить».</p>
                <?php elseif (count($products) === 1): ?>
                    <p>Добавьте ещё один снегоход из каталога, чтобы сравнить модели.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if (count($products) > 1): ?>
            <div class="field" data-comparison-filter hidden>
                <label class="field__control" for="comparison-differences">
                    <input class="field__toggle" type="checkbox" id="comparison-differences" role="switch"
                        aria-controls="comparison-parameters" data-comparison-differences>
                    Только различия
                </label>
            </div>
        <?php endif; ?>
        <?php if ($products !== []): ?>
            <div class="comparison-table__parameter-groups">
                <?php if (count($products) > 1): ?>
                    <p class="comparison-table__feedback" role="status" data-comparison-difference-status></p>
                <?php endif; ?>
                <div class="table-scroll" tabindex="0" role="region" aria-labelledby="comparison-caption">
                    <table class="table comparison-table__table">
                        <caption id="comparison-caption" class="visually-hidden">Выбранные снегоходы</caption>
                        <thead>
                            <tr>
                                <th scope="col">Параметр</th>
                                <?php foreach ($products as $product): ?>
                                    <th class="comparison-table__product" scope="col">
                                        <a href="<?= HOST ?>product/<?= e(rawurlencode($product['slug'])) ?>"><?= e($product['title']) ?></a>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody id="comparison-parameters">
                            <?php foreach ($rows as $row): ?>
                                <tr data-comparison-row<?= $row['same'] ? ' data-comparison-same' : '' ?>>
                                    <th scope="row"><?= e($row['label']) ?></th>
                                    <?php foreach ($row['values'] as $value): ?>
                                        <td<?= $row['is_price'] ? ' class="comparison-table__prices"' : '' ?>><?= e($value ?? 'Нет данных') ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tbody>
                            <tr>
                                <th scope="row">Действия</th>
                                <?php foreach ($products as $product): ?>
                                    <td>
                                        <button class="btn btn--secondary" type="button"
                                            data-comparison-remove="<?= (int)$product['id'] ?>" disabled>
                                            Убрать<span class="visually-hidden"> <?= e($product['title']) ?> из сравнения</span>
                                        </button>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        <div><a class="btn btn--secondary" href="<?= HOST ?>catalog?category=snowmobiles">Вернуться к снегоходам</a></div>
    </div>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body></html>
