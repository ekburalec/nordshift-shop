<div class="used-snowmobile-report">
    <h3>Состояние и документы</h3>
    <p class="used-snowmobile-report__year"><strong>Год выпуска</strong> <?= e($specifications['Год выпуска'] ?? 'Не указан') ?></p>
    <p class="used-snowmobile-report__mileage"><strong>Пробег</strong> <?= isset($specifications['Пробег, км']) ? e($specifications['Пробег, км']) . ' км' : 'Не указан' ?></p>
    <p class="used-snowmobile-report__condition-description">
        <strong>Состояние</strong>
        <?= nl2br(e(($usedReport['condition_description'] ?? '') !== '' ? $usedReport['condition_description'] : 'Описание состояния ещё не добавлено')) ?>
    </p>
    <p class="used-snowmobile-report__defects">
        <strong>Дефекты</strong>
        <?= e(USED_SNOWMOBILE_REPORT_OPTIONS['defects_status'][$usedReport['defects_status'] ?? '']) ?>
        <?php if (($usedReport['defects_status'] ?? '') === 'found'): ?>
            <br><?= nl2br(e($usedReport['defects'])) ?>
        <?php endif; ?>
    </p>
    <p class="used-snowmobile-report__documents">
        <strong>Документы</strong>
        <?= e(USED_SNOWMOBILE_REPORT_OPTIONS['documents'][$usedReport['documents'] ?? '']) ?>
    </p>
    <p class="used-snowmobile-report__inspection-date">
        <strong>Проверка</strong>
        <?= e(USED_SNOWMOBILE_REPORT_OPTIONS['inspection_status'][$usedReport['inspection_status'] ?? '']) ?>
        <?php if (!empty($usedReport['inspection_date'])): ?>
            <time datetime="<?= e($usedReport['inspection_date']) ?>"><?= e(date('d.m.Y', strtotime($usedReport['inspection_date']))) ?></time>
        <?php endif; ?>
    </p>
    <?php if (($usedReport['inspection_status'] ?? '') === 'performed'): ?>
        <dl class="used-snowmobile-report__inspection-results product-page__specs">
            <?php foreach (USED_SNOWMOBILE_INSPECTION_AREAS as $area => $label): ?>
                <div>
                    <dt><?= e($label) ?></dt>
                    <dd><?= e(USED_SNOWMOBILE_INSPECTION_RESULTS[$usedReport['inspection_results'][$area] ?? '']) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <?php if ($usedReport['inspection_notes'] !== ''): ?>
            <p><?= nl2br(e($usedReport['inspection_notes'])) ?></p>
        <?php endif; ?>
    <?php endif; ?>
    <?php if ($defectPhotos !== []): ?>
        <h4>Фотографии дефектов</h4>
        <div class="used-snowmobile-report__defect-photos">
            <?php foreach ($defectPhotos as $index => $photo): ?>
                <?php
                $image = $photo['image'];
                $imageAlt = 'Фото дефекта ' . ($index + 1);
                $imageClass = 'used-snowmobile-report__image';
                $imageSizes = '(min-width: 600px) 220px, calc(100vw - 48px)';
                ?>
                <a href="<?= e($image['src']) ?>" aria-label="<?= e('Открыть фото дефекта ' . ($index + 1)) ?>">
                    <?php include ROOT . 'templates/components/responsive-image.tpl'; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php elseif (($usedReport['defects_status'] ?? '') === 'found'): ?>
        <p>Фотографии дефектов не добавлены</p>
    <?php endif; ?>
</div>
