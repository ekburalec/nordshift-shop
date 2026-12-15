import { getProducts, imageUrl } from './prototype-state.js';

/** Three manually selected illustration views; each card keeps its own selection. */
export function initProductCardGallery() {
	const cards = document.querySelectorAll('[data-product-card]');
	if (!cards.length) return;
	const products = getProducts();
	cards.forEach((card, index) => {
		const image = card.querySelector('[data-card-gallery-image]');
		const buttons = [...card.querySelectorAll('[data-card-slide]')];
		const product = products.find(item => item.id === card.dataset.productId);
		if (!image || !buttons.length || !product) return;
		image.id = `card-gallery-${index}`;
		const select = slide => {
			const url = imageUrl(product.image);
			image.src = slide ? url.replace('.svg', `-detail-${slide}.svg`) : url;
			image.alt = `Условное изображение: ${product.title}, ${slide ? `фрагмент ${slide}` : 'общий вид'}`;
			buttons.forEach((button, position) => {
				button.setAttribute('aria-pressed', String(position === slide));
				button.classList.toggle('product-card__indicator--active', position === slide);
			});
		};
		buttons.forEach((button, slide) => {
			button.disabled = false;
			button.setAttribute('aria-controls', image.id);
			button.setAttribute('aria-label', `Изображение ${slide + 1} из 3: ${product.title}`);
			button.addEventListener('click', () => select(slide));
			button.addEventListener('keydown', event => {
				let next;
				if (event.key === 'ArrowRight') next = (slide + 1) % buttons.length;
				if (event.key === 'ArrowLeft') next = (slide + buttons.length - 1) % buttons.length;
				if (next === undefined) return;
				event.preventDefault(); select(next); buttons[next].focus();
			});
		});
		select(0);
	});
}
