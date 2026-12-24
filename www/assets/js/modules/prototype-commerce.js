import { getProducts, readState, writeState, money, imageUrl, publicUrl } from './prototype-state.js';
import { notify } from './notify.js';

/** Connect product cards and detail pages to the shared local cart and favorites. */
export function initPrototypeCommerce() {
	if (!document.querySelector('[data-cart-count]')) return;
	const products = getProducts();
	const results = document.querySelector('[data-catalog] #catalog-results');
	if (results) {
		const sample = results.firstElementChild;
		products.filter(product => !results.querySelector(`[data-catalog-item="${CSS.escape(product.id)}"]`)).forEach(product => {
			const clone = sample.cloneNode(true);
			clone.dataset.catalogItem = product.id;
			clone.querySelector('[data-product-card]').dataset.productId = product.id;
			clone.querySelectorAll('[data-add-to-cart]').forEach(button => { button.dataset.addToCart = product.id; });
			clone.querySelectorAll('[data-favorite]').forEach(button => { button.dataset.favorite = product.id; });
			clone.querySelector('input').id = `qty-catalog-${product.id}`;
			clone.querySelector('label').htmlFor = `qty-catalog-${product.id}`;
			results.append(clone);
		});
	}
	document.querySelectorAll('[data-product-card]').forEach(card => {
		const product = products.find(item => item.id === card.dataset.productId);
		if (!product) return;
		const item = card.closest('[data-catalog-item]');
		if (item && product.publication === 'draft') item.hidden = true;
		card.querySelectorAll('a').forEach(link => { link.href = publicUrl(`product.html?id=${encodeURIComponent(product.id)}`); });
		card.querySelector('.product-card__title a').textContent = product.title;
		card.querySelector('.product-card__price').textContent = money(product.price);
		card.querySelector('.product-card__article').textContent = product.article;
		card.querySelector('.product-card__image').src = imageUrl(product.image);
		card.querySelector('.product-card__image').alt = `Условное изображение: ${product.title}`;
		const availability = card.querySelector('.product-card__availability');
		availability.lastChild.textContent = product.stock > 0 ? 'В наличии · демо' : 'Нет в наличии · демо';
		card.querySelector('.product-card__specs p').textContent = product.spec;
		const buy = card.querySelector('[data-add-to-cart]');
		buy.disabled = product.stock <= 0;
		buy.textContent = product.stock > 0 ? 'В корзину' : 'Нет в наличии';
		card.querySelector('[data-card-quantity]').max = Math.max(1, product.stock);
		card.querySelector('[data-favorite]').setAttribute('aria-label', `В избранное: ${product.title}`);
	});
	const refresh = () => {
		const cart = readState('cart');
		document.querySelectorAll('[data-cart-count]').forEach(counter => { counter.textContent = cart.reduce((sum, row) => sum + row.quantity, 0); });
		const favorites = readState('favorites');
		document.querySelectorAll('[data-favorite]').forEach(button => { button.setAttribute('aria-pressed', String(favorites.includes(button.dataset.favorite))); });
		const list = document.querySelector('[data-favorites-list]');
		if (list) {
			list.replaceChildren();
			products.filter(product => favorites.includes(product.id)).forEach(product => {
				const row = document.createElement('li');
				const link = document.createElement('a');
				link.href = publicUrl(`product.html?id=${encodeURIComponent(product.id)}`);
				link.textContent = product.title;
				row.append(link);
				list.append(row);
			});
			document.querySelector('[data-favorites-empty]').hidden = list.childElementCount > 0;
		}
	};
	document.addEventListener('prototype:cart', refresh);
	document.addEventListener('prototype:favorites', refresh);
	document.addEventListener('click', event => {
		const favorite = event.target.closest('[data-favorite]');
		if (favorite) {
			const id = favorite.dataset.favorite;
			const favorites = readState('favorites');
			const active = favorites.includes(id);
			writeState('favorites', active ? favorites.filter(value => value !== id) : [...favorites, id]);
			refresh();
			notify(active ? 'Товар убран из избранного.' : 'Товар добавлен в избранное.');
		}
		const buy = event.target.closest('[data-add-to-cart]');
		if (!buy || buy.disabled) return;
		const product = products.find(item => item.id === buy.dataset.addToCart);
		if (!product || product.stock <= 0) return;
		const card = buy.closest('[data-product-card]');
		const detail = buy.closest('[data-product-page]');
		if (card && product.category === 'equipment') { location.href = publicUrl(`product.html?id=${encodeURIComponent(product.id)}`); return; }
		const input = card?.querySelector('[data-card-quantity]') || detail?.querySelector('[data-product-quantity]');
		if (input && (!input.reportValidity() || !Number.isInteger(input.valueAsNumber))) return;
		const size = detail && product.category === 'equipment' ? detail.querySelector('#product-size').value : '';
		if (product.category === 'equipment' && !size) { detail?.querySelector('#product-size').reportValidity(); return; }
		const color = detail && product.category === 'equipment' ? detail.querySelector('#product-color').value : '';
		const quantity = input ? input.valueAsNumber : 1;
		const cart = readState('cart');
		const total = cart.filter(row => row.id === product.id).reduce((sum, row) => sum + row.quantity, 0);
		if (total + quantity > product.stock) { notify('В корзине уже учтён доступный остаток этого товара.', 'warning'); return; }
		const existing = cart.find(row => row.id === product.id && row.size === size && row.color === color);
		if (existing) existing.quantity += quantity;
		else cart.push({ id: product.id, quantity, size, color });
		writeState('cart', cart);
		document.dispatchEvent(new CustomEvent('prototype:cart'));
		notify('Товар добавлен в корзину.', 'info', {
			href: publicUrl('cart.html'),
			label: 'Перейти в корзину'
		});
	});
	refresh();
}
