<?php if (!empty($storefront)): ?>
<a class="skip-link" href="#main">К содержимому</a>
<header class="store-header store-header--page dark-mode">
    <div class="store-header__service-row">
        <div class="store-header__location">
            <?php $cityCenters = require ROOT . 'config/storefront-cities.php'; ?>
            <button class="header-location store-header__city" type="button" data-modal="city-dialog"
                data-city-centers="<?= e(json_encode($cityCenters, JSON_UNESCAPED_UNICODE)) ?>" aria-haspopup="dialog" disabled>
                <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#pin"></use></svg>
                <span class="visually-hidden">Город: </span>
                <span class="header-location__city" data-current-city>Екатеринбург</span>
            </button>
            <div class="city-confirmation" data-city-confirmation role="group" aria-labelledby="city-confirmation-question" hidden>
                <p id="city-confirmation-question" aria-live="polite">Ваш город — <strong></strong>?</p>
                <div class="city-confirmation__actions">
                    <button class="btn btn--primary btn--small" type="button" data-city-confirm>Да</button>
                    <button class="btn btn--secondary btn--small" type="button" data-city-manual>Нет</button>
                </div>
            </div>
        </div>
        <span class="store-header__service-message">Техника, экипировка и детали для зимних маршрутов</span>
    </div>
    <div class="store-header__row">
        <a class="store-header__logo" href="<?= HOST ?>">NORDSHIFT</a>
        <?php include ROOT . 'templates/components/catalog-menu.tpl'; ?>
        <form class="store-header__search" method="get" action="<?= HOST ?>catalog" role="search">
            <label class="visually-hidden" for="header-query">Название, марка, модель, артикул или OEM-номер</label>
            <input class="input" id="header-query" name="q" type="search" placeholder="Название, модель или артикул"
                maxlength="500" value="<?= e($searchQuery ?? '') ?>">
            <?php foreach ($searchContext ?? [] as $name => $values): ?>
                <?php foreach ((array)$values as $value): ?>
                    <input type="hidden" name="<?= e(is_array($values) ? $name . '[]' : $name) ?>" value="<?= e((string)$value) ?>">
                <?php endforeach; ?>
            <?php endforeach; ?>
            <button class="btn btn--ghost" type="submit" aria-label="Найти товары">
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                    <use href="<?= asset('assets/img/icons/sprite.svg') ?>#search"></use>
                </svg>
            </button>
        </form>
        <div class="store-header__actions">
            <?php if (isAdmin()): ?>
                <a class="btn btn--ghost" href="<?= HOST ?>admin/products">Админка</a>
                <form method="post" action="<?= HOST ?>logout">
                    <?= csrfField() ?>
                    <button class="btn btn--ghost" type="submit">Выйти</button>
                </form>
            <?php elseif (isCustomer()): ?>
                <a class="btn btn--ghost" href="<?= HOST ?>account">Кабинет</a>
            <?php else: ?>
                <a class="btn btn--ghost" href="<?= HOST ?>account/login">Войти</a>
            <?php endif; ?>
            <div class="store-header__shop-actions">
                <button class="btn btn--ghost store-header__shop-action" type="button" data-modal="favorites-dialog" aria-haspopup="dialog">
                    <span class="visually-hidden">Избранное, товаров:</span>
                    <span class="store-header__shop-icon">
                        <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                            <use href="<?= asset('assets/img/icons/sprite.svg') ?>#heart"></use>
                        </svg>
                        <span class="store-header__count" data-favorite-count>0</span>
                    </span>
                </button>
                <a class="btn btn--ghost store-header__shop-action" href="<?= HOST ?>catalog/compare" data-comparison-link>
                    <span class="visually-hidden">Сравнение, товаров:</span>
                    <span class="store-header__shop-icon">
                        <svg class="icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M5 20V10m7 10V4m7 16v-7"/>
                        </svg>
                        <span class="store-header__count" data-comparison-count>0</span>
                    </span>
                </a>
                <a class="btn btn--ghost store-header__shop-action" href="<?= HOST ?>cart" data-cart-trigger>
                    <span class="visually-hidden">Корзина, товаров:</span>
                    <span class="store-header__shop-icon">
                        <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                            <use href="<?= asset('assets/img/icons/sprite.svg') ?>#cart"></use>
                        </svg>
                        <span class="store-header__count" data-cart-count><?= (int)$cartCount ?></span>
                    </span>
                </a>
            </div>
            <button type="button" class="btn btn--ghost" data-theme-toggle aria-label="Сменить тему"><svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#theme"></use></svg></button>
        </div>
    </div>
