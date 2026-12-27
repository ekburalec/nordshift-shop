import { notify } from './notify.js';

const storageKey = 'nordshift-favorite-products';
const limit = 100;
const emptyMessage = 'Добавляйте товары в избранное в каталоге или на странице товара.';

function readFavorites() {
	try {
		const ids = JSON.parse(localStorage.getItem(storageKey));
		return Array.isArray(ids)
			? [...new Set(ids.filter(id => typeof id === 'string' && /^[1-9][0-9]{0,18}$/.test(id)))].slice(0, limit)
			: [];
	} catch {
		return [];
	}
}

function writeFavorites(ids) {
	try {
		localStorage.setItem(storageKey, JSON.stringify(ids));
		return true;
	} catch {
		return false;
	}
}

export function initFavorites() {
	const dialog = document.querySelector('#favorites-dialog');
	if (!dialog) return;

	const list = dialog.querySelector('[data-favorites-list]');
	const status = dialog.querySelector('[data-favorites-status]');
	const rowTemplate = dialog.querySelector('[data-favorites-row]');
	const closeButton = dialog.querySelector('[data-modal-close]');
	const counters = document.querySelectorAll('[data-favorite-count]');
	let pendingRequest;

	function refreshFavorites(ids) {
		const selected = new Set(ids);
		counters.forEach(counter => {
			counter.textContent = String(selected.size);
		});
		document.querySelectorAll('[data-favorite]').forEach(button => {
			const saved = selected.has(button.dataset.favorite);
			button.setAttribute('aria-pressed', String(saved));
			button.title = saved ? 'Убрать из избранного' : 'В избранное';
			const label = button.querySelector('[data-favorite-label]');
			if (label) label.textContent = saved ? 'В избранном' : 'В избранное';
		});
	}

	async function loadFavorites() {
		pendingRequest?.abort();
		const ids = readFavorites();
		list.replaceChildren();
		status.textContent = ids.length ? 'Загружаем избранные товары…' : emptyMessage;
		if (!ids.length) return;

		const request = new AbortController();
		pendingRequest = request;
		const url = new URL(dialog.dataset.favoritesUrl);
		url.searchParams.set('ids', ids.join(','));

		try {
			const response = await fetch(url, { signal: request.signal });
			if (!response.ok) throw new Error('Cannot load favorite products');
			const { products } = await response.json();
			if (request.signal.aborted) return;

			const published = new Set(products.map(product => product.id));
			const availableIds = ids.filter(id => published.has(id));
			const storedIds = readFavorites();
			if (availableIds.length !== ids.length && storedIds.join(',') === ids.join(',')) {
				if (writeFavorites(availableIds)) refreshFavorites(availableIds);
			}

			list.replaceChildren(...products.map(product => {
				const row = rowTemplate.content.firstElementChild.cloneNode(true);
				const link = row.querySelector('a');
				link.href = product.url;
				link.textContent = product.title;
				const button = row.querySelector('[data-favorite-remove]');
				button.dataset.favoriteRemove = product.id;
				button.setAttribute('aria-label', `Убрать из избранного: ${product.title}`);
				return row;
			}));
			status.textContent = products.length ? '' : emptyMessage;
		} catch {
			if (!request.signal.aborted) {
				status.textContent = 'Не удалось загрузить избранное. Закройте окно и откройте его снова.';
			}
		}
	}

	refreshFavorites(readFavorites());
	dialog.addEventListener('toggle', () => {
		if (dialog.open) loadFavorites();
		else pendingRequest?.abort();
	});
	window.addEventListener('storage', event => {
		if (event.key !== storageKey && event.key !== null) return;
		refreshFavorites(readFavorites());
		if (dialog.open) loadFavorites();
	});
	window.addEventListener('pageshow', event => {
		if (!event.persisted) return;
		refreshFavorites(readFavorites());
		if (dialog.open) loadFavorites();
	});

	document.addEventListener('click', event => {
		const button = event.target.closest('[data-favorite], [data-favorite-remove]');
		if (!button) return;
		const removal = 'favoriteRemove' in button.dataset;
		const id = removal ? button.dataset.favoriteRemove : button.dataset.favorite;
		const ids = readFavorites();
		const selected = removal || ids.includes(id);
		if (!selected && ids.length >= limit) {
			notify('В избранном уже 100 товаров. Уберите один, чтобы добавить новый.', 'warning');
			return;
		}
		const updated = selected ? ids.filter(value => value !== id) : [...ids, id];
		if (!writeFavorites(updated)) {
			const error = 'Не удалось сохранить избранное в браузере.';
			if (removal) status.textContent = error;
			else notify(error, 'error');
			return;
		}

		refreshFavorites(updated);
		if (!removal) {
			if (selected) notify('Товар убран из избранного.');
			else dialog.showModal();
			return;
		}

		const row = button.closest('li');
		const nextRow = row.nextElementSibling ?? row.previousElementSibling;
		row.remove();
		status.textContent = list.childElementCount ? 'Товар убран из избранного.' : emptyMessage;
		(nextRow?.querySelector('[data-favorite-remove]') ?? closeButton).focus();
	});
}
