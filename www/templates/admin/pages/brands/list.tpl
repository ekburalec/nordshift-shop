<?php $pageTitle='Бренды — NORDSHIFT'; ?>
<!DOCTYPE html><html lang="ru"><head><?php include ROOT . 'templates/admin/partials/head.tpl'; ?></head><body>
<div class="admin-shell">
<?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
<div class="admin-shell__workspace">
<main id="main" class="admin-shell__main">
<?php if ($success): ?><p class="alert alert--success" role="status"><?= e($success) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
 <div class="admin-shell__heading"><div><p class="admin-shell__breadcrumb">Магазин / Бренды</p><h1 >Бренды</h1></div><a class="btn btn--primary" href="<?= HOST ?>admin/brands/create">Добавить бренд</a></div>
<?php if (!$items): ?><p class="empty-state">Записей пока нет.</p><?php else: ?>
<div class="table-scroll"><table class="table admin-list__table"><caption class="visually-hidden">Бренды</caption><thead><tr><th scope="col">Название</th><th scope="col">Slug</th><th scope="col">Товары</th><th scope="col">Действия</th></tr></thead><tbody>
<?php foreach($items as $item): ?><tr><td><?= e($item['title']) ?></td><td><?= e($item['slug']) ?></td><td><?= (int)$item['products_count'] ?></td><td>

<a class="btn btn--secondary btn--sm" href="<?= HOST ?>admin/brands/<?= (int)$item['id'] ?>/edit">Изменить</a>
<form class="inline-form" method="post" action="<?= HOST ?>admin/brands/<?= (int)$item['id'] ?>/delete" data-confirm="Удалить запись?"><?= csrfField() ?><button class="btn btn--ghost btn--sm" type="submit">Удалить</button></form>

</td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</main><?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
</div></div></body></html>
