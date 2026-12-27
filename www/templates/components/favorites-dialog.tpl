<dialog class="modal favorites-drawer" id="favorites-dialog" data-dialog data-favorites-url="<?= e(HOST . 'catalog/favorites') ?>" aria-labelledby="favorites-dialog-title">
    <div class="modal__header">
        <h2 id="favorites-dialog-title">Избранные товары</h2>
        <button class="btn btn--ghost storefront-page__favorite-action" type="button" data-modal-close aria-label="Закрыть избранное">
            <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                <use href="<?= asset('assets/img/icons/sprite.svg') ?>#close"></use>
            </svg>
        </button>
    </div>
    <div class="modal__body favorites-drawer__body">
        <ul class="storefront-page__favorites" data-favorites-list></ul>
        <p data-favorites-status role="status"></p>
    </div>
    <template data-favorites-row>
        <li class="storefront-page__favorite">
            <a></a>
            <button class="btn btn--ghost storefront-page__favorite-action" type="button" data-favorite-remove>
                <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                    <use href="<?= asset('assets/img/icons/sprite.svg') ?>#trash"></use>
                </svg>
            </button>
        </li>
    </template>
</dialog>
