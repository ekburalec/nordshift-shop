import { readState, writeState } from './prototype-state.js';
import { notify } from './notify.js';

/** Remember the products marked for comparison in the tabular catalog. */
export function initPrototypeCatalogCompare() {
	const template = document.querySelector('[data-catalog-compare-template]');
	if (!template) return;

	const selected = new Set(readState('comparisons'));
	document.querySelectorAll('#catalog-results [data-product-card]').forEach(card => {
		const id = card.dataset.productId;
		const title = card.querySelector('.product-card__title').textContent.trim();
		const button = template.content.firstElementChild.cloneNode(true);
		button.setAttribute('aria-label', `Сравнить: ${title}`);

		const sync = () => {
			const active = selected.has(id);
			button.setAttribute('aria-pressed', String(active));
			button.title = active ? 'Убрать из сравнения' : 'Сравнить';
		};
		button.addEventListener('click', () => {
			const active = selected.has(id);
			if (active) selected.delete(id);
			else selected.add(id);
			writeState('comparisons', [...selected]);
			sync();
			notify(active ? 'Товар убран из сравнения.' : 'Товар отмечен для сравнения.');
		});
		sync();
		card.querySelector('.product-card__actions').append(button);
	});
}
