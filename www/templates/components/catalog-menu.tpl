<?php
$catalogMenuChildren = [];
foreach ($catalogNavigation ?? [] as $catalogMenuNode) {
    $catalogMenuChildren[$catalogMenuNode['parent_id'] ?? 0][] = $catalogMenuNode;
}

$catalogMenuSearch = ($searchQuery ?? '') === '' ? '' : 'q=' . rawurlencode($searchQuery);
$catalogMenuUrl = static function (string $category = '') use ($catalogMenuSearch): string {
    $params = array_filter([$category === '' ? '' : 'category=' . rawurlencode($category), $catalogMenuSearch]);
    return HOST . 'catalog' . ($params === [] ? '' : '?' . implode('&', $params));
};

$renderCatalogMenuChildren = static function (int $parentId) use (&$renderCatalogMenuChildren, $catalogMenuChildren, $catalogMenuUrl): void {
    if (empty($catalogMenuChildren[$parentId])) {
        return;
    }
    ?>
    <ul class="catalog-menu__children" role="list">
        <?php foreach ($catalogMenuChildren[$parentId] as $child): ?>
            <li>
                <a href="<?= e($catalogMenuUrl($child['slug'])) ?>"><?= e($child['title']) ?></a>
                <?php $renderCatalogMenuChildren((int) $child['id']); ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php
};
$catalogMenuIcons = asset('assets/img/icons/sprite.svg');
?>
<details class="catalog-menu catalog-menu--page" data-catalog-menu>
    <summary class="btn btn--primary">
        <svg class="icon catalog-menu__open-icon" width="24" height="24" aria-hidden="true"><use href="<?= $catalogMenuIcons ?>#menu"></use></svg>
        <svg class="icon catalog-menu__close-icon" width="24" height="24" aria-hidden="true"><use href="<?= $catalogMenuIcons ?>#close"></use></svg>
        Каталог
    </summary>
    <nav class="catalog-menu__panel catalog-menu__panel--hierarchical" aria-label="Разделы каталога">
        <ul class="catalog-menu__sections" role="list">
            <li><a class="catalog-menu__section-link" href="<?= e($catalogMenuUrl()) ?>">Все товары</a></li>
            <?php foreach ($catalogMenuChildren[0] ?? [] as $section): ?>
                <li>
                    <?php if (empty($catalogMenuChildren[$section['id']])): ?>
                        <a class="catalog-menu__section-link" href="<?= e($catalogMenuUrl($section['slug'])) ?>"><?= e($section['title']) ?></a>
                    <?php else: ?>
                        <details class="catalog-menu__section" name="catalog-menu-section">
                            <summary class="catalog-menu__section-link">
                                <?= e($section['title']) ?>
                                <svg class="icon catalog-menu__chevron" width="16" height="16" aria-hidden="true"><use href="<?= $catalogMenuIcons ?>#chevron"></use></svg>
                            </summary>
                            <div class="catalog-menu__submenu">
                                <a class="catalog-menu__section-all" href="<?= e($catalogMenuUrl($section['slug'])) ?>">Весь раздел «<?= e($section['title']) ?>»</a>
                                <?php $renderCatalogMenuChildren((int) $section['id']); ?>
                            </div>
                        </details>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</details>
