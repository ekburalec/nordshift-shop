import { createCartItems, savePrototypeCart } from './prototype-cart-items.js';
import { money } from './prototype-state.js';

/** Open the current cart beside the storefront, with checkout on the cart page. */
export function initPrototypeCartDrawer() {
	const trigger = document.querySelector('[data-cart-drawer-trigger]');
	if (!trigger) return;

	document.body.insertAdjacentHTML('beforeend', `
		<dialog class="modal cart-drawer" id="cart-drawer" data-dialog aria-labelledby="cart-drawer-title">
			<div class="modal__header">
				<h2 id="cart-drawer-title">Корзина</h2>
				<button class="btn btn--ghost" type="button" data-modal-close aria-label="Закрыть корзину" autofocus>
					<svg class="icon" width="24" height="24" aria-hidden="true"><use href="assets/img/icons/sprite.svg#close"></use></svg>
				</button>
			</div>
			<div class="modal__body cart-drawer__body">
				<p data-drawer-empty hidden>В корзине пока пусто.</p>
				<div data-drawer-items></div>
				<button class="btn btn--link" type="button" data-drawer-undo hidden>Вернуть удалённый товар</button>
			</div>
			<div class="modal__footer cart-drawer__footer" data-drawer-summary>
				<p class="cart-drawer__total" role="status">
					<span>Итого за товары</span>
					<strong data-drawer-total></strong>
				</p>
				<a class="btn btn--primary btn--full-width" href="cart.html?checkout=1" data-drawer-checkout>Оформить заказ</a>
			</div>
		</dialog>
	`);

	const dialog = document.getElementById('cart-drawer');
	const container = dialog.querySelector('[data-drawer-items]');
	const close = dialog.querySelector('[data-modal-close]');
	const undo = dialog.querySelector('[data-drawer-undo]');
	const empty = dialog.querySelector('[data-drawer-empty]');
	const summary = dialog.querySelector('[data-drawer-summary]');
	const total = dialog.querySelector('[data-drawer-total]');
	const checkout = dialog.querySelector('[data-drawer-checkout]');
	let removed = null;

	const cartItems = createCartItems(container, savePrototypeCart, index => {
		const cart = cartItems.read();
		removed = { index, row: cart.splice(index, 1)[0] };
		undo.hidden = false;
		savePrototypeCart(cart);
		(container.querySelector(`[data-cart-remove="${Math.min(index, cart.length - 1)}"]`) || undo).focus();
	});
	const render = () => {
		const { count, subtotal, valid } = cartItems.render();
		empty.hidden = count > 0;
		summary.hidden = count === 0;
		total.textContent = money(subtotal);
		checkout.hidden = !valid;
	};

	undo.addEventListener('click', () => {
		if (!removed) return;
		const cart = cartItems.read();
		cart.splice(removed.index, 0, removed.row);
		const index = removed.index;
		removed = null;
		undo.hidden = true;
		savePrototypeCart(cart);
		(container.querySelector(`[data-cart-quantity="${index}"]`) || close).focus();
	});
	trigger.setAttribute('aria-haspopup', 'dialog');
	trigger.addEventListener('click', event => {
		if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
		event.preventDefault();
		render();
		dialog.showModal();
	});
	document.addEventListener('prototype:cart', () => {
		if (dialog.open) render();
	});
	dialog.addEventListener('close', () => {
		removed = null;
		undo.hidden = true;
	});
}
