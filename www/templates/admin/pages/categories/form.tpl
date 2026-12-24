<?php $pageTitle=($record?'Редактирование':'Создание').' — Категории'; $action=HOST . 'admin/categories/' . ($record?(int)$record['id'].'/edit':'create'); ?>
<!DOCTYPE html><html lang="ru"><head><?php include ROOT . 'templates/admin/partials/head.tpl'; ?></head><body>
<div class="admin-shell">
<?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
<div class="admin-shell__workspace">
<main id="main" class="admin-shell__main">
 <div class="admin-shell__heading"><div><p class="admin-shell__breadcrumb">Магазин / Категории</p><h1 ><?= $record?'Редактирование':'Создание' ?> категории</h1></div><a class="btn btn--secondary" href="<?= HOST ?>admin/categories">К списку</a></div>
<?php if ($errors): ?><div class="alert alert--error" role="alert"><ul><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="admin-editor" method="post" action="<?= e($action) ?>"><?= csrfField() ?><div class="admin-editor__body"><fieldset><legend>Основные сведения</legend>
<div class="field"><label class="field__label" for="title">Название</label><input class="input" id="title" name="title" value="<?= e($input['title']) ?>" required maxlength="200"></div>
<div class="field"><label class="field__label" for="slug">Slug</label><input class="input" id="slug" name="slug" value="<?= e($input['slug']) ?>" <?= $record?'readonly':'required' ?> maxlength="200"></div>
<div class="field"><label class="field__label" for="parent_id">Родительская категория</label><select class="input" id="parent_id" name="parent_id" required><option value="">Выберите категорию</option><?php foreach($categories as $item): ?><option value="<?= (int)$item['id'] ?>" <?= (int)$input['parent_id']===(int)$item['id']?'selected':'' ?>><?= e($item['path']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label class="field__label" for="position">Позиция</label><input class="input" type="number" id="position" name="position" min="0" max="999999" value="<?= (int)$input['position'] ?>" required></div>
</fieldset></div><aside class="admin-editor__publication"><button class="btn btn--primary btn--full-width" type="submit">Сохранить</button></aside></form>
</main><?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
</div></div></body></html>
