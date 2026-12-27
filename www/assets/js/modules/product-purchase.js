export function initProductPurchase() {
    const select = document.querySelector('[data-purchase-variant]');
    if (!select) return;

    const form = select.form;
    const price = form.querySelector('[data-purchase-price]');
    const stock = form.querySelector('[data-purchase-stock]');
    const submit = form.querySelector('[data-purchase-submit]');
    const preorderNote = form.querySelector('[data-purchase-preorder-note]');
    function update() {
        const { price: label, stock: availability, available, preorder } = select.selectedOptions[0].dataset;
        price.textContent = label;
        stock.textContent = availability;
        submit.disabled = available !== '1' && preorder !== '1';
        submit.textContent = preorder === '1' ? 'Предзаказать' : 'В корзину';
        preorderNote.hidden = preorder !== '1';
    }
    select.addEventListener('change', update);
    update();
}
