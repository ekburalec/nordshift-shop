import { notify } from './notify.js';

const storageKey = 'nordshift-comparison-products';
const limit = 4;

function comparisonUrl(base, ids) {
	const url = new URL(base);
	url.searchParams.delete('ids');
	if (ids.length) url.searchParams.set('ids', ids.join(','));
	return url.href;
}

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

function saveProductIds(ids) {
	try {
		localStorage.setItem(storageKey, JSON.stringify(ids));
		return true;
	} catch {
		notify('Не удалось сохранить список сравнения в браузере.', 'error');
		return false;
	}
}

function initComparisonDifferences(page) {
	const filter = page.querySelector('[data-comparison-filter]');
	if (!filter) return;

	const toggle = filter.querySelector('[data-comparison-differences]');
	const status = page.querySelector('[data-comparison-difference-status]');
	const matchingRows = page.querySelectorAll('[data-comparison-same]');
	const hasDifferences = page.querySelector('[data-comparison-row]:not([data-comparison-same])') !== null;

	function updateRows() {
		matchingRows.forEach(row => { row.hidden = toggle.checked; });
		status.textContent = toggle.checked && !hasDifferences ? 'Различий нет.' : '';
	}

	toggle.addEventListener('change', updateRows);
	updateRows();
	filter.hidden = false;
}

function initComparisonPage(page) {
	initComparisonDifferences(page);
	const omittedIds = JSON.parse(page.dataset.comparisonOmitted);
	const savedIds = readProductIds();
	const availableIds = savedIds.filter(id => !omittedIds.includes(id));
	if (availableIds.length !== savedIds.length) saveProductIds(availableIds);

	const removeButtons = Array.from(page.querySelectorAll('[data-comparison-remove]'));
	const displayedIds = removeButtons.map(button => button.dataset.comparisonRemove);
	removeButtons.forEach(button => {
		button.disabled = false;
		button.addEventListener('click', () => {
			const id = button.dataset.comparisonRemove;
			const savedIds = readProductIds();
			if (savedIds.includes(id) && !saveProductIds(savedIds.filter(value => value !== id))) return;

			window.location.replace(comparisonUrl(window.location.href, displayedIds.filter(value => value !== id)));
		});
	});
}

export function initProductComparison() {
	const counters = document.querySelectorAll('[data-comparison-count]');
	if (!counters.length) return;

	const buttons = document.querySelectorAll('[data-comparison-product]');
	const links = document.querySelectorAll('[data-comparison-link]');
	const page = document.querySelector('[data-comparison-page]');
	if (page) initComparisonPage(page);

	function refresh(ids) {
		buttons.forEach(button => {
			const selected = ids.includes(button.dataset.comparisonProduct);
			button.setAttribute('aria-pressed', String(selected));
			button.title = selected ? 'Убрать из сравнения' : 'Сравнить';
		});
		counters.forEach(counter => {
			counter.textContent = String(ids.length);
		});
		links.forEach(link => {
			link.href = comparisonUrl(link.href, ids);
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
			if (saveProductIds(updated)) refresh(updated);
		});
	});

	window.addEventListener('storage', event => {
		if (event.key === storageKey || event.key === null) refresh(readProductIds());
	});
	window.addEventListener('pageshow', event => {
		if (page && event.persisted) {
			window.location.reload();
			return;
		}
		refresh(readProductIds());
	});
}
