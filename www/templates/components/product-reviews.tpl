<?php $reviewUrl = HOST . 'product/' . $product['slug'] . '?reviews=1'; ?>
<h2>Отзывы покупателей</h2>
<?php if ($reviewSummary['review_count'] === 0): ?>
    <p>Отзывов покупателей пока нет.</p>
<?php else: ?>
    <p><strong><?= e(productReviewRatingLabel($reviewSummary['review_count'], $reviewSummary['review_average'])) ?></strong></p>
<?php endif; ?>

<?php if ($reviewMessage !== null): ?>
    <p class="alert alert--warning" role="status"><?= e($reviewMessage) ?></p>
<?php endif; ?>
<?php if ($reviewStatus !== null): ?>
    <p class="component-feedback component-feedback--info" role="status">
        Ваш отзыв <?= e(mb_strtolower(productReviewStatusLabels()[$reviewStatus])) ?>.
    </p>
<?php elseif ($canReview): ?>
    <?php include ROOT . 'templates/components/product-review-form.tpl'; ?>
<?php elseif (!isLoggedIn()): ?>
    <p><a href="<?= HOST ?>account/login">Войдите</a>, чтобы оставить отзыв о полученном товаре.</p>
<?php elseif (isCustomer()): ?>
    <p class="field__hint">Оставить отзыв можно после получения заказа с этим товаром.</p>
<?php endif; ?>

<?php foreach ($productReviews as $review): ?>
    <article class="review-card">
        <p class="review-card__author">Подтверждённая покупка</p>
        <p class="review-card__rating">Оценка <?= (int)$review['rating'] ?> из 5</p>
        <time class="review-card__date" datetime="<?= e(str_replace(' ', 'T', $review['created_at']) . 'Z') ?>"><?= e(formatUtcDateTime($review['created_at'], 'd.m.Y')) ?></time>
        <p class="review-card__text"><?= nl2br(e($review['body'])) ?></p>
    </article>
<?php endforeach; ?>

<?php if ($reviewPageCount > 1): ?>
    <nav aria-label="Страницы отзывов">
        <?php if ($reviewPage > 1): ?>
            <a class="btn btn--secondary" href="<?= e($reviewUrl) ?>&amp;review_page=<?= $reviewPage - 1 ?>#reviews-panel">Предыдущая</a>
        <?php endif; ?>
        <span>Страница <?= $reviewPage ?> из <?= $reviewPageCount ?></span>
        <?php if ($reviewPage < $reviewPageCount): ?>
            <a class="btn btn--secondary" href="<?= e($reviewUrl) ?>&amp;review_page=<?= $reviewPage + 1 ?>#reviews-panel">Следующая</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<?php if ($editorialReviews !== []): ?>
    <h3>Истории райдеров</h3>
    <?php foreach ($editorialReviews as $review): ?>
        <figure class="product-page__review">
            <blockquote><p><?= e($review['quote']) ?></p></blockquote>
            <figcaption><?= !empty($review['editorial']) ? 'Редакционная история' : e($review['author'] ?? '') ?></figcaption>
        </figure>
    <?php endforeach; ?>
<?php endif; ?>
