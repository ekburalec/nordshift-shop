export function initProductGallery() {
    const gallery = document.querySelector('[data-product-gallery]');
    if (!gallery) return;
    const image = gallery.querySelector('.product-gallery__image');
    const imageNote = gallery.querySelector('[data-gallery-image-note]');
    const enlarged = document.querySelector('.product-page__enlarged');
    const buttons = [...gallery.querySelectorAll('[data-gallery-source]')];
    if (!image || !enlarged) return;

    const select = index => {
        const button = buttons[index];
        for (const item of [image, enlarged]) {
            item.srcset = button.dataset.gallerySrcset;
            item.src = button.dataset.gallerySource;
        }
        if (imageNote) imageNote.hidden = !button.hasAttribute('data-gallery-generated');
        buttons.forEach((item, position) => item.setAttribute('aria-pressed', String(index === position)));
    };
    buttons.forEach((button, index) => {
        button.addEventListener('click', () => select(index));
        button.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const step = ['ArrowRight', 'ArrowDown'].includes(event.key) ? 1 : -1;
            const next = (index + step + buttons.length) % buttons.length;
            select(next);
            buttons[next].focus();
        });
    });
}
