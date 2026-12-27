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
                        <h1>Заказ № <?= (int)$order['id'] ?></h1>
                    </div>
                </div>
                <a class="btn btn--link" href="<?= HOST ?>admin/orders">К списку заказов</a>
                <div class="order-page">
                    <div>
                        <section class="order-page__section">
                            <h2>Состав заказа</h2>
                            <div class="table-scroll" tabindex="0" role="region" aria-label="Состав заказа">
                                <table class="table">
                                    <caption>Заказ № <?= (int)$order['id'] ?></caption>
                                    <thead>
                                        <tr>
                                            <th scope="col">Товар</th>
                                            <th scope="col">Цена за единицу</th>
                                            <th scope="col">Количество</th>
                                            <th scope="col">Сумма</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items as $item): ?>
                                            <tr>
                                                <td><?= e($item['product_title']) ?><?= $item['variant_label'] !== '' ? e(' · ' . $item['variant_label']) : '' ?><?= $item['is_preorder'] ? ' · Предзаказ' : '' ?></td>
                                                <td><?= e(formatPrice((int)$item['unit_price'])) ?></td>
                                                <td><?= (int)$item['quantity'] ?></td>
                                                <td><?= e(formatPrice((int)$item['line_total'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <dl class="order-page__facts">
                                <div>
                                    <dt>Товары</dt>
                                    <dd><?= e(formatPrice((int)$order['items_total'])) ?></dd>
                                </div>
                                <?php if ($isTransport): ?>
                                    <div>
                                        <dt>Стоимость доставки</dt>
                                        <dd>По согласованию</dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($deliveryLabel !== null): ?>
                                    <div>
                                        <dt>Доставка</dt>
                                        <dd><?= e($deliveryLabel) ?><?php if ($deliveryNote !== null): ?><br><?= e($deliveryNote) ?><?php endif; ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </section>
                        <section class="order-page__section">
                            <h2>Покупатель и получение</h2>
                            <dl class="order-page__facts">
                                <div>
                                    <dt>Покупатель</dt>
                                    <dd><?= e($order['customer_name']) ?></dd>
                                </div>
                                <div>
                                    <dt>Контакты</dt>
                                    <dd><?= e($order['customer_phone']) ?><br><?= e($order['customer_email']) ?></dd>
                                </div>
                                <div>
                                    <dt>Получение</dt>
                                    <dd><?= $isTransport ? e('Транспортная компания · ' . $order['delivery_city']) : 'Самовывоз' ?></dd>
                                </div>
                                <?php if ($isTransport): ?>
                                    <div>
                                        <dt>Адрес</dt>
                                        <dd><?= e($order['delivery_address']) ?></dd>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <dt>Оплата</dt>
                                    <dd><?= e($paymentLabels[$order['payment_method']]) ?></dd>
                                </div>
                                <?php if ($order['customer_comment'] !== ''): ?>
                                    <div>
                                        <dt>Комментарий покупателя</dt>
                                        <dd><?= e($order['customer_comment']) ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </section>
                        <section class="order-page__section">
                            <h2>История статусов</h2>
                            <div class="order-timeline">
                                <ol class="order-timeline__list order-page__timeline">
                                    <?php foreach ($history as $event): ?>
                                        <li>
                                            <strong class="order-timeline__event-title">
                                                <?php if ($event['previous_status'] === $event['new_status']): ?>
                                                    <?= e($event['comment']) ?>
                                                <?php else: ?>
                                                    <?php if ($event['previous_status'] !== null): ?>
                                                        <?= e($statusLabels[$event['previous_status']]) ?> →
                                                    <?php endif; ?>
                                                    <?= e($statusLabels[$event['new_status']]) ?>
                                                <?php endif; ?>
                                            </strong>
                                            <p class="order-timeline__event-date"><?= e(formatOrderDate($event['created_at'])) ?></p>
                                            <?php if ($event['admin_email'] !== ''): ?>
                                                <p><?= e($event['admin_email']) ?></p>
                                            <?php endif; ?>
                                            <?php if ($event['comment'] !== '' && $event['previous_status'] !== $event['new_status']): ?>
                                                <p class="order-timeline__event-description"><?= e($event['comment']) ?></p>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                        </section>
                    </div>
                    <aside class="order-page__status">
                        <h2>Обработка заказа</h2>
                        <p class="order-page__number">№ <?= (int)$order['id'] ?></p>
                        <p><?= e($statusLabels[$order['status']]) ?></p>
                        <?php if ($statusError !== null): ?>
                            <p class="alert alert--error" role="alert"><?= e($statusError) ?></p>
                        <?php endif; ?>
                        <?php if ($statusSuccess !== null): ?>
                            <p class="alert alert--success" role="status"><?= e($statusSuccess) ?></p>
                        <?php endif; ?>
                        <?php if ($statusTransitions !== []): ?>
                            <form class="admin-order-panel" method="post" action="<?= HOST ?>admin/orders/<?= (int)$order['id'] ?>/status">
                                <?= csrfField() ?>
                                <input type="hidden" name="expected_status" value="<?= e($order['status']) ?>">
                                <div class="field">
                                    <label class="field__label" for="order-status">Новый статус</label>
                                    <select class="input" id="order-status" name="status" required>
                                        <option value="">Выберите статус</option>
                                        <?php foreach ($statusTransitions as $status): ?>
                                            <option value="<?= e($status) ?>"><?= e($statusLabels[$status]) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="field__label" for="status-comment">Внутренний комментарий (необязательно)</label>
                                    <textarea class="input" id="status-comment" name="comment" rows="3" maxlength="300"></textarea>
                                </div>
                                <button class="btn btn--primary" type="submit">Сохранить статус</button>
                            </form>
                        <?php elseif ($canReturnStock): ?>
                            <form class="admin-order-panel" method="post" action="<?= HOST ?>admin/orders/<?= (int)$order['id'] ?>/return-stock">
                                <?= csrfField() ?>
                                <p id="order-return-note">Подтвердите возврат после того, как товары снова поступят на склад.</p>
                                <button class="btn btn--primary" type="submit" aria-describedby="order-return-note">Вернуть товары в остаток</button>
                            </form>
                        <?php endif; ?>
                    </aside>
                </div>
            </main>
            <?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
        </div>
    </div>
</body>
</html>
