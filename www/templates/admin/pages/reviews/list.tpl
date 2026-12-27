<!DOCTYPE html>
<html lang="ru">
<head><?php include ROOT . 'templates/admin/partials/head.tpl'; ?></head>
<body>
    <a class="skip-link" href="#main">К содержимому</a>
    <div class="admin-shell">
        <?php include ROOT . 'templates/admin/partials/shop-sidebar.tpl'; ?>
        <div class="admin-shell__workspace">
            <main id="main" class="admin-shell__main">
                <div class="admin-shell__heading"><h1>Отзывы о товарах</h1></div>
                <div class="admin-list">
                    <form class="admin-list__toolbar" method="get" action="<?= HOST ?>admin/reviews">
                        <div class="field">
                            <label class="field__label" for="review-status-filter">Статус</label>
                            <select class="input" id="review-status-filter" name="status">
                                <option value="">Все статусы</option>
                                <?php foreach ($statusLabels as $value => $label): ?>
                                    <option value="<?= e($value) ?>"<?= $status === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn btn--secondary" type="submit">Показать отзывы</button>
                    </form>
                    <?php if ($success !== null): ?><p class="alert alert--success" role="status"><?= e($success) ?></p><?php endif; ?>
                    <?php if ($error !== null): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
                    <?php if ($reviews === []): ?>
                        <p>Отзывов с выбранным статусом пока нет.</p>
                    <?php endif; ?>
                    <?php foreach ($reviews as $review): ?>
                        <article class="review-card">
                            <h2>
                                <?php if ($review['product_status'] === 'published'): ?>
                                    <a href="<?= HOST ?>product/<?= e($review['slug']) ?>?reviews=1#reviews-panel"><?= e($review['product_title']) ?></a>
                                <?php else: ?>
                                    <?= e($review['product_title']) ?>
                                <?php endif; ?>
                            </h2>
                            <p class="review-card__moderation-status"><?= e($statusLabels[$review['status']]) ?></p>
                            <p class="review-card__rating">Оценка <?= (int)$review['rating'] ?> из 5</p>
                            <p class="review-card__date"><?= e(formatUtcDateTime($review['created_at'])) ?></p>
                            <p class="review-card__text"><?= nl2br(e($review['body'])) ?></p>
                            <?php if ($review['status'] !== 'rejected'): ?>
                                <form method="post" action="<?= HOST ?>admin/reviews/<?= (int)$review['id'] ?>/status">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="expected_status" value="<?= e($review['status']) ?>">
                                    <?php if ($review['status'] === 'pending'): ?>
                                        <button class="btn btn--primary" name="status" value="published" type="submit">Опубликовать</button>
                                    <?php endif; ?>
                                    <button class="btn btn--secondary" name="status" value="rejected" type="submit"><?= $review['status'] === 'published' ? 'Снять с публикации' : 'Отклонить' ?></button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                    <?php if ($pageCount > 1): ?>
                        <nav aria-label="Страницы списка отзывов">
                            <?php if ($page > 1): ?>
                                <a class="btn btn--secondary" href="<?= HOST ?>admin/reviews?status=<?= e($status) ?>&amp;page=<?= $page - 1 ?>">Предыдущая</a>
                            <?php endif; ?>
                            <span>Страница <?= $page ?> из <?= $pageCount ?></span>
                            <?php if ($page < $pageCount): ?>
                                <a class="btn btn--secondary" href="<?= HOST ?>admin/reviews?status=<?= e($status) ?>&amp;page=<?= $page + 1 ?>">Следующая</a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            </main>
            <?php include ROOT . 'templates/admin/partials/shop-footer.tpl'; ?>
        </div>
    </div>
</body>
</html>
