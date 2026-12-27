export function initCheckoutForm() {
    const layout = document.querySelector('[data-checkout-layout]');
    if (!layout?.querySelector('[data-checkout-form]')) return;

    let timer;
    let pending;
    let renderedForm;
    let renderedQuote;

    function refreshQuote(checkCart = false) {
        clearTimeout(timer);
        pending?.abort();

        const form = layout.querySelector('[data-checkout-form]');
        if (!form) return;

        const delivery = form.elements.delivery_method.value;
        const address = form.querySelector('[data-delivery-address]');
        const label = layout.querySelector('[data-summary-delivery]');
        const preorderHint = layout.querySelector('[data-delivery-preorder]');
        const needsAddress = delivery === 'transport';
        address.hidden = !needsAddress;
        if (preorderHint) preorderHint.hidden = !needsAddress;
        address.querySelectorAll('input').forEach(field => {
            field.disabled = !needsAddress;
            field.required = needsAddress;
        });

        const city = form.elements.delivery_city.value;
        const street = form.elements.delivery_address.value;
        const ready = needsAddress && city.trim() !== '' && street.trim() !== '';
        const token = form.elements.delivery_quote;
        const submitButton = form.querySelector('[type="submit"]');
        if (form !== renderedForm) {
            renderedForm = form;
            renderedQuote = {
                city: form.elements.delivery_city.defaultValue,
                street: form.elements.delivery_address.defaultValue,
                token: token.defaultValue,
                label: label.textContent,
            };
        }
        token.value = '';
        submitButton.disabled = ready;
        label.textContent = ready ? 'Рассчитываем доставку…' : needsAddress ? 'Укажите адрес доставки' : '0 ₽';
        const request = new AbortController();
        pending = request;
        const body = new URLSearchParams({
            _csrf: form.elements._csrf.value,
            checkout_key: form.elements.checkout_key.value,
            delivery_method: delivery,
            delivery_city: city,
            delivery_address: street,
        });
        timer = setTimeout(async () => {
            try {
                const response = await fetch(form.dataset.deliveryQuoteUrl, { method: 'POST', body, signal: request.signal });
                if (response.status === 409) {
                    await refreshCheckout(layout, form, request.signal);
                    if (!request.signal.aborted) refreshQuote();
                    return;
                }
                if (!response.ok) throw new Error('Не удалось получить расчёт');
                const quote = await response.json();
                if (!request.signal.aborted) {
                    label.textContent = quote.label;
                    token.value = quote.token ?? '';
                }
            } catch {
                if (!request.signal.aborted && ready) {
                    if (renderedQuote.token && renderedQuote.city === city && renderedQuote.street === street) {
                        label.textContent = renderedQuote.label;
                        token.value = renderedQuote.token;
                    } else {
                        label.textContent = 'Не удалось рассчитать доставку. Подтвердите адрес.';
                    }
                }
            } finally {
                if (!request.signal.aborted) submitButton.disabled = false;
            }
        }, checkCart ? 0 : 400);
    }

    layout.addEventListener('input', event => {
        if (event.target.matches('[data-delivery-address] input')) refreshQuote();
    });
    layout.addEventListener('change', event => {
        if (event.target.matches('[data-delivery-method]')) refreshQuote();
    });
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refreshQuote(true);
    });
    window.addEventListener('pageshow', event => {
        if (event.persisted) refreshQuote(true);
    });
    refreshQuote();
}

async function refreshCheckout(layout, form, signal) {
    const response = await fetch(window.location.href, { signal });
    if (!response.ok) throw new Error('Не удалось обновить оформление');
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    const updated = page.querySelector('[data-checkout-layout]');
    if (!updated || signal.aborted) return;

    const replacement = updated.querySelector('[data-checkout-form]');
    if (replacement) {
        for (const name of [
            'customer_first_name', 'customer_last_name', 'customer_phone', 'customer_email',
            'delivery_method', 'delivery_city', 'delivery_address', 'payment_method', 'customer_comment',
        ]) {
            const current = form.elements[name];
            const next = replacement.elements[name];
            if (next instanceof HTMLSelectElement && !Array.from(next.options).some(option => option.value === current.value)) {
                continue;
            }
            next.value = current.value;
        }
    }
    layout.replaceChildren(...updated.childNodes);
}
