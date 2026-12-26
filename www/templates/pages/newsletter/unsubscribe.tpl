<?php $pageTitle = 'Отписка от рассылки — ' . APP_NAME; ?>
<?php $pageDescription = 'Управление подпиской на рассылку магазина.'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <?php include ROOT . 'templates/partials/head.tpl'; ?>
</head>
<body>
    <?php include ROOT . 'templates/partials/header.tpl'; ?>
    <main class="page">
        <section class="section">
            <div class="container container--narrow">
                <h1 class="section__title">Отписка от рассылки</h1>
                <?php if ($canUnsubscribe): ?>
                    <form method="post" action="<?= HOST ?>newsletter/unsubscribe">
                        <?= csrfField() ?>
                        <input type="hidden" name="token" value="<?= e($token) ?>">
                        <button class="btn btn--primary" type="submit">Отписаться</button>
                    </form>
                <?php elseif ($unsubscribed): ?>
                    <p role="status">Вы отписались от рассылки.</p>
                <?php else: ?>
                    <p>Ссылка недействительна. Откройте ссылку для отписки из письма.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body>
</html>
