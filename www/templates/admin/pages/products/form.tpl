<?php
$pageTitle = ($product ? 'Редактирование товара' : 'Новый товар') . ' — NORDSHIFT';
$action = HOST . 'admin/products/' . ($product ? (int)$product['id'] . '/edit' : 'create');
?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/admin/partials/head.tpl'; ?></head>
<body>
<div class="admin-shell">
<?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
<div class="admin-shell__workspace">
<main id="main" class="admin-shell__main">
     <div class="admin-shell__heading"><div><p class="admin-shell__breadcrumb">Магазин / Товары</p><h1 ><?= $product ? 'Редактирование товара' : 'Новый товар' ?></h1></div><a class="btn btn--secondary" href="<?= HOST ?>admin/products">К списку товаров</a></div>
    <?php if ($errors !== []): ?><div class="alert alert--error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php if ($flashError = getFlash('error')): ?><p class="alert alert--error" role="alert"><?= e($flashError) ?></p><?php endif; ?>
    <form class="admin-editor" method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrfField() ?>
        <div class="admin-editor__body">
            <fieldset><legend>Основные сведения</legend>
                <div class="admin-editor__fields">
                    <div class="field"><label class="field__label" for="title">Название</label><input class="input" id="title" name="title" value="<?= e($input['title']) ?>" required maxlength="200"></div>
                    <div class="field"><label class="field__label" for="slug">Адрес (slug)</label><input class="input" id="slug" name="slug" value="<?= e($input['slug']) ?>" maxlength="200" pattern="[a-z0-9]+(-[a-z0-9]+)*"><p class="field__hint">Пустое поле заполнится автоматически.</p></div>
                    <div class="field">
                        <label class="field__label" for="category_id">Категория</label>
                        <select class="input" id="category_id" name="category_id" required data-product-category>
                            <option value="">Выберите категорию</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int)$category['id'] ?>" data-slug="<?= e($category['root_slug']) ?>" <?= $category['slug'] === 'crossover' && $category['root_slug'] === 'snowmobiles' ? 'data-default-classification="Кроссоверы"' : '' ?> <?= (int)$input['category_id'] === (int)$category['id'] ? 'selected' : '' ?>><?= e($category['path']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field"><label class="field__label" for="brand_id">Бренд</label><select class="input" id="brand_id" name="brand_id" required><option value="">Выберите бренд</option><?php foreach ($brands as $brand): ?><option value="<?= (int)$brand['id'] ?>" <?= (int)$input['brand_id'] === (int)$brand['id'] ? 'selected' : '' ?>><?= e($brand['title']) ?></option><?php endforeach; ?></select></div>
                    <div class="field"><label class="field__label" for="price">Цена, ₽</label><input class="input" id="price" name="price" type="number" min="0" step="1" value="<?= e((string)$input['price']) ?>" required></div>
                    <div class="field">
                        <label class="field__label" for="stock">Физический остаток товара без вариантов</label>
                        <input class="input" id="stock" name="stock" type="number" min="0" step="1" value="<?= e((string)$input['stock']) ?>" aria-describedby="stock-hint">
                        <p class="field__hint" id="stock-hint">
                            <?php if ($inventory !== null && $inventory['physical_stock'] !== null): ?>
                                На складе <?= (int)$inventory['physical_stock'] ?>, в резерве <?= (int)$inventory['reserved_stock'] ?>, доступно <?= (int)$inventory['available_stock'] ?>.
                            <?php else: ?>
                                Пустое поле отключает количественный учёт.
                            <?php endif; ?>
                        </p>
                        <label class="field__control">
                            <input type="checkbox" name="preorder_enabled" value="1" <?= $input['preorder_enabled'] ? 'checked' : '' ?>>
                            Разрешить предзаказ товара без вариантов
                        </label>
                    </div>
                </div>
                <div class="field"><label class="field__label" for="description">Описание</label><textarea class="input" id="description" name="description" rows="5" maxlength="20000"><?= e($input['description']) ?></textarea></div>
            </fieldset>
            <?php include ROOT . 'templates/admin/components/product-variants.tpl'; ?>
            <fieldset><legend>Изображения и видео</legend>
                <?php foreach ($photos as $photo): ?>
                    <div class="image-field__current">
                        <?php $image = $photo['image']; $imageAlt = 'Фото товара'; $imageClass = 'admin-editor__preview'; $imageSizes = '240px'; include ROOT . 'templates/components/responsive-image.tpl'; ?>
                        <label class="image-field__remove"><input type="checkbox" name="remove_photos[]" value="<?= (int)$photo['id'] ?>" <?= in_array((string)$photo['id'], $input['remove_photos'] ?? [], true) ? 'checked' : '' ?>> Отвязать фото</label>
                    </div>
                <?php endforeach; ?>
                <div class="field">
                    <label class="field__label" for="photos">Добавить фотографии</label>
                    <input class="input" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-product-photos aria-describedby="photos-hint">
                    <p class="field__hint" id="photos-hint">JPG, PNG, WebP от 400×300 px. До <?= e(formatFileSize(IMAGE_MAX_UPLOAD_BYTES)) ?> на файл. Первая фотография станет обложкой. Плитка каталога показывает до четырёх первых фото.</p>
                    <div data-product-preview></div>
                </div>
                <div class="field">
                    <label class="field__label" for="video_url">Ссылка на видео</label>
                    <input class="input" id="video_url" name="video_url" type="url" maxlength="2048"
                           value="<?= e($input['video_url']) ?>"<?= isset($errors['video_url']) ? ' aria-invalid="true" aria-describedby="video-url-error"' : '' ?>>
                    <?php if (isset($errors['video_url'])): ?>
                        <p class="field__error" id="video-url-error" role="alert"><?= e($errors['video_url']) ?></p>
                    <?php endif; ?>
                </div>
            </fieldset>
            <fieldset><legend>Характеристики</legend>
                <p class="field__hint" data-product-fields-hint <?= $activeSection !== '' ? 'hidden' : '' ?>>Выберите категорию, чтобы заполнить характеристики.</p>
                <?php foreach ($specificationFields as $slug => $fields): ?>
                    <?php $active = $slug === $activeSection; ?>
                    <div class="admin-editor__category" data-product-fields="<?= e($slug) ?>" <?= $active ? '' : 'hidden' ?>>
                        <?php foreach ($fields as $index => $field): ?>
                            <?php
                            $fieldId = 'spec-' . $slug . '-' . $index;
                            $name = 'specifications[' . $slug . '][' . $field . ']';
                            $value = $active ? (string)($input['specifications'][$field] ?? '') : '';
                            $options = $specificationOptions[$slug][$field] ?? null;
                            $fieldError = $errors[$field] ?? '';
                            $compatibilityField = $field === PART_COMPATIBILITY_FIELD;
                            ?>
                            <div class="field">
                                <label class="field__label" for="<?= e($fieldId) ?>"><?= e($field) ?></label>
                                <?php if ($compatibilityField): ?>
                                    <textarea class="input" id="<?= e($fieldId) ?>" name="<?= e($name) ?>" rows="4" maxlength="<?= PART_COMPATIBILITY_MAX_LENGTH ?>" aria-describedby="<?= e($fieldId) ?>-hint<?= $fieldError ? ' ' . e($fieldId) . '-error' : '' ?>"<?= $fieldError ? ' aria-invalid="true"' : '' ?> <?= $active ? '' : 'disabled' ?>><?= e($value) ?></textarea>
                                    <p class="field__hint" id="<?= e($fieldId) ?>-hint">По одной записи на строку в формате «Марка | Модель | Год». Например, Polaris | 650 Switchback | 2024.</p>
                                <?php elseif ($options !== null): ?>
                                    <select class="input" id="<?= e($fieldId) ?>" name="<?= e($name) ?>" <?= $field === 'Классификация' ? 'data-product-classification' : '' ?> <?= $field === 'Состояние' && $slug === 'snowmobiles' ? 'data-snowmobile-condition' : '' ?> <?= $active ? '' : 'disabled' ?>>
                                        <option value="">Не указано</option>
                                        <?php if ($value !== '' && !in_array($value, $options, true)): ?>
                                            <option value="<?= e($value) ?>" selected><?= e($value) ?> (уточните)</option>
                                        <?php endif; ?>
                                        <?php foreach ($options as $option): ?>
                                            <option value="<?= e($option) ?>" <?= $option === $value ? 'selected' : '' ?>><?= e($option) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php elseif (in_array($field, $numericEquipmentFields, true)): ?>
                                    <input class="input" type="number" min="0" step="1" id="<?= e($fieldId) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>"<?= $fieldError ? ' aria-invalid="true" aria-describedby="' . e($fieldId) . '-error"' : '' ?> <?= $active ? '' : 'disabled' ?>>
                                <?php else: ?>
                                    <input class="input" id="<?= e($fieldId) ?>" name="<?= e($name) ?>" maxlength="500" value="<?= e($value) ?>" <?= $active ? '' : 'disabled' ?>>
                                <?php endif; ?>
                                <?php if ($fieldError && ($compatibilityField || in_array($field, $numericEquipmentFields, true))): ?>
                                    <p class="field__error" id="<?= e($fieldId) ?>-error"><?= e($fieldError) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </fieldset>
            <?php include ROOT . 'templates/admin/components/used-snowmobile-report.tpl'; ?>
            <fieldset data-product-fields="snowmobiles" <?= $activeSection === 'snowmobiles' ? '' : 'hidden' ?>>
                <legend>Подборки каталога</legend>
                <p class="field__hint">Отметьте, подходит ли товар для охоты или рыбалки. Подборки по характеристикам, например «Двухместные», формируются автоматически.</p>
                <div class="field">
                    <?php foreach ($collections as $collectionSlug => $collectionTitle): ?>
                        <label class="field__control">
                            <input type="checkbox" name="collections[]" value="<?= e($collectionSlug) ?>" <?= in_array($collectionSlug, $input['collections'] ?? [], true) ? 'checked' : '' ?> <?= $activeSection === 'snowmobiles' ? '' : 'disabled' ?>>
                            <?= e($collectionTitle) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        </div>
        <aside class="admin-editor__publication"><h2>Публикация</h2><div class="field"><label class="field__label" for="status">Статус</label><select class="input" id="status" name="status"><option value="draft" <?= $input['status'] === 'draft' ? 'selected' : '' ?>>Черновик</option><option value="published" <?= $input['status'] === 'published' ? 'selected' : '' ?>>Опубликован</option></select></div><button class="btn btn--primary btn--full-width" type="submit">Сохранить товар</button><?php if ($product && $product['status'] === 'published'): ?><a class="btn btn--secondary" href="<?= HOST ?>product/<?= e($product['slug']) ?>">Посмотреть товар</a><?php endif; ?></aside>
    </form>
</main>
<?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
</div></div>
</body></html>
