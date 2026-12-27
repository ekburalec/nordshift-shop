<?php
$adminSection = explode('/', trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'))[1] ?? '';
?>
<header class="admin-shell__sidebar dark-mode">
    <a class="admin-shell__logo" href="<?= HOST ?>admin/products">NORDSHIFT<span>Управление магазином</span></a>
    <nav aria-label="Разделы управления">
        <?php foreach (['products'=>['Товары','grid'], 'categories'=>['Категории','list'], 'brands'=>['Бренды','box'], 'orders'=>['Заказы','box'], 'reviews'=>['Отзывы','list'], 'test-drive'=>['Тест-драйв','list']] as $section => [$label,$icon]): ?>
            <a href="<?= HOST ?>admin/<?= e($section) ?>"<?= $adminSection === $section ? ' aria-current="page"' : '' ?>><svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#<?= e($icon) ?>"></use></svg><?= e($label) ?></a>
        <?php endforeach; ?>
        <a href="<?= HOST ?>"><svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#external"></use></svg>Витрина магазина</a>
        <a href="<?= HOST ?>admin">Администрирование</a>
    </nav>
    <div class="admin-shell__sidebar-note"><?= e(currentUserEmail()) ?></div>
    <button class="btn btn--ghost" type="button" data-theme-toggle aria-label="Сменить тему"><svg class="icon" width="24" height="24" aria-hidden="true" focusable="false"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#theme"></use></svg>Сменить тему</button>
    <form method="post" action="<?= HOST ?>logout"><?= csrfField() ?><button class="btn btn--secondary btn--full-width" type="submit">Выйти</button></form>
</header>
