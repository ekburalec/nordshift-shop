import { getProducts, readState, writeState, money, imageUrl, publicUrl } from './prototype-state.js';
import { notify } from './notify.js';

/** Share the line items, quantity controls and stock rules between both cart views. */
export function createCartItems(container, onUpdate, onRemove) {
	const products = new Map(getProducts().map(product => [product.id, product]));
	const read = () => readState('cart').filter(row => products.has(row.id));

	const render = () => {
		const cart = read();
		let subtotal = 0;
		let count = 0;
		let valid = cart.length > 0;
		const quantities = new Map();
		cart.forEach(row => quantities.set(row.id, (quantities.get(row.id) || 0) + row.quantity));
		const cards = cart.map((row, index) => {
			const product = products.get(row.id);
			const totalQuantity = quantities.get(row.id);
			const available = product.publication !== 'draft' && product.stock >= totalQuantity;
			subtotal += product.price * row.quantity;
			count += row.quantity;
			valid = valid && available;
			const maximum = Math.max(1, product.stock - totalQuantity + row.quantity);
			const changeQuantity = (quantity, control) => {
				const next = read();
				next[index].quantity = quantity;
				onUpdate(next);
				const nextControl = container.querySelector(`[data-cart-${control}="${index}"]`);
				const nextInput = container.querySelector(`[data-cart-quantity="${index}"]`);
				(nextControl && !nextControl.disabled ? nextControl : nextInput)?.focus({ preventScroll: true });
			};
			return buildItem(row, product, index, maximum, available, changeQuantity, () => onRemove(index));
		});
		container.replaceChildren(...cards);
		return { subtotal, count, valid };
	};
	return { read, render };
}

export function savePrototypeCart(cart) {
	writeState('cart', cart);
	document.dispatchEvent(new CustomEvent('prototype:cart'));
}

function buildItem(row, product, index, maximum, available, changeQuantity, onRemove) {
	const article = element('article', 'cart-page__item');
	const image = element('img');
	image.src = imageUrl(product.image);
	image.alt = '';
	image.width = 140;
	image.height = 140;
	const detail = element('div', 'cart-page__item-detail');
	const heading = element('h2');
	const link = element('a', '', product.title);
	link.href = publicUrl(`product.html?id=${encodeURIComponent(product.id)}`);
	heading.append(link);
	const colors = { graphite: 'Графит', orange: 'Оранжевый' };
	const variant = [row.size ? `Размер ${row.size}` : '', row.color ? (colors[row.color] || row.color) : '', product.article];
	detail.append(heading, element('p', 'field__hint', variant.filter(Boolean).join(' / ')), element('p', '', `${money(product.price)} за шт.`));

	const actions = element('div', 'cart-page__item-actions');
	const remove = element('button', 'btn btn--link', 'Удалить');
	remove.type = 'button';
	remove.dataset.cartRemove = String(index);
	remove.setAttribute('aria-label', `Удалить: ${product.title}`);
	remove.addEventListener('click', onRemove);
	actions.append(
		buildQuantity(row, product, index, maximum, changeQuantity),
		element('strong', '', money(product.price * row.quantity)),
		remove
	);
	article.append(image, detail, actions);
	if (!available) {
		const message = product.publication === 'draft' ? 'Товар снят с публикации. Удалите его для оформления.' : `Доступно ${product.stock} шт. Уменьшите количество или удалите товар.`;
		article.append(element('p', 'cart-page__item-error field__error', message));
	}
	return article;
}

function buildQuantity(row, product, index, maximum, changeQuantity) {
	const group = element('div', 'cart-page__quantity');
	const input = element('input', 'input cart-page__quantity-input');
	input.type = 'number';
	input.min = '1';
	input.max = String(maximum);
	input.step = '1';
	input.value = row.quantity;
	input.dataset.cartQuantity = String(index);
	input.setAttribute('aria-label', `Количество: ${product.title}`);
	input.addEventListener('change', () => {
		if (!input.reportValidity() || !Number.isInteger(input.valueAsNumber)) {
			input.value = row.quantity;
			notify('Укажите целое количество в пределах остатка.', 'warning');
			return;
		}
		changeQuantity(input.valueAsNumber, 'quantity');
	});

	const less = quantityButton('minus', `Уменьшить количество: ${product.title}`, row.quantity <= 1);
	less.dataset.cartMinus = String(index);
	less.addEventListener('click', () => changeQuantity(row.quantity - 1, 'minus'));
	const more = quantityButton('plus', `Увеличить количество: ${product.title}`, row.quantity >= maximum || product.publication === 'draft');
	more.dataset.cartPlus = String(index);
	more.addEventListener('click', () => changeQuantity(row.quantity + 1, 'plus'));
	group.append(less, input, more);
	return group;
}

function quantityButton(iconName, label, disabled) {
	const button = element('button', 'btn btn--ghost cart-page__quantity-button');
	button.type = 'button';
	button.disabled = disabled;
	button.setAttribute('aria-label', label);
	const ns = 'http://www.w3.org/2000/svg';
	const icon = document.createElementNS(ns, 'svg');
	icon.classList.add('icon');
	icon.setAttribute('width', '16');
	icon.setAttribute('height', '16');
	icon.setAttribute('aria-hidden', 'true');
	const use = document.createElementNS(ns, 'use');
	use.setAttribute('href', publicUrl(`assets/img/icons/sprite.svg#${iconName}`));
	icon.append(use);
	button.append(icon);
	return button;
}

function element(tag, className, text) {
	const node = document.createElement(tag);
	if (className) node.className = className;
	if (text !== undefined) node.textContent = text;
	return node;
}
