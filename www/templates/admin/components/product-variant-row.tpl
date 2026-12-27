<div class="admin-editor__variant" data-variant-row>
    <?php $savedVariant = $variantInventory[productVariantKey($variant)] ?? null; ?>
    <?php foreach ($variantLabels as $field => $label): ?>
        <?php $name = 'variants[' . $variantIndex . '][' . $field . ']'; ?>
        <label class="field">
            <span class="field__label"><?= e($label) ?></span>
            <input class="input" name="<?= e($name) ?>" value="<?= e((string)($variant[$field] ?? '')) ?>"
                <?= $field === 'stock' && $savedVariant !== null ? 'aria-describedby="variant-stock-' . (int)$variantIndex . '"' : '' ?>
                <?= in_array($field, ['price', 'stock'], true) ? 'type="number" min="0" step="1"' : 'maxlength="80"' ?>>
        </label>
    <?php endforeach; ?>
    <button class="btn btn--ghost" type="button" data-variant-remove hidden aria-label="Удалить вариант">
        <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#trash"></use></svg>
    </button>
    <p class="field__hint"<?= $savedVariant !== null ? ' id="variant-stock-' . (int)$variantIndex . '"' : '' ?>>
        <label class="field__control">
            <input type="checkbox" name="variants[<?= e((string)$variantIndex) ?>][preorder_enabled]" value="1"
                <?= !empty($variant['preorder_enabled']) ? 'checked' : '' ?>>
            Разрешить предзаказ варианта
        </label>
        <?php if ($savedVariant !== null): ?>
            <br>
            На складе <?= (int)$savedVariant['stock'] ?>, в резерве <?= (int)$savedVariant['reserved_stock'] ?>, доступно <?= (int)$savedVariant['available_stock'] ?>.
        <?php endif; ?>
    </p>
</div>
