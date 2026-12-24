<?php if ($group['isRange']): ?>
    <?php [$min, $max] = $group['bounds'] ?: [0, 0]; ?>
    <fieldset class="filter-range" data-filter-range<?= $group['bounds'] === [] && $group['selected'] === [] ? ' disabled' : '' ?>>
        <legend class="filter-group__title"><?= e($group['title']) ?></legend>
        <div class="filter-range__track">
            <input type="range" min="<?= $min ?>" max="<?= $max ?>" value="<?= $group['selected']['min'] ?? $min ?>" aria-label="<?= e($group['title'] . ' от, ползунок') ?>" data-range-min>
            <input type="range" min="<?= $min ?>" max="<?= $max ?>" value="<?= $group['selected']['max'] ?? $max ?>" aria-label="<?= e($group['title'] . ' до, ползунок') ?>" data-range-max>
        </div>
        <div class="filter-range__values">
            <label class="field">
                <span class="visually-hidden"><?= e($group['title'] . ' от') ?></span>
                <input class="input" type="number" min="0" name="<?= e($group['key']) ?>-min" value="<?= $group['selected']['min'] ?? '' ?>" placeholder="<?= $min ?>" data-range-value-min>
            </label>
            <label class="field">
                <span class="visually-hidden"><?= e($group['title'] . ' до') ?></span>
                <input class="input" type="number" min="0" name="<?= e($group['key']) ?>-max" value="<?= $group['selected']['max'] ?? '' ?>" placeholder="<?= $max ?>" data-range-value-max>
            </label>
        </div>
    </fieldset>
<?php else: ?>
    <fieldset class="filter-group" data-filter-group="<?= e($group['key']) ?>">
        <legend class="filter-group__title"><?= e($group['title']) ?></legend>
        <input type="search" class="input filter-group__search" placeholder="Поиск" aria-label="<?= e('Поиск: ' . $group['title']) ?>" data-filter-search<?= $group['options'] === [] ? ' disabled' : '' ?>>
        <div class="filter-group__options">
            <?php foreach ($group['options'] as $option => $count): ?>
                <label class="field__control filter-group__option">
                    <input type="checkbox" name="<?= e($group['key']) ?>[]" value="<?= e((string)$option) ?>"<?= in_array((string)$option, $group['selected'], true) ? ' checked' : '' ?>>
                    <span><?= e((string)($group['key'] === 'brand' ? ($brandNames[$option] ?? $option) : $option)) ?></span>
                    <span class="filter-group__count" data-filter-count><?= (int)$count ?></span>
                </label>
            <?php endforeach; ?>
            <p class="field__hint" data-filter-empty<?= $group['options'] !== [] ? ' hidden' : '' ?>>Ничего не найдено</p>
        </div>
    </fieldset>
<?php endif; ?>