</header>
<dialog class="modal city-picker" id="city-dialog" data-dialog aria-labelledby="city-dialog-title">
    <div class="modal__header">
        <h2 id="city-dialog-title">Выберите город</h2>
        <button class="btn btn--ghost" type="button" data-modal-close aria-label="Закрыть окно">
            <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#close"></use></svg>
        </button>
    </div>
    <div class="modal__body city-picker__body">
        <label class="visually-hidden" for="city-search">Поиск по городам</label>
        <input class="input" id="city-search" type="search" placeholder="Введите название города" autocomplete="off" autofocus>
        <ul class="city-picker__list" data-city-options></ul>
        <p data-city-empty role="status" hidden>Города не найдены.</p>
    </div>
</dialog>
<?php include ROOT . 'templates/components/favorites-dialog.tpl'; ?>
<?php if (!isset($cart)): ?>
<dialog class="modal cart-drawer" id="cart-drawer" data-cart-drawer data-cart-url="<?= HOST ?>cart/drawer" aria-labelledby="cart-drawer-title">
    <div class="modal__header">
        <h2 id="cart-drawer-title">Корзина</h2>
        <button class="btn btn--ghost" type="button" data-cart-close aria-label="Закрыть корзину">
            <svg class="icon" width="24" height="24" aria-hidden="true"><use href="<?= asset('assets/img/icons/sprite.svg') ?>#close"></use></svg>
        </button>
    </div>
    <div class="modal__body cart-drawer__body" data-cart-body aria-live="polite"></div>
    <div class="modal__footer cart-drawer__footer" data-cart-footer>
        <a class="btn btn--link" href="<?= HOST ?>cart">Перейти в корзину</a>
    </div>
</dialog>
<?php endif; ?>
<?php else: ?>
<header class="site-header">
	<div class="site-header__inner">
		<a class="site-header__logo" href="<?= HOST ?>"><?= e(APP_NAME) ?></a>
		<span class="site-header__location header-location">
			<svg class="header-location__icon" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path fill-rule="evenodd" d="M12 2a8 8 0 0 0-8 8c0 5.5 8 12 8 12s8-6.5 8-12a8 8 0 0 0-8-8Zm0 5a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
			</svg>
			<span class="visually-hidden">Город: </span>
			<span class="header-location__name">Екатеринбург</span>
		</span>

		<?php if (isAdmin()): ?>
			<nav class="site-header__nav" aria-label="Основная навигация">
				<a class="site-header__link" href="<?= HOST ?>admin">Админка</a>
			</nav>
		<?php endif; ?>

		<div class="site-header__actions">
			<?php if (isAdmin()): ?>
				<form class="inline-form" method="post" action="<?= HOST ?>logout">
					<?= csrfField() ?>
					<button class="btn btn--ghost btn--sm" type="submit">Выйти</button>
				</form>
			<?php elseif (isCustomer()): ?>
				<a class="btn btn--ghost btn--sm" href="<?= HOST ?>account">Кабинет</a>
			<?php else: ?>
				<a class="btn btn--ghost btn--sm" href="<?= HOST ?>account/login">Войти</a>
			<?php endif; ?>

			<button class="theme-toggle" type="button" data-theme-toggle aria-label="Сменить тему">
				<svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z" />
				</svg>
				<svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" aria-hidden="true">
					<circle cx="12" cy="12" r="4" />
					<path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
				</svg>
			</button>
		</div>
	</div>
</header>
<?php endif; ?>
