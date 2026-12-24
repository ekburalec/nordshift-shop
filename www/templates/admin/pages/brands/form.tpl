<?php $pageTitle=($record?'Редактирование':'Создание').' — Бренды'; $action=HOST . 'admin/brands/' . ($record?(int)$record['id'].'/edit':'create'); ?>
<!DOCTYPE html><html lang="ru"><head><?php include ROOT . 'templates/admin/partials/head.tpl'; ?></head><body>
<div class="admin-shell">
<?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
<div class="admin-shell__workspace">
<main id="main" class="admin-shell__main">
 <div class="admin-shell__heading"><div><p class="admin-shell__breadcrumb">Магазин / Бренды</p><h1 ><?= $record?'Редактирование':'Создание' ?> бренда</h1></div><a class="btn btn--secondary" href="<?= HOST ?>admin/brands">К списку</a></div>
<?php if ($errors): ?><div class="alert alert--error" role="alert"><ul><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="admin-editor" method="post" action="<?= e($action) ?>"><?= csrfField() ?><div class="admin-editor__body"><fieldset><legend>Основные сведения</legend>
<div class="field"><label class="field__label" for="title">Название</label><input class="input" id="title" name="title" value="<?= e($input['title']) ?>" required maxlength="200"></div>
<div class="field"><label class="field__label" for="slug">Slug</label><input class="input" id="slug" name="slug" value="<?= e($input['slug']) ?>" <?= $record?'readonly':'required' ?> maxlength="200"></div>

</fieldset></div><aside class="admin-editor__publication"><button class="btn btn--primary btn--full-width" type="submit">Сохранить</button></aside></form>
</main><?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
</div></div></body></html>
