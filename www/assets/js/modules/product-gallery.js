export function initProductGallery() {
    const gallery = document.querySelector('[data-product-gallery]');
    if (!gallery) return;
    const image = gallery.querySelector('[data-modal="gallery-dialog"] img');
    const imageNote = gallery.querySelector('[data-gallery-image-note]');
    const dialog = document.getElementById('gallery-dialog');
    const enlarged = dialog?.querySelector('[data-gallery-enlarged] img');
    const buttons = [...gallery.querySelectorAll('[data-gallery-source]')];
    if (!image || !enlarged || buttons.length < 2) return;

    const photoPosition = dialog.querySelector('[data-gallery-position]');
    let selectedIndex = 0;

    const select = index => {
        selectedIndex = index;
        const button = buttons[index];
        for (const item of [image, enlarged]) {
            item.srcset = button.dataset.gallerySrcset;
            item.src = button.dataset.gallerySource;
        }
        if (imageNote) imageNote.hidden = !button.hasAttribute('data-gallery-generated');
        if (photoPosition) photoPosition.textContent = `${index + 1} из ${buttons.length}`;
        buttons.forEach((item, position) => item.setAttribute('aria-pressed', String(index === position)));
    };

    const move = step => select((selectedIndex + step + buttons.length) % buttons.length);

    buttons.forEach((button, index) => {
        button.addEventListener('click', () => select(index));
        button.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const step = ['ArrowRight', 'ArrowDown'].includes(event.key) ? 1 : -1;
            select((index + step + buttons.length) % buttons.length);
            buttons[selectedIndex].focus();
        });
    });

    dialog.querySelector('[data-gallery-previous]')?.addEventListener('click', () => move(-1));
    dialog.querySelector('[data-gallery-next]')?.addEventListener('click', () => move(1));
    dialog.addEventListener('keydown', event => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        move(event.key === 'ArrowRight' ? 1 : -1);
    });

    let swipeStart;
    enlarged.addEventListener('pointerdown', event => {
        if (event.pointerType !== 'touch' || !event.isPrimary) return;
        swipeStart = { id: event.pointerId, x: event.clientX, y: event.clientY };
    });
    enlarged.addEventListener('pointercancel', event => {
        if (event.pointerId === swipeStart?.id) swipeStart = undefined;
    });
    enlarged.addEventListener('pointerup', event => {
        if (event.pointerId !== swipeStart?.id) return;
        const horizontal = event.clientX - swipeStart.x;
        const vertical = event.clientY - swipeStart.y;
        swipeStart = undefined;
        if (Math.abs(horizontal) < 40 || Math.abs(horizontal) <= Math.abs(vertical)) return;
        move(horizontal < 0 ? 1 : -1);
    });
}
