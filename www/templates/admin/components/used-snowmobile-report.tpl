<fieldset data-used-report <?= $showUsedReport ? '' : 'hidden disabled' ?>>
    <legend>Состояние и документы</legend>
    <input type="hidden" name="used_report_present" value="1">
    <p class="field__hint">Год и пробег берутся из характеристик. Сведения из отчёта видны в опубликованной карточке снегохода с пробегом.</p>
    <div class="field">
        <label class="field__label" for="report-condition">Описание состояния</label>
        <textarea class="input" id="report-condition" name="report_condition_description" rows="4" maxlength="<?= USED_SNOWMOBILE_TEXT_LIMIT ?>"><?= e($usedReport['condition_description'] ?? '') ?></textarea>
    </div>
    <div class="admin-editor__fields">
        <?php foreach (['defects_status' => 'Дефекты', 'documents' => 'Документы', 'inspection_status' => 'Проверка'] as $key => $label): ?>
            <div class="field">
                <label class="field__label" for="report-<?= e($key) ?>"><?= e($label) ?></label>
                <select class="input" id="report-<?= e($key) ?>" name="report_<?= e($key) ?>">
                    <?php foreach (USED_SNOWMOBILE_REPORT_OPTIONS[$key] as $value => $option): ?>
                        <option value="<?= e($value) ?>" <?= ($usedReport[$key] ?? '') === $value ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
        <div class="field">
            <label class="field__label" for="report-date">Дата проверки</label>
            <input class="input" id="report-date" name="report_inspection_date" type="date"
                   min="0001-01-01" max="<?= e(date('Y-m-d')) ?>" value="<?= e($usedReport['inspection_date'] ?? '') ?>">
        </div>
    </div>
    <div class="field">
        <label class="field__label" for="report-defects">Описание дефектов</label>
        <textarea class="input" id="report-defects" name="report_defects" rows="4" maxlength="<?= USED_SNOWMOBILE_TEXT_LIMIT ?>"><?= e($usedReport['defects'] ?? '') ?></textarea>
    </div>
    <div class="field">
        <label class="field__label" for="report-photos">Фотографии дефектов</label>
        <?php foreach ($defectPhotos as $position => $photo): ?>
            <div class="image-field__current">
                <?php
                $image = $photo['image'];
                $imageAlt = 'Фото дефекта ' . ($position + 1);
                $imageClass = 'admin-editor__preview';
                $imageSizes = '240px';
                include ROOT . 'templates/components/responsive-image.tpl';
                ?>
                <label class="image-field__remove">
                    <input type="checkbox" name="remove_defect_photos[]" value="<?= (int)$photo['id'] ?>"
                           <?= in_array((string)$photo['id'], $input['remove_defect_photos'] ?? [], true) ? 'checked' : '' ?>>
                    Убрать фото <?= $position + 1 ?>
                </label>
            </div>
        <?php endforeach; ?>
        <input class="input" id="report-photos" name="defect_photos[]" type="file" multiple
               accept="image/jpeg,image/png,image/webp" aria-describedby="report-photos-hint">
        <p class="field__hint" id="report-photos-hint">До 10 фото за загрузку. JPG, PNG или WebP. Загружайте только фотографии дефектов без документов и персональных данных.</p>
    </div>
    <div class="admin-editor__fields" role="group" aria-label="Результаты проверки">
        <?php foreach (USED_SNOWMOBILE_INSPECTION_AREAS as $area => $label): ?>
            <div class="field">
                <label class="field__label" for="report-check-<?= e($area) ?>"><?= e($label) ?></label>
                <select class="input" id="report-check-<?= e($area) ?>" name="report_inspection_results[<?= e($area) ?>]">
                    <?php foreach (USED_SNOWMOBILE_INSPECTION_RESULTS as $value => $option): ?>
                        <option value="<?= e($value) ?>" <?= ($usedReport['inspection_results'][$area] ?? '') === $value ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="field">
        <label class="field__label" for="report-notes">Замечания по проверке</label>
        <textarea class="input" id="report-notes" name="report_inspection_notes" rows="4" maxlength="<?= USED_SNOWMOBILE_TEXT_LIMIT ?>"><?= e($usedReport['inspection_notes'] ?? '') ?></textarea>
    </div>
</fieldset>
