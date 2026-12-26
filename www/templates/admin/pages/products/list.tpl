<?php $pageTitle = 'Товары — NORDSHIFT'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/admin/partials/head.tpl'; ?></head>
<body>
<div class="admin-shell">
<?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
<div class="admin-shell__workspace">
<main id="main" class="admin-shell__main">
        <?php if ($success !== null): ?>
            <p class="alert alert--success" role="status">
                <?= e($success) ?>
                <?php if ($savedProductId > 0): ?>
                    <a href="<?= HOST ?>admin/products/<?= $savedProductId ?>/edit">Продолжить редактирование</a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <?php if ($error !== null): ?>
            <p class="alert alert--error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>
         <div class="admin-shell__heading"><div><p class="admin-shell__breadcrumb">Магазин / Товары</p><h1 >Товары</h1></div><a class="btn btn--primary" href="<?= HOST ?>admin/products/create">Добавить товар</a></div>
        <div class="admin-list__toolbar"><p>Всего товаров: <?= count($products) ?></p></div>
        <?php if ($products === []): ?>
            <div class="admin-list__empty empty-state"><p class="empty-state__text">Добавьте первый товар, чтобы наполнить каталог.</p></div>
        <?php else: ?>
            <div class="table-scroll"><table class="table admin-list__table">
                <caption class="visually-hidden">Товары магазина</caption>
                <thead><tr><th scope="col">Товар</th><th scope="col">Раздел</th><th scope="col">Бренд</th><th scope="col">Цена</th><th scope="col">Статус</th><th scope="col">Действия</th></tr></thead>
                <tbody><?php foreach ($products as $product): ?><tr>
                    <td><a class="admin-list__product" href="<?= HOST ?>admin/products/<?= (int)$product['id'] ?>/edit"><?php if ($product['cover']): ?><?php $image = $product['cover']; $imageAlt = ''; $imageClass = 'admin-list__image'; $imageSizes = '64px'; include ROOT . 'templates/components/responsive-image.tpl'; ?><?php endif; ?><?= e($product['title']) ?></a></td>
                    <td><?= e($product['category_title']) ?></td><td><?= e($product['brand_title']) ?></td><td><?= e(formatPrice((int)$product['price'])) ?></td>
                    <td><span class="status status--<?= e($product['status']) ?>"><?= $product['status'] === 'published' ? 'Опубликован' : 'Черновик' ?></span></td>
                    <td>
                        <a class="btn btn--secondary btn--sm" href="<?= HOST ?>admin/products/<?= (int)$product['id'] ?>/edit">Изменить</a>
                        <form class="inline-form" method="post" action="<?= HOST ?>admin/products/<?= (int)$product['id'] ?>/delete"
                              data-confirm="Удалить товар «<?= e($product['title']) ?>»? Это действие необратимо.">
                            <?= csrfField() ?>
                            <button class="btn btn--ghost btn--sm" type="submit">
                                Удалить<span class="visually-hidden"> товар «<?= e($product['title']) ?>»</span>
                            </button>
                        </form>
                    </td>
                </tr><?php endforeach; ?></tbody>
            </table></div>
        <?php endif; ?>
    </main>
<?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
</div></div>
</body></html>
