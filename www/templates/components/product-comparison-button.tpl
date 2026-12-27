<button class="<?= e($comparisonButtonClass) ?>" type="button" data-comparison-product="<?= (int)$product['id'] ?>"
    aria-pressed="false" title="Сравнить" disabled>
    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M5 20V10m7 10V4m7 16v-7"/>
    </svg>
    <span<?= $comparisonIconOnly ? ' class="visually-hidden"' : '' ?>>Сравнить</span>
    <span class="visually-hidden"> <?= e($product['title']) ?></span>
</button>
