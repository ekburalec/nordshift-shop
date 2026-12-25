<fieldset data-variant-editor data-variant-limit="<?= PRODUCT_VARIANT_LIMIT ?>">
    <legend>Варианты товара</legend>
    <p class="field__hint">Каждая строка задаёт доступное сочетание. Заполните хотя бы один параметр, цену и количество. Ноль означает, что вариант закончился.</p>
    <div data-variant-rows>
        <?php
        $variantLabels = ['size' => 'Размер', 'color' => 'Цвет', 'configuration' => 'Комплектация', 'price' => 'Цена, ₽', 'stock' => 'Количество'];
        foreach (($input['variants'] ?: [[], []]) as $variantIndex => $variant) {
            include ROOT . 'templates/admin/components/product-variant-row.tpl';
        }
        ?>
    </div>
    <template data-variant-template>
        <?php $variant = []; $variantIndex = '__index__'; include ROOT . 'templates/admin/components/product-variant-row.tpl'; ?>
    </template>
    <div><button class="btn btn--secondary" type="button" data-variant-add hidden>Добавить вариант</button></div>
</fieldset>
<fieldset data-product-fields="equipment" <?= $activeSection === 'equipment' ? '' : 'hidden' ?>>
    <legend>Таблица размеров</legend>
    <label class="field">
        <span class="field__label">Размеры и мерки</span>
        <textarea class="input" name="size_chart" rows="4" maxlength="5000" aria-describedby="size-chart-hint"><?= e($input['size_chart']) ?></textarea>
    </label>
    <p class="field__hint" id="size-chart-hint">Один размер на строку. Пример: M | Обхват головы 57–58 см.</p>
</fieldset>
