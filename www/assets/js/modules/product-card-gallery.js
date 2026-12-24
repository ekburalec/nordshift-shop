export function initProductCardGallery() {
    document.querySelectorAll('[data-product-card]').forEach(card => {
        const image = card.querySelector('.product-card__image');
        const buttons = [...card.querySelectorAll('[data-card-src]')];
        if (!image || !buttons.length) return;
        const select = index => {
            const button = buttons[index];
            image.src = button.dataset.cardSrc;
            image.srcset = button.dataset.cardSrcset;
            buttons.forEach((item, position) => {
                item.setAttribute('aria-pressed', String(index === position));
                item.classList.toggle('product-card__indicator--active', index === position);
            });
        };
        buttons.forEach((button, index) => {
            button.addEventListener('click', () => select(index));
            button.addEventListener('keydown', event => {
                if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
                event.preventDefault();
                const next = (index + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
                select(next);
                buttons[next].focus();
            });
        });
    });
}
