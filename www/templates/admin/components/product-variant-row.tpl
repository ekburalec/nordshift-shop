<div class="admin-editor__variant" data-variant-row>
    <?php foreach ($variantLabels as $field => $label): ?>
        <?php $name = 'variants[' . $variantIndex . '][' . $field . ']'; ?>
        <label class="field">
            <span class="field__label"><?= e($label) ?></span>
            <input class="input" name="<?= e($name) ?>" value="<?= e((string)($variant[$field] ?? '')) ?>"
                <?= in_array($field, ['price', 'stock'], true) ? 'type="number" min="0" step="1"' : 'maxlength="80"' ?>>
        </label>
    <?php endforeach; ?>
    <button class="btn btn--ghost" type="button" data-variant-remove hidden aria-label="Удалить вариант">
        <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#trash"></use></svg>
    </button>
</div>
