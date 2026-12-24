export function initProductGallery() {
    const gallery = document.querySelector('[data-product-gallery]');
    if (!gallery) return;
    const image = gallery.querySelector('.product-gallery__image');
    const enlarged = document.querySelector('.product-page__enlarged');
    const buttons = [...gallery.querySelectorAll('[data-gallery-source]')];
    if (!image || !enlarged) return;

    const select = index => {
        const button = buttons[index];
        for (const item of [image, enlarged]) {
            item.src = button.dataset.gallerySource;
            item.srcset = button.dataset.gallerySrcset;
        }
        buttons.forEach((item, position) => item.setAttribute('aria-pressed', String(index === position)));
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
}
