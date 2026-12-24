import { products } from './prototype-data.js';
import { notify } from './notify.js';

const memory = new Map();
const defaults = {
	cart: [{ id: 'helmet', quantity: 1, size: 'M', color: 'graphite' }, { id: 'belt', quantity: 1, size: '', color: '' }],
	favorites: [], comparisons: [], edits: {}, orders: {}, theme: false, searches: [], city: ''
};
let storageWarning = false;

/** Storage belongs only to these prototypes. Customer contacts are never stored. */
export function readState(key) {
	if (memory.has(key)) return structuredClone(memory.get(key));
	try {
		const raw = localStorage.getItem(`nordshift-prototype-v1-${key}`);
		if (raw !== null) {
			const value = JSON.parse(raw);
			if (validState(key, value)) return value;
			console.warn(`Invalid prototype state: ${key}`);
		}
	} catch (error) {
		console.warn('Prototype storage unavailable; using session memory.', error.name);
	}
	return structuredClone(defaults[key]);
}

function validState(key, value) {
	if (key === 'theme') return typeof value === 'boolean';
	if (key === 'city') return typeof value === 'string';
	if (key === 'cart') return Array.isArray(value) && value.every(row => row && typeof row.id === 'string' && Number.isInteger(row.quantity) && row.quantity > 0 && typeof row.size === 'string' && typeof row.color === 'string');
	if (key === 'favorites' || key === 'comparisons') return Array.isArray(value) && value.every(id => typeof id === 'string');
	if (key === 'searches') return Array.isArray(value);
	return value && typeof value === 'object' && !Array.isArray(value);
}

export function writeState(key, value) {
	memory.set(key, structuredClone(value));
	try {
		localStorage.setItem(`nordshift-prototype-v1-${key}`, JSON.stringify(value));
	} catch (error) {
		console.warn('Prototype changes retained in session memory.', error.name);
		if (!storageWarning) {
			notify('Хранилище браузера недоступно. Изменения останутся до перезагрузки.', 'warning');
			storageWarning = true;
		}
	}
}

export function getProducts() {
	const edits = readState('edits');
	const merged = products.map(product => ({ ...product, ...(edits[product.id] || {}) }));
	Object.entries(edits).forEach(([id, product]) => {
		if (!merged.some(item => item.id === id) && product && product.title && Number.isFinite(product.price)) merged.push({ ...product, id });
	});
	return merged;
}

export function money(amount) {
	return new Intl.NumberFormat('ru-RU', { style: 'currency', currency: 'RUB', maximumFractionDigits: 0 }).format(amount);
}

export function imageUrl(name) {
	const allowed = ['snowmobile', 'helmet', 'suit', 'boots', 'gloves', 'belt', 'oil', 'box'];
	return new URL(`../../img/${allowed.includes(name) ? name : 'snowmobile'}.svg`, import.meta.url).href;
}

export function publicUrl(page) {
	return new URL(`../../../${page}`, import.meta.url).href;
}
