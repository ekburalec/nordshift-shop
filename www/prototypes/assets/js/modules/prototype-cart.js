import { money } from './prototype-state.js';
import { createCartItems, savePrototypeCart } from './prototype-cart-items.js';
import { notify } from './notify.js';

/** Run the cart page and the local checkout step. */
export function initPrototypeCart() {
	const root = document.querySelector('[data-cart-page]');
	if (!root) return;
	const items = root.querySelector('[data-cart-items]');
	const layout = root.querySelector('[data-cart-layout]');
	const empty = root.querySelector('[data-cart-empty]');
	const checkout = root.querySelector('[data-checkout]');
	const form = root.querySelector('[data-checkout-form]');
	const cartSection = root.querySelector('[data-cart-items-section]');
	const undo = root.querySelector('[data-cart-undo]');
	root.insertBefore(undo, layout);
	let removed = null;
	let checkingOut = false;
	let valid = true;

	const update = cart => {
		savePrototypeCart(cart);
		render();
	};
	const remove = index => {
		const next = cartItems.read();
		removed = { row: next.splice(index, 1)[0], index };
		undo.hidden = false;
		update(next);
		notify('Товар удалён. Его можно вернуть кнопкой над корзиной.');
		(items.querySelector(`[data-cart-remove="${Math.min(index, next.length - 1)}"]`) || undo).focus();
	};
	const cartItems = createCartItems(items, update, remove);
	const render = () => {
		const summary = cartItems.render();
		valid = summary.valid;
		empty.hidden = summary.count > 0;
		layout.hidden = summary.count === 0;
		root.querySelector('[data-summary-count]').textContent = summary.count;
		root.querySelector('[data-summary-subtotal]').textContent = money(summary.subtotal);
		root.querySelector('[data-summary-total]').textContent = money(summary.subtotal);
		root.querySelector('[data-open-checkout]').disabled = !valid;
		root.querySelector('[data-open-checkout]').hidden = checkingOut;
		form.querySelector('[type="submit"]').disabled = !valid;
		if (!valid && checkingOut) showCheckout(false);
	};
	const showCheckout = show => {
		checkingOut = show;
		checkout.hidden = !show;
		cartSection.hidden = show;
		root.querySelector('[data-open-checkout]').hidden = show;
		if (show) root.querySelector('[data-checkout-heading]').focus();
	};
	undo.addEventListener('click', () => {
		if (!removed) return;
		const cart = cartItems.read(); cart.splice(removed.index, 0, removed.row); update(cart); removed = null; undo.hidden = true;
		items.querySelector('[data-cart-quantity]')?.focus(); notify('Товар возвращён в корзину.');
	});
	root.querySelector('[data-open-checkout]').addEventListener('click', () => { if (valid) showCheckout(true); });
	root.querySelector('[data-back-to-cart]').addEventListener('click', () => { showCheckout(false); root.querySelector('[data-open-checkout]').focus(); });
	form.querySelector('#delivery-method').addEventListener('change', event => {
		const transport = event.target.value === 'transport';
		form.querySelector('[data-delivery-address]').hidden = !transport;
		form.querySelectorAll('[data-delivery-address] input').forEach(input => { input.required = transport; input.disabled = !transport; });
		form.querySelector('[data-delivery-hint]').textContent = transport ? 'Стоимость и сроки доставки согласуются отдельно. Итог за товары не включает перевозку.' : 'Самовывоз — без стоимости доставки в демосценарии. Адрес магазина согласуется.';
		root.querySelector('[data-summary-delivery]').textContent = transport ? 'По согласованию' : 'Самовывоз · 0 ₽';
	});
	form.querySelectorAll('[data-delivery-address] input').forEach(input => { input.disabled = true; });
	form.addEventListener('submit', async event => {
		event.preventDefault();
		if (!form.reportValidity() || !valid) return;
		const submit = form.querySelector('[type="submit"]');
		submit.disabled = true; submit.setAttribute('aria-busy', 'true'); submit.textContent = 'Оформляем демозаказ…';
		await new Promise(resolve => setTimeout(resolve, 450));
		form.reset();
		savePrototypeCart([]);
		layout.hidden = true; empty.hidden = true; undo.hidden = true;
		root.querySelector('[data-order-success]').hidden = false;
		root.querySelector('[data-success-heading]').focus();
		submit.removeAttribute('aria-busy'); submit.textContent = 'Подтвердить демозаказ';
	});
	render();
	if (valid && new URLSearchParams(location.search).get('checkout') === '1') showCheckout(true);
}
