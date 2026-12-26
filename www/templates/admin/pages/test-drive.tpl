<!DOCTYPE html>
<html lang="ru">
<head>
    <?php include ROOT . 'templates/admin/partials/head.tpl'; ?>
</head>
<body>
    <a class="skip-link" href="#main">К содержимому</a>
    <div class="admin-shell">
        <?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
        <div class="admin-shell__workspace">
            <main id="main" class="admin-shell__main">
                <div class="admin-shell__heading">
                    <h1>Заявки на тест-драйв</h1>
                </div>
                <div class="admin-list">
                    <?php if ($requests === []): ?>
                        <div class="admin-list__empty"><p>Заявок пока нет.</p></div>
                    <?php else: ?>
                        <div class="table-scroll" tabindex="0" role="region" aria-label="Список заявок">
                            <table class="table admin-list__table">
                                <thead>
                                    <tr>
                                        <th scope="col">№</th>
                                        <th scope="col">Получена</th>
                                        <th scope="col">Модель</th>
                                        <th scope="col">Желаемая дата</th>
                                        <th scope="col">Город</th>
                                        <th scope="col">Имя</th>
                                        <th scope="col">Телефон</th>
                                        <th scope="col">Уведомление</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($requests as $request): ?>
                                        <tr>
                                            <th scope="row"><?= (int) $request['id'] ?></th>
                                            <td><?= e(formatUtcDateTime($request['created_at'])) ?></td>
                                            <td><?= e($request['model']) ?></td>
                                            <td><?= e($request['desired_date']) ?></td>
                                            <td><?= e($request['city']) ?></td>
                                            <td><?= e($request['customer_name']) ?></td>
                                            <td><a href="tel:<?= e($request['phone']) ?>"><?= e($request['phone']) ?></a></td>
                                            <td><?= e($notificationLabels[$request['notification_status']]) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
            <?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
        </div>
    </div>
</body>
</html>
