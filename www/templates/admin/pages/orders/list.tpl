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
                    <div>
                        <p class="admin-shell__breadcrumb">Магазин / Заказы</p>
                        <h1>Заказы</h1>
                    </div>
                </div>
                <div class="admin-list">
                    <form class="admin-list__toolbar" method="get" action="<?= HOST ?>admin/orders">
                        <div class="field">
                            <label class="field__label" for="admin-order-query">Номер заказа</label>
                            <input class="input" id="admin-order-query" name="q" type="search" value="<?= e($query) ?>">
                        </div>
                        <div class="field">
                            <label class="field__label" for="admin-order-status">Статус</label>
                            <select class="input" id="admin-order-status" name="status">
                                <option value="">Все статусы</option>
                                <?php foreach ($statusLabels as $value => $label): ?>
                                    <option value="<?= e($value) ?>"<?= $status === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn--secondary" type="submit">Найти заказы</button>
                    </form>
                    <?php if ($orders === []): ?>
                        <div class="admin-list__empty">
                            <?php if ($query !== '' || $status !== ''): ?>
                                <h2>Заказы не найдены</h2>
                                <p>Попробуйте другой номер или статус.</p>
                                <a class="btn btn--secondary" href="<?= HOST ?>admin/orders">Сбросить фильтры</a>
                            <?php else: ?>
                                <h2>Заказов пока нет</h2>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p><?= count($orders) ?> <?= e(pluralRu(count($orders), 'заказ', 'заказа', 'заказов')) ?></p>
                        <div class="table-scroll" tabindex="0" role="region" aria-label="Заказы магазина">
                            <table class="table admin-list__table">
                                <caption>Заказы магазина</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Заказ</th>
                                        <th scope="col">Создан</th>
                                        <th scope="col">Покупатель</th>
                                        <th scope="col">Статус</th>
                                        <th scope="col">Оплата</th>
                                        <th scope="col">Сумма товаров</th>
                                        <th scope="col">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <th scope="row">
                                                <a href="<?= HOST ?>admin/orders/<?= (int)$order['id'] ?>">№ <?= (int)$order['id'] ?></a>
                                                <?= $order['has_preorder'] ? ' · Предзаказ' : '' ?>
                                            </th>
                                            <td><?= e(formatOrderDate($order['created_at'])) ?></td>
                                            <td><?= e($order['customer_name']) ?></td>
                                            <td><?= e($statusLabels[$order['status']]) ?></td>
                                            <td><?= e($paymentLabels[$order['payment_method']]) ?></td>
                                            <td><?= e(formatPrice((int)$order['items_total'])) ?></td>
                                            <td>
                                                <a class="btn btn--link" href="<?= HOST ?>admin/orders/<?= (int)$order['id'] ?>">
                                                    Открыть <span class="sr-only">заказ № <?= (int)$order['id'] ?></span>
                                                </a>
                                            </td>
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
