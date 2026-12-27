import { notify } from './notify.js';

const storageKey = 'nordshift-comparison-products';
const limit = 4;

function readProductIds() {
	try {
		const ids = JSON.parse(localStorage.getItem(storageKey));
		if (!Array.isArray(ids)) return [];

		return [...new Set(ids.filter(id => typeof id === 'string' && /^[1-9][0-9]{0,18}$/.test(id)))]
			.slice(0, limit);
	} catch {
		return [];
	}
}

export function initProductComparison() {
	const counters = document.querySelectorAll('[data-comparison-count]');
	if (!counters.length) return;

	const buttons = document.querySelectorAll('[data-comparison-product]');

	function refresh(ids) {
		buttons.forEach(button => {
			const selected = ids.includes(button.dataset.comparisonProduct);
			button.setAttribute('aria-pressed', String(selected));
			button.title = selected ? 'Убрать из сравнения' : 'Сравнить';
		});
		counters.forEach(counter => {
			counter.textContent = String(ids.length);
		});
	}

	refresh(readProductIds());
	buttons.forEach(button => {
		button.disabled = false;
		button.addEventListener('click', () => {
			const id = button.dataset.comparisonProduct;
			const ids = readProductIds();
			const selected = ids.includes(id);
			if (!selected && ids.length === limit) {
				notify('Выбрано четыре снегохода. Нажмите «Сравнить» у одного из выбранных, чтобы убрать его.', 'warning');
				return;
			}

			const updated = selected ? ids.filter(value => value !== id) : [...ids, id];
			try {
				localStorage.setItem(storageKey, JSON.stringify(updated));
			} catch {
				notify('Не удалось сохранить список сравнения в браузере.', 'error');
				return;
			}

			refresh(updated);
		});
	});

	window.addEventListener('storage', event => {
		if (event.key === storageKey || event.key === null) refresh(readProductIds());
	});
	window.addEventListener('pageshow', () => refresh(readProductIds()));
}
