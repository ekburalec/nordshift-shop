const CITY_RADIUS_KM = 60;
const CITY_CONFIRMATION_KEY = 'nordshift-city-confirmation-shown';
const CITY_STORAGE_KEY = 'nordshift-city';

/** Select a city locally and display it throughout the storefront. */
export function initCityPicker() {
	const trigger = document.querySelector('[data-modal="city-dialog"]');
	if (!trigger) return;
	const label = trigger.querySelector('[data-current-city]');
	const fallbackCity = label.textContent.trim();
	const centers = JSON.parse(trigger.dataset.cityCenters);
	const savedCity = readCity();
	const driveCity = document.getElementById('drive-city');
	let city = Object.hasOwn(centers, savedCity) ? savedCity : '';
	let allowDrivePrefill = driveCity?.value === '';
	driveCity?.addEventListener('change', () => { allowDrivePrefill = false; });
	label.textContent = city || 'Выберите город';
	const prefillDriveCity = () => {
		if (!allowDrivePrefill) return;
		driveCity.value = Array.from(driveCity.options).some(option => option.value === city) ? city : '';
	};
	const selectCity = name => {
		city = name;
		try {
			localStorage.setItem(CITY_STORAGE_KEY, city);
		} catch {
			// The selection stays available for the lifetime of the page.
		}
		label.textContent = city;
		prefillDriveCity();
	};
	prefillDriveCity();

	const dialog = document.getElementById('city-dialog');
	const search = dialog.querySelector('input');
	const list = dialog.querySelector('[data-city-options]');
	const empty = dialog.querySelector('[data-city-empty]');
	const choices = Object.keys(centers).map(name => {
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
	if (!city && shouldShowCityConfirmation()) initCityConfirmation(trigger, fallbackCity, selectCity, centers);
}

function readCity() {
	try {
		return localStorage.getItem(CITY_STORAGE_KEY);
	} catch {
		return null;
	}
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

function initCityConfirmation(trigger, fallbackCity, selectCity, centers) {
	const location = trigger.parentElement;
	const prompt = location.querySelector('[data-city-confirmation]');
	prompt.hidden = false;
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
		const nearest = findNearbyCity(coords, centers);
		if (!nearest) return;
		suggestedCity = nearest;
		suggestedName.textContent = nearest;
	}, () => {
		// The default suggestion and manual city picker remain available.
	}, { timeout: 6000, maximumAge: 300000 });
}

function findNearbyCity({ latitude, longitude }, centers) {
	const toRadians = Math.PI / 180;
	let nearest = '';
	let shortestDistance = CITY_RADIUS_KM;
	for (const [name, [cityLatitude, cityLongitude]] of Object.entries(centers)) {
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
