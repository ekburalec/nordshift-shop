export function initCartDrawer() {
    const drawer = document.querySelector('[data-cart-drawer]');
    if (!(drawer instanceof HTMLDialogElement)) return;

    const trigger = document.querySelector('[data-cart-trigger]');
    const count = trigger.querySelector('[data-cart-count]');
    const close = drawer.querySelector('[data-cart-close]');
    const body = drawer.querySelector('[data-cart-body]');
    const footer = drawer.querySelector('[data-cart-footer]');
    const summary = document.createElement('div');
    footer.prepend(summary);
    let busy = false;

    async function refresh(url, options = {}, previous = null) {
        busy = true;
        body.setAttribute('aria-busy', 'true');
        if (!drawer.open) {
            body.textContent = 'Загрузка корзины…';
            summary.replaceChildren();
            drawer.showModal();
        }
        try {
            const response = await fetch(url, options);
            if (!response.ok) throw new Error('Cart request failed: ' + response.status);
            const html = new DOMParser().parseFromString(await response.text(), 'text/html');
            const result = html.querySelector('[data-cart-result]');
            if (!result) throw new Error('Cart response is missing');
            count.textContent = result.dataset.count;
            body.replaceChildren(...result.querySelector('[data-cart-result-items]').childNodes);
            summary.replaceChildren(...result.querySelector('[data-cart-result-summary]').childNodes);
            if (drawer.open && previous) {
                const updatedForm = Array.from(body.querySelectorAll('[data-cart-line]'))
                    .find(form => form.dataset.cartLine === previous.line);
                const control = updatedForm?.querySelector('button[value="' + previous.operation + '"]:enabled');
                (control ?? updatedForm?.querySelector('button:enabled') ?? close).focus();
            }
        } catch (error) {
            console.error('Unable to load the cart', error);
            body.textContent = 'Не удалось обновить корзину. Откройте её страницу, чтобы проверить товары.';
            summary.replaceChildren();
        } finally {
            body.removeAttribute('aria-busy');
            busy = false;
        }
    }

    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.addEventListener('click', event => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (!busy) refresh(drawer.dataset.cartUrl);
    });
    close.addEventListener('click', () => drawer.close());
    drawer.addEventListener('click', event => {
        if (event.target !== drawer) return;
        if (event.clientX < drawer.getBoundingClientRect().left) drawer.close();
    });
    document.addEventListener('submit', event => {
        const form = event.target;
        if (!form.matches('[data-cart-form]') || !event.submitter) return;
        event.preventDefault();
        if (busy) return;
        const fields = new FormData(form, event.submitter);
        fields.set('drawer', '1');
        const previous = drawer.contains(form) ? { line: form.dataset.cartLine, operation: event.submitter.value } : null;
        refresh(form.action, { method: 'POST', body: fields }, previous);
    });
}
