export function initProductCardGallery() {
    const rotationDelay = 3000;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const visibilityCallbacks = new Map();
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) visibilityCallbacks.get(entry.target)(entry.isIntersecting);
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-product-card]').forEach(card => {
        const media = card.querySelector('.product-card__media');
        const image = media?.querySelector('.product-card__image');
        const imageNote = card.querySelector('[data-card-image-note]');
        const buttons = [...card.querySelectorAll('[data-card-src]')];
        if (!image || !buttons.length) return;
        let selected = 0;
        let visible = false;
        let manual = false;
        let timer;
        const select = index => {
            if (index === selected) return;
            selected = index;
            const button = buttons[index];
            image.srcset = button.dataset.cardSrcset;
            image.src = button.dataset.cardSrc;
            if (imageNote) imageNote.hidden = !button.hasAttribute('data-card-generated');
            buttons.forEach((item, position) => {
                item.setAttribute('aria-pressed', String(index === position));
                item.classList.toggle('product-card__indicator--active', index === position);
            });
        };

        const scheduleRotation = () => {
            clearTimeout(timer);
            if (!visible || manual || reducedMotion.matches || document.hidden
                || !card.classList.contains('product-card--grid') || card.matches(':focus-within')) return;
            timer = setTimeout(() => {
                if (card.classList.contains('product-card--grid')) select((selected + 1) % buttons.length);
                scheduleRotation();
            }, rotationDelay);
        };

        visibilityCallbacks.set(media, isVisible => {
            visible = isVisible;
            scheduleRotation();
        });
        observer.observe(media);
        card.closest('[data-product-view]')?.addEventListener('catalog:layout-change', scheduleRotation);
        card.addEventListener('focusin', scheduleRotation);
        card.addEventListener('focusout', () => queueMicrotask(scheduleRotation));
        reducedMotion.addEventListener('change', scheduleRotation);
        document.addEventListener('visibilitychange', scheduleRotation);

        media.addEventListener('pointermove', event => {
            if (event.pointerType !== 'mouse' || !card.classList.contains('product-card--grid')) return;
            const bounds = media.getBoundingClientRect();
            const zone = Math.floor((event.clientX - bounds.left) / bounds.width * buttons.length);
            if (zone < 0 || zone >= buttons.length) return;
            select(zone);
            scheduleRotation();
        });
        buttons.forEach((button, index) => {
            button.addEventListener('click', () => {
                manual = true;
                select(index);
                scheduleRotation();
            });
            button.addEventListener('keydown', event => {
                if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
                event.preventDefault();
                manual = true;
                const next = (index + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
                select(next);
                buttons[next].focus();
                scheduleRotation();
            });
        });
    });
}
