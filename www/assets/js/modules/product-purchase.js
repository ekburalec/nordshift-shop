export function initProductPurchase() {
    const select = document.querySelector('[data-purchase-variant]');
    if (!select) return;

    const form = select.form;
    const price = form.querySelector('[data-purchase-price]');
    const stock = form.querySelector('[data-purchase-stock]');
    const submit = form.querySelector('[data-purchase-submit]');
    function update() {
        const { price: label, stock: availability, available } = select.selectedOptions[0].dataset;
        price.textContent = label;
        stock.textContent = availability;
        submit.disabled = available !== '1';
    }
    select.addEventListener('change', update);
    update();
}
