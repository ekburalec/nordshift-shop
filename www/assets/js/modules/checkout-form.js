export function initCheckoutForm() {
    const form = document.querySelector('[data-checkout-form]');
    if (!form) return;

    const delivery = form.querySelector('[data-delivery-method]');
    const address = form.querySelector('[data-delivery-address]');
    if (!delivery || !address) return;

    const fields = address.querySelectorAll('input');
    function syncAddress() {
        const needsAddress = delivery.value === 'transport';
        address.hidden = !needsAddress;
        fields.forEach(field => {
            field.disabled = !needsAddress;
            field.required = needsAddress;
        });
    }

    delivery.addEventListener('change', syncAddress);
    syncAddress();
}
