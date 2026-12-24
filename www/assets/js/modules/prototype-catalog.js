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

/** Filter, sort and paginate the same DOM cards in all three catalog layouts. */
export function initPrototypeCatalog() {
	const root = document.querySelector('[data-catalog]');
	if (!root) return;
	const form = root.querySelector('[data-catalog-filter]');
	const sortControl = root.querySelector('[data-catalog-sort]');
	if (form && matchMedia('(max-width: 899px)').matches) form.closest('details').open = false;
	const headerQuery = document.querySelector('#header-query');
	const results = root.querySelector('#catalog-results');
	const items = [...results.querySelectorAll('[data-catalog-item]')];
	const products = getProducts();
	const priceLimit = Math.max(2500000, ...products.map(product => product.price));
	const priceRange = root.querySelector('[data-filter-range]');
	priceRange.querySelectorAll('input[type="range"]').forEach(input => { input.max = priceLimit; });
	priceRange.querySelector('[data-range-max]').defaultValue = priceLimit;
	priceRange.querySelector('[data-range-value-max]').placeholder = String(priceLimit);
	const count = root.querySelector('[data-result-count]');
	const pagination = root.querySelector('[data-catalog-pagination]');
	const activeFilters = root.querySelector('[data-active-filters]');
	const heading = document.querySelector('[data-catalog-heading]');
	const field = name => form?.elements.namedItem(name);
	const params = new URLSearchParams(location.search);
	const categories = { all: 'Все товары', snowmobiles: 'Снегоходы', equipment: 'Экипировка', spare_parts: 'Запчасти' };
	const category = Object.hasOwn(categories, params.get('category')) ? params.get('category') : 'all';
	const requestedCollection = params.get('collection');
	let collection = category === 'snowmobiles' && Object.hasOwn(SNOWMOBILE_COLLECTIONS, requestedCollection) ? requestedCollection : '';
	const groups = [...form.querySelectorAll('[data-filter-group]')];
	const choices = name => [...form.querySelectorAll('input[type="checkbox"][name="' + name + '"]')];
	const selected = name => choices(name).filter(input => input.checked).map(input => input.value);
	const technicalValue = (product, key) => product.category === 'snowmobiles' ? product.filterAttributes?.[key] : undefined;
	const technicalChoices = (product, key) => {
		const value = technicalValue(product, key);
		return value === undefined ? [] : [String(value)];
	};
	const mileage = product => product.mileage ?? technicalValue(product, 'mileage');
	const rangeValues = {
		'engine-volume': product => technicalValue(product, 'engineVolume'),
		power: product => technicalValue(product, 'power'),
		seats: product => technicalValue(product, 'seats'),
		year: product => product.category === 'snowmobiles' ? product.year : undefined,
		mileage
	};
	const technicalRanges = [...form.querySelectorAll('[data-technical-range]')];
	const getSizes = product => product.sizes ? product.sizes.split(',').map(value => value.trim()) : product.image === 'boots' ? ['41', '42', '43', '44'] : ['M', 'L', 'XL'];
	const values = {
		brand: product => [product.brand],
		condition: product => product.category === 'snowmobiles' ? [mileage(product) > 0 || product.id === 'polaris' ? 'used' : 'new'] : [],
		kind: product => [product.kind],
		size: getSizes,
		'equipment-type': product => [product.image],
		'engine-cycle': product => product.collections || [],
		'driver-age': product => product.collections || [],
		dimensions: product => product.collections || [],
		country: product => technicalChoices(product, 'country'),
		'engine-type': product => technicalChoices(product, 'engineType'),
		'power-watts': product => technicalChoices(product, 'powerWatts'),
		'fuel-system': product => technicalChoices(product, 'fuelSystem'),
		transmission: product => technicalChoices(product, 'transmission'),
		'vehicle-color': product => technicalChoices(product, 'color'),
		'track-width': product => technicalChoices(product, 'trackWidth'),
		'vehicle-type': product => technicalChoices(product, 'vehicleType'),
		cooling: product => technicalChoices(product, 'cooling'),
		psm: product => technicalChoices(product, 'psm')
	};
	const brandList = form.querySelector('[data-filter-group="brand"] .filter-group__options');
	new Set(products.map(product => product.brand).filter(Boolean)).forEach(brand => {
		if (choices('brand').some(input => input.value === brand)) return;
		const label = brandList.querySelector('.filter-group__option').cloneNode(true);
		label.querySelector('input').value = brand;
		label.querySelector('span').textContent = brand;
		brandList.prepend(label);
	});
	choices('brand').forEach(input => { input.checked = input.value === params.get('brand'); });
	let query = params.get('q') || '';
	if (headerQuery) headerQuery.value = query;
	let page = 1;
	const pageSize = 6;
	const categoryGroups = root.querySelectorAll('[data-category-fields]');
	const error = root.querySelector('[data-filter-error]');
	const render = () => {
		categoryGroups.forEach(group => {
			group.hidden = group.dataset.categoryFields !== category && !(category === 'all' && group.dataset.categoryFields === 'snowmobiles');
		});
		const brands = selected('brand');
		const activeGroups = groups.filter(group => !group.closest('[hidden]'));
		const activeChoices = Object.fromEntries(activeGroups.map(group => [group.dataset.filterGroup, selected(group.dataset.filterGroup)]));
		const inStock = field('stock-only')?.checked;
		const min = field('price-min')?.valueAsNumber;
		const max = field('price-max')?.valueAsNumber;
		const ranges = technicalRanges.filter(group => !group.closest('[hidden]')).map(group => {
			const name = group.dataset.technicalRange;
			return {
				name,
				min: field(name + '-min').valueAsNumber,
				max: field(name + '-max').valueAsNumber
			};
		}).filter(range => Number.isFinite(range.min) || Number.isFinite(range.max));
		if (min > max || ranges.some(range => range.min > range.max)) {
			error.textContent = 'Значение «от» должно быть не больше значения «до».';
			return;
		}
		if (error) error.textContent = '';
		const searchText = query.trim();
		const needle = searchText.toLocaleLowerCase('ru');
		const baseMatches = products.filter(product => {
			if (product.publication === 'draft') return false;
			if (category !== 'all' && product.category !== category) return false;
			if (inStock && product.stock <= 0) return false;
			if (product.price < min || product.price > max) return false;
			if (needle && !`${product.title} ${product.brand} ${product.article} ${product.oem || ''}`.toLocaleLowerCase('ru').includes(needle)) return false;
			if (category === 'snowmobiles' && collection && !product.collections?.includes(collection)) return false;
			if (ranges.some(range => {
				const value = rangeValues[range.name](product);
				return !Number.isFinite(value) || value < range.min || value > range.max;
			})) return false;
			if (category === 'spare_parts' && field('garage-model')?.value && field('garage-year')?.value && product.vehicle !== field('garage-model').value) return false;
			return true;
		});
		const matchesChoices = (product, excluded) => Object.entries(activeChoices).every(([name, chosen]) =>
			name === excluded || !chosen.length || chosen.some(value => values[name](product).includes(value)));
		activeGroups.forEach(group => {
			const name = group.dataset.filterGroup;
			choices(name).forEach(input => {
				const count = baseMatches.filter(product => matchesChoices(product, name) && values[name](product).includes(input.value)).length;
				input.closest('label').querySelector('[data-filter-count]').textContent = count;
				input.disabled = count === 0 && !input.checked;
			});
		});
		let matches = baseMatches.filter(product => matchesChoices(product));
		const sort = sortControl.querySelector('input:checked').value;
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
		if (activeFilters) activeFilters.textContent = [categories[category], SNOWMOBILE_COLLECTIONS[collection], ...brands, ...activeGroups.filter(group => group.dataset.filterGroup !== 'brand').flatMap(group => choices(group.dataset.filterGroup).filter(input => input.checked).map(input => input.nextElementSibling.textContent)), needle ? `Поиск: ${searchText}` : '', inStock ? 'В наличии' : ''].filter(Boolean).join(' / ');
		if (heading) {
			const snowmobileSelection = category === 'snowmobiles' && (collection || brands.length);
			heading.textContent = snowmobileSelection ? ['Снегоходы', SNOWMOBILE_COLLECTIONS[collection], ...brands].filter(Boolean).join(' — ') : 'Каталог';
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
			query = '';
			if (headerQuery) headerQuery.value = '';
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
	sortControl.addEventListener('change', () => { page = 1; render(); });
	root.querySelector('[data-save-search]')?.addEventListener('click', () => {
		const searches = readState('searches');
		const filters = { category, ...Object.fromEntries(new FormData(form)) };
		groups.forEach(group => { filters[group.dataset.filterGroup] = selected(group.dataset.filterGroup); });
		searches.push({ filters, query });
		writeState('searches', searches.slice(-10));
		notify('Параметры поиска сохранены в этом браузере. Уведомления не включены.');
	});
	render();
}
