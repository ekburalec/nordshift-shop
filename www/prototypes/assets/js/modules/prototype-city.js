import { readState, writeState } from './prototype-state.js';

const CITY_CENTERS = {
	'Москва': [55.76, 37.62],
	'Самара': [53.20, 50.15],
	'Саратов': [51.53, 46.03],
	'Екатеринбург': [56.84, 60.61],
	'Уфа': [54.74, 55.97],
	'Казань': [55.79, 49.12],
	'Воронеж': [51.67, 39.18],
	'Нижний Новгород': [56.33, 44.00],
	'Пермь': [58.01, 56.25],
	'Челябинск': [55.16, 61.40],
	'Ижевск': [56.85, 53.20],
	'Санкт-Петербург': [59.93, 30.34],
	'Ульяновск': [54.32, 48.40]
};
const CITY_RADIUS_KM = 60;
const CITY_CONFIRMATION_KEY = 'nordshift-prototype-v1-city-confirmation-shown';

/** Select a city locally and display it throughout the storefront prototype. */
export function initPrototypeCity() {
	const trigger = document.querySelector('[data-modal="city-dialog"]');
	if (!trigger) return;
	const label = trigger.querySelector('[data-current-city]');
	const fallbackCity = label.textContent.trim();
	const savedCity = readState('city');
	let city = Object.hasOwn(CITY_CENTERS, savedCity) ? savedCity : '';
	label.textContent = city || 'Выберите город';
	const selectCity = name => {
		city = name;
		writeState('city', city);
		label.textContent = city;
	};

	document.body.insertAdjacentHTML('beforeend', `
		<dialog class="modal city-picker" id="city-dialog" data-dialog aria-labelledby="city-dialog-title">
			<div class="modal__header">
				<h2 id="city-dialog-title">Выберите город</h2>
				<button class="btn btn--ghost" type="button" data-modal-close aria-label="Закрыть окно">
					<svg class="icon" width="24" height="24" aria-hidden="true"><use href="assets/img/icons/sprite.svg#close"></use></svg>
				</button>
			</div>
			<div class="modal__body city-picker__body">
				<label class="sr-only" for="city-search">Поиск по городам</label>
				<input class="input" id="city-search" type="search" placeholder="Введите название города" autocomplete="off" autofocus>
				<ul class="city-picker__list" data-city-options></ul>
				<p data-city-empty role="status" hidden>Города не найдены.</p>
			</div>
		</dialog>
	`);

	const dialog = document.getElementById('city-dialog');
	const search = dialog.querySelector('input');
	const list = dialog.querySelector('[data-city-options]');
	const empty = dialog.querySelector('[data-city-empty]');
	const choices = Object.keys(CITY_CENTERS).map(name => {
		const item = document.createElement('li');
		const button = document.createElement('button');
		const pin = trigger.querySelector('svg').cloneNode(true);
		button.className = 'btn btn--link city-picker__option';
		button.type = 'button';
		button.append(pin, name);
		button.addEventListener('click', () => {
			selectCity(name);
			dialog.close();
		});
		item.append(button);
		return { item, button, name };
	});
	list.append(...choices.map(choice => choice.item));

	const filterCities = () => {
		const query = normalize(search.value.trim());
		choices.forEach(({ item, button, name }) => {
			item.hidden = !normalize(name).includes(query);
			button.setAttribute('aria-pressed', String(name === city));
		});
		empty.hidden = choices.some(({ item }) => !item.hidden);
	};
	trigger.addEventListener('click', () => {
		search.value = '';
		filterCities();
	});
	search.addEventListener('input', filterCities);
	search.addEventListener('keydown', event => {
		if (event.key !== 'Enter') return;
		event.preventDefault();
		const matches = choices.filter(({ item }) => !item.hidden);
		if (matches.length === 1) matches[0].button.click();
	});
	trigger.disabled = false;
	if (!city && shouldShowCityConfirmation()) initCityConfirmation(trigger, fallbackCity, selectCity);
}

function shouldShowCityConfirmation() {
	try {
		if (sessionStorage.getItem(CITY_CONFIRMATION_KEY) !== null) return false;
		sessionStorage.setItem(CITY_CONFIRMATION_KEY, '1');
	} catch (error) {
		console.warn('City confirmation session storage unavailable.', error.name);
	}
	return true;
}

function initCityConfirmation(trigger, fallbackCity, selectCity) {
	const location = document.createElement('div');
	location.className = 'store-header__location';
	trigger.before(location);
	location.append(trigger);
	location.insertAdjacentHTML('beforeend', `
		<div class="city-confirmation" data-city-confirmation role="group" aria-labelledby="city-confirmation-question">
			<p id="city-confirmation-question" aria-live="polite">Ваш город — <strong></strong>?</p>
			<div class="city-confirmation__actions">
				<button class="btn btn--primary btn--small" type="button" data-city-confirm>Да</button>
				<button class="btn btn--secondary btn--small" type="button" data-city-manual>Нет</button>
			</div>
		</div>
	`);
	const prompt = location.querySelector('[data-city-confirmation]');
	const suggestedName = prompt.querySelector('strong');
	let suggestedCity = fallbackCity;
	suggestedName.textContent = suggestedCity;

	const dismiss = () => { prompt.hidden = true; };
	window.addEventListener('pagehide', dismiss, { once: true });
	trigger.addEventListener('click', dismiss);
	prompt.querySelector('[data-city-confirm]').addEventListener('click', () => {
		selectCity(suggestedCity);
		dismiss();
		trigger.focus();
	});
	prompt.querySelector('[data-city-manual]').addEventListener('click', () => {
		dismiss();
		trigger.focus();
		trigger.click();
	});
	document.addEventListener('click', event => {
		if (!location.contains(event.target)) dismiss();
	});
	document.addEventListener('keydown', event => {
		if (prompt.hidden || event.key !== 'Escape') return;
		if (prompt.contains(document.activeElement)) trigger.focus();
		dismiss();
	});

	navigator.geolocation?.getCurrentPosition(({ coords }) => {
		if (prompt.hidden) return;
		const nearest = findNearbyCity(coords);
		if (!nearest) return;
		suggestedCity = nearest;
		suggestedName.textContent = nearest;
	}, () => {
		// The default suggestion and manual city picker remain available.
	}, { timeout: 6000, maximumAge: 300000 });
}

function findNearbyCity({ latitude, longitude }) {
	const toRadians = Math.PI / 180;
	let nearest = '';
	let shortestDistance = CITY_RADIUS_KM;
	for (const [name, [cityLatitude, cityLongitude]] of Object.entries(CITY_CENTERS)) {
		const deltaLat = (cityLatitude - latitude) * toRadians;
		const deltaLon = (cityLongitude - longitude) * toRadians;
		const chord = Math.sin(deltaLat / 2) ** 2
			+ Math.cos(latitude * toRadians) * Math.cos(cityLatitude * toRadians) * Math.sin(deltaLon / 2) ** 2;
		const distance = 12742 * Math.asin(Math.min(1, Math.sqrt(chord)));
		if (distance > shortestDistance) continue;
		shortestDistance = distance;
		nearest = name;
	}
	return nearest;
}

function normalize(value) {
	return value.toLocaleLowerCase('ru').replaceAll('ё', 'е');
}
