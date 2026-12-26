<?php if (!empty($storefront)): ?>
<footer class="store-footer store-footer--page dark-mode">
    <div class="store-footer__inner">
        <div><a class="store-footer__logo" href="<?= HOST ?>">NORDSHIFT</a><p>Техника, экипировка и запчасти для зимних маршрутов.</p></div>
        <nav aria-label="Каталог в подвале"><a href="<?= HOST ?>catalog">Все товары</a><a href="<?= HOST ?>catalog?category=snowmobiles">Снегоходы</a><a href="<?= HOST ?>catalog?category=equipment">Экипировка</a><a href="<?= HOST ?>catalog?category=spare_parts">Запчасти</a></nav>
        <nav aria-label="Информация">
            <a href="<?= HOST ?>pages">Информация о сайте</a>
            <?php if (isAdmin()): ?>
                <a href="<?= HOST ?>admin">Админка</a>
            <?php elseif (isCustomer()): ?>
                <a href="<?= HOST ?>account">Личный кабинет</a>
            <?php else: ?>
                <a href="<?= HOST ?>account/login">Вход</a>
            <?php endif; ?>
        </nav>
    </div>
    <div class="store-footer__bottom"><p>© <?= date('Y') ?> NORDSHIFT</p></div>
</footer>
<?php else: ?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<p class="site-footer__copy">© <?= date('Y') ?> <?= e(APP_NAME) ?></p>
	</div>
</footer>
<?php endif; ?>

<script type="module" src="<?= asset('assets/js/main.js') ?>"></script>
