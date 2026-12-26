<?php
$pageTitle = 'Личный кабинет — ' . APP_NAME;
$pageDescription = 'Личный кабинет покупателя NORDSHIFT.';
?>
<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page storefront-page--inner" id="main">
    <div class="storefront-page__heading">
        <h1>Личный кабинет</h1>
        <p>Email: <bdi><?= e($email) ?></bdi></p>
    </div>
    <form method="post" action="<?= HOST ?>account/logout">
        <?= csrfField() ?>
        <button class="btn btn--ghost" type="submit">Выйти</button>
    </form>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
