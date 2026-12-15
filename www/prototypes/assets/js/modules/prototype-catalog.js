import { getProducts, readState, writeState } from './prototype-state.js';
import { notify } from './notify.js';

const SNOWMOBILE_COLLECTIONS = {
	'2-stroke': '2-тактные',
	'4-stroke': '4-тактные',
	large: 'большие',
	adult: 'взрослые',
	'two-seat': 'двухместные',
	kids: 'детские',
	long: 'длинные',
	hunting: 'для охоты',
	fishing: 'для рыбалки',
	short: 'короткие',
	mini: 'мини',
	touring: 'туристические',
	utility: 'утилитарные'
};
const SNOWMOBILE_BRANDS = ['RM', 'Darex Moto', 'IRBIS', 'MotoLand'];

/** Filter, sort and paginate the same DOM cards in all three catalog layouts. */
export function initPrototypeCatalog() {
	const root = document.querySelector('[data-catalog]');
	if (!root) return;
	const form = root.querySelector('[data-catalog-filter]');
	const sortControl = root.querySelector('[data-catalog-sort]');
	if (form && matchMedia('(max-width: 899px)').matches) form.closest('details').open = false;
	const search = root.querySelector('[data-catalog-search]');
	const query = search?.querySelector('input');
	const results = root.querySelector('#catalog-results');
	const items = [...results.querySelectorAll('[data-catalog-item]')];
	const products = getProducts();
	const count = root.querySelector('[data-result-count]');
	const pagination = root.querySelector('[data-catalog-pagination]');
	const activeFilters = root.querySelector('[data-active-filters]');
	const heading = document.querySelector('[data-catalog-heading]');
	const field = name => form?.elements.namedItem(name);
	const params = new URLSearchParams(location.search);
	const categories = { all: 'Все товары', snowmobiles: 'Снегоходы', equipment: 'Экипировка', spare_parts: 'Запчасти' };
	const categoryField = field('category');
	if (categoryField && Object.hasOwn(categories, params.get('category'))) categoryField.value = params.get('category');
	const requestedCollection = params.get('collection');
	let collection = categoryField?.value === 'snowmobiles' && Object.hasOwn(SNOWMOBILE_COLLECTIONS, requestedCollection) ? requestedCollection : '';
	const brandField = field('brand');
	const brands = new Set([...SNOWMOBILE_BRANDS, ...products.map(product => product.brand).filter(Boolean)]);
	if (brandField) {
		brands.forEach(brand => {
			if (![...brandField.options].some(option => option.value === brand)) brandField.add(new Option(brand, brand));
		});
		brandField.value = brands.has(params.get('brand')) ? params.get('brand') : '';
	}
	if (query) {
		query.value = params.get('q') || '';
		document.querySelector('#header-query').value = query.value;
	}
	let page = 1;
	const pageSize = 6;
	const categoryGroups = root.querySelectorAll('[data-category-fields]');
	const error = root.querySelector('[data-filter-error]');
	const render = () => {
		const category = categoryField?.value || 'all';
		categoryGroups.forEach(group => { group.hidden = group.dataset.categoryFields !== category; });
		const brand = brandField?.value;
		const inStock = field('stock-only')?.checked;
		const min = field('price-min')?.valueAsNumber;
		const max = field('price-max')?.valueAsNumber;
		const yearMin = field('year-min')?.valueAsNumber;
		const yearMax = field('year-max')?.valueAsNumber;
		if ((Number.isFinite(min) && Number.isFinite(max) && min > max) || (category === 'snowmobiles' && yearMin > yearMax)) {
			error.textContent = 'Значение «от» должно быть не больше значения «до».';
			return;
		}
		if (error) error.textContent = '';
		const searchText = query?.value.trim() || '';
		const needle = searchText.toLocaleLowerCase('ru');
		let matches = products.filter(product => {
			if (product.publication === 'draft') return false;
			if (category !== 'all' && product.category !== category) return false;
			if (brand && product.brand !== brand) return false;
			if (inStock && product.stock <= 0) return false;
			if (product.price < min || product.price > max) return false;
			if (needle && !`${product.title} ${product.brand} ${product.article} ${product.oem || ''}`.toLocaleLowerCase('ru').includes(needle)) return false;
			if (category === 'snowmobiles') {
				if (collection && !product.collections?.includes(collection)) return false;
				if (field('kind')?.value && product.kind !== field('kind').value) return false;
				if (product.year < yearMin || product.year > yearMax) return false;
				const used = product.mileage > 0 || product.id === 'polaris';
				if (field('condition')?.value === 'used' && !used) return false;
				if (field('condition')?.value === 'new' && used) return false;
			}
			if (category === 'equipment') {
				if (field('equipment-type')?.value && product.image !== field('equipment-type').value) return false;
				if (field('size')?.value) {
					const sizes = product.sizes ? product.sizes.split(',').map(value => value.trim()) : product.image === 'boots' ? ['41', '42', '43', '44'] : ['M', 'L', 'XL'];
					if (!sizes.includes(field('size').value)) return false;
				}
			}
			if (category === 'spare_parts' && field('garage-model')?.value && field('garage-year')?.value && product.vehicle !== field('garage-model').value) return false;
			return true;
		});
		const sort = sortControl.value;
		if (sort === 'price-asc') matches.sort((a,b) => a.price - b.price);
		if (sort === 'price-desc') matches.sort((a,b) => b.price - a.price);
		if (sort === 'name') matches.sort((a,b) => a.title.localeCompare(b.title, 'ru'));
		const pages = Math.max(1, Math.ceil(matches.length / pageSize));
		page = Math.min(page, pages);
		const visible = matches.slice((page - 1) * pageSize, page * pageSize).map(product => product.id);
		items.forEach(item => { item.hidden = !visible.includes(item.dataset.catalogItem); });
		matches.forEach(product => {
			const item = items.find(element => element.dataset.catalogItem === product.id);
			if (item) results.append(item);
		});
		count.textContent = `Найдено: ${matches.length}. Показано: ${visible.length}`;
		root.querySelector('[data-catalog-empty]').hidden = matches.length > 0;
		if (activeFilters) activeFilters.textContent = [categories[category], SNOWMOBILE_COLLECTIONS[collection], brand, needle ? `Поиск: ${searchText}` : '', inStock ? 'В наличии' : ''].filter(Boolean).join(' / ');
		if (heading) {
			const snowmobileSelection = category === 'snowmobiles' && (collection || brand);
			heading.textContent = snowmobileSelection ? ['Снегоходы', SNOWMOBILE_COLLECTIONS[collection], brand].filter(Boolean).join(' — ') : 'Каталог';
		}
		pagination.replaceChildren();
		if (pages > 1) for (let index = 1; index <= pages; index++) {
			const button = document.createElement('button');
			button.type = 'button';
			button.className = `btn btn--${index === page ? 'primary' : 'secondary'}`;
			button.textContent = String(index);
			button.setAttribute('aria-label', `Страница ${index}`);
			if (index === page) button.setAttribute('aria-current', 'page');
			button.addEventListener('click', () => { page = index; render(); results.scrollIntoView({ block: 'start' }); pagination.querySelector('[aria-current]')?.focus({ preventScroll: true }); });
			pagination.append(button);
		}
	};
	form?.addEventListener('submit', event => { event.preventDefault(); page = 1; render(); });
	form?.addEventListener('change', event => {
		if (event.target === categoryField) collection = '';
		if (event.target.id === 'garage-brand') {
			const brand = field('garage-brand').value;
			field('garage-model').replaceChildren(new Option('Выберите модель', ''), ...(brand ? [new Option(brand === 'Stels' ? 'Viking' : 'Summit', brand === 'Stels' ? 'viking' : 'summit')] : []));
			field('garage-model').disabled = !brand;
			field('garage-year').replaceChildren(new Option('Сначала выберите модель', ''));
			field('garage-year').disabled = true;
		}
		if (event.target.id === 'garage-model') {
			const model = field('garage-model').value;
			field('garage-year').replaceChildren(new Option('Выберите год', ''), ...(model ? [new Option(model === 'viking' ? '2025' : '2026', model === 'viking' ? '2025' : '2026')] : []));
			field('garage-year').disabled = !model;
		}
		page = 1;
		render();
	});
	const reset = () => {
		form.reset();
	};
	form?.addEventListener('reset', () => {
		queueMicrotask(() => {
			if (query) query.value = '';
			collection = '';
			page = 1;
			const garageModel = field('garage-model');
			const garageYear = field('garage-year');
			if (garageModel && garageYear) {
				garageModel.replaceChildren(new Option('Сначала выберите марку', ''));
				garageModel.disabled = true;
				garageYear.replaceChildren(new Option('Сначала выберите модель', ''));
				garageYear.disabled = true;
			}
			render();
		});
	});
	root.querySelector('[data-reset-catalog]')?.addEventListener('click', reset);
	search?.addEventListener('submit', event => { event.preventDefault(); page = 1; render(); });
	sortControl.addEventListener('change', () => { page = 1; render(); });
	root.querySelector('[data-save-search]')?.addEventListener('click', () => {
		const searches = readState('searches');
		searches.push({ filters: Object.fromEntries(new FormData(form)), query: query.value });
		writeState('searches', searches.slice(-10));
		notify('Параметры поиска сохранены в этом браузере. Уведомления не включены.');
	});
	render();
}
