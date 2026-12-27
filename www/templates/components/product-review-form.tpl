<?php
$reviewInput = $reviewFeedback['input'] ?? [];
$reviewErrors = $reviewFeedback['errors'] ?? [];
?>
<form class="product-review-form product-review-form--new-review" method="post" action="<?= HOST ?>product/<?= e($product['slug']) ?>/review">
    <?= csrfField() ?>
    <div class="field">
        <label class="field__label" for="product-review-rating">Оценка от 1 до 5</label>
        <input class="input" type="number" name="rating" id="product-review-rating" min="1" max="5" step="1" required
            value="<?= e($reviewInput['rating'] ?? '') ?>"<?= isset($reviewErrors['rating']) ? ' aria-invalid="true" aria-describedby="review-rating-error"' : '' ?>>
        <?php if (isset($reviewErrors['rating'])): ?>
            <p class="field__error" id="review-rating-error"><?= e($reviewErrors['rating']) ?></p>
        <?php endif; ?>
    </div>
    <div class="field">
        <label class="field__label" for="product-review-text">Текст отзыва</label>
        <textarea class="input" name="body" id="product-review-text" rows="3" maxlength="<?= PRODUCT_REVIEW_BODY_LIMIT ?>" required<?= isset($reviewErrors['body']) ? ' aria-invalid="true" aria-describedby="review-body-error"' : '' ?>><?= e($reviewInput['body'] ?? '') ?></textarea>
        <?php if (isset($reviewErrors['body'])): ?>
            <p class="field__error" id="review-body-error"><?= e($reviewErrors['body']) ?></p>
        <?php endif; ?>
    </div>
    <div class="field">
        <label class="field__control">
            <input type="checkbox" name="consent" value="1" required<?= !empty($reviewInput['consent']) ? ' checked' : '' ?><?= isset($reviewErrors['consent']) ? ' aria-invalid="true" aria-describedby="review-consent-error"' : '' ?>>
            Согласен на публикацию текста и оценки после модерации
        </label>
        <?php if (isset($reviewErrors['consent'])): ?>
            <p class="field__error" id="review-consent-error"><?= e($reviewErrors['consent']) ?></p>
        <?php endif; ?>
    </div>
    <div><button class="btn btn--primary" type="submit">Отправить на модерацию</button></div>
</form>
