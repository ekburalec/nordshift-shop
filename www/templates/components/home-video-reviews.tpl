<section class="storefront-page__section video-reviews" id="video-reviews"
    data-video-reviews aria-labelledby="video-reviews-title">
    <h2 class="video-reviews__heading storefront-page__section-title" id="video-reviews-title">Видеообзоры снегоходов</h2>
    <?php if (!$hasPublishedVideoReviews): ?>
        <p class="video-reviews__intro">Видео готовятся к публикации</p>
    <?php endif; ?>
    <div class="video-reviews__carousel">
        <ul class="video-reviews__track" id="video-reviews-track" data-video-track tabindex="0"
            aria-label="Темы обзоров">
            <?php foreach ($videoReviews as $review): ?>
                <?php $isPreview = $review['url'] === null; ?>
                <li class="video-reviews__item">
                    <article class="video-reviews__card">
                        <img class="video-reviews__preview" src="<?= e(asset($review['cover'])) ?>"
                            alt="" width="400" height="225" loading="lazy">
                        <h3 class="video-reviews__title"><?= e($review['title']) ?></h3>
                        <div class="video-reviews__meta">
                            <?php if ($isPreview): ?>
                                <button class="btn btn--ghost video-reviews__watch" type="button" aria-haspopup="dialog"
                                    data-video-title="<?= e($review['title']) ?>"
                                    data-video-cover="<?= e(asset($review['cover'])) ?>" aria-label="Смотреть <?= e($review['title']) ?>">
                                    Смотреть
                                    <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                                        <use href="<?= asset('assets/img/icons/sprite.svg') ?>#chevron"></use>
                                    </svg>
                                </button>
                            <?php else: ?>
                                <time class="video-reviews__date" datetime="<?= e($review['published_at']) ?>">
                                    <?= e($review['formatted_date']) ?>
                                </time>
                                <a class="btn btn--ghost video-reviews__watch" href="<?= e($review['url']) ?>"
                                    target="_blank" rel="noopener noreferrer" data-video-title="<?= e($review['title']) ?>"
                                    data-video-embed="<?= e($review['embed_url'] ?? '') ?>" aria-label="Смотреть <?= e($review['title']) ?>">
                                    Смотреть
                                    <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                                        <use href="<?= asset('assets/img/icons/sprite.svg') ?>#chevron"></use>
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="video-reviews__controls" data-video-controls hidden>
        <button class="btn btn--secondary btn--icon video-reviews__previous" type="button" data-video-previous
            aria-controls="video-reviews-track" aria-label="Предыдущие карточки" disabled>
            <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                <use href="<?= asset('assets/img/icons/sprite.svg') ?>#chevron"></use>
            </svg>
        </button>
        <p class="video-reviews__status" data-video-status role="status"></p>
        <button class="btn btn--secondary btn--icon video-reviews__next" type="button" data-video-next
            aria-controls="video-reviews-track" aria-label="Следующие карточки" disabled>
            <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                <use href="<?= asset('assets/img/icons/sprite.svg') ?>#chevron"></use>
            </svg>
        </button>
    </div>
</section>
<dialog class="modal" id="video-review-dialog" data-dialog aria-labelledby="video-review-dialog-title">
    <div class="modal__header">
        <h2 class="video-reviews__dialog-title" id="video-review-dialog-title" data-video-dialog-title></h2>
        <button class="btn btn--ghost" type="button" data-modal-close autofocus>Закрыть</button>
    </div>
    <div class="modal__body">
        <div data-video-dialog-preview hidden>
            <img class="video-reviews__preview" data-video-dialog-cover alt="" width="960" height="540">
            <p class="video-reviews__preview-note">Видео готовится к публикации</p>
        </div>
        <div class="video-reviews__player" data-video-player hidden></div>
        <a class="btn btn--secondary" data-video-original target="_blank" rel="noopener noreferrer" hidden>
            Открыть на видеоплощадке
        </a>
    </div>
</dialog>
