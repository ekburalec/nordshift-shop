import { getProducts, readState, writeState, imageUrl, publicUrl } from './prototype-state.js';

/** Edit fixture data locally; preview selected images without uploading them. */
export function initPrototypeEditor() {
	const form = document.querySelector('[data-product-editor]');
	if (!form) return;
	const params = new URLSearchParams(location.search);
	const creating = params.has('new');
	const id = creating ? `demo-${crypto.randomUUID()}` : (params.get('id') || 'summit');
	const current = creating ? { id, title: '', category: 'snowmobiles', brand: '', article: '', description: '', price: '', stock: 0, image: 'snowmobile', publication: 'draft' } : getProducts().find(item => item.id === id);
	if (!current) {
		form.replaceChildren(); const text = document.createElement('p'); text.textContent = 'Товар не найден. Вернитесь к списку товаров.'; form.append(text); return;
	}
	const field = name => form.querySelector(`#edit-${name}`);
	const mappings = { title: 'title', category: 'category', brand: 'brand', article: 'article', description: 'description', price: 'price', stock: 'stock', kind: 'kind', year: 'year', mileage: 'mileage', sizes: 'sizes', colors: 'colors', oem: 'oem', vehicle: 'vehicle', video: 'video', publication: 'publication' };
	Object.entries(mappings).forEach(([name, property]) => {
		if (current[property] !== undefined) field(name).value = current[property];
	});
	if (current.id === 'polaris' && current.mileage === undefined) field('mileage').value = 1200;
	form.querySelector('[data-editor-preview]').src = imageUrl(current.image);
	const view = form.querySelector('[data-editor-view]');
	view.href = publicUrl(`product.html?id=${encodeURIComponent(id)}&preview=1`);
	view.textContent = 'Предпросмотр';
	view.hidden = creating;
	if (creating) {
		document.querySelector('h1').textContent = 'Новый товар'; document.title = 'Новый товар — NORDSHIFT';
	} else document.title = `Редактор: ${current.title} — NORDSHIFT`;
	const category = () => {
		form.querySelectorAll('[data-editor-category]').forEach(group => {
			group.hidden = group.dataset.editorCategory !== field('category').value;
			group.querySelectorAll('input, select').forEach(input => { input.disabled = group.hidden; });
		});
	};
	field('category').addEventListener('change', category); category();
	let previewUrl = null;
	let invalidImage = false;
	field('photo').addEventListener('change', () => {
		const file = field('photo').files[0];
		const error = form.querySelector('[data-image-error]');
		if (previewUrl) { URL.revokeObjectURL(previewUrl); previewUrl = null; }
		invalidImage = Boolean(file && (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024));
		error.textContent = invalidImage ? 'Выберите JPG, PNG или WebP размером до 5 МБ.' : '';
		if (!file || invalidImage) { form.querySelector('[data-editor-preview]').src = imageUrl(current.image); return; }
		previewUrl = URL.createObjectURL(file);
		form.querySelector('[data-editor-preview]').src = previewUrl;
	});
	window.addEventListener('pagehide', () => { if (previewUrl) URL.revokeObjectURL(previewUrl); });
	form.addEventListener('submit', async event => {
		event.preventDefault();
		if (!form.reportValidity() || invalidImage) return;
		for (const name of ['title', 'brand', 'article', 'description']) {
			if (!field(name).value.trim()) { field(name).setCustomValidity('Заполните поле текстом.'); field(name).reportValidity(); field(name).addEventListener('input', () => field(name).setCustomValidity(''), { once: true }); return; }
		}
		const submit = form.querySelector('[type="submit"]'); submit.disabled = true; submit.setAttribute('aria-busy', 'true'); submit.textContent = 'Сохраняем…';
		const saved = { ...current, id };
		Object.entries(mappings).forEach(([name, property]) => { if (!field(name).disabled) saved[property] = field(name).value.trim(); });
		for (const name of ['price', 'stock', 'year', 'mileage']) if (!field(name).disabled) saved[name] = Number(field(name).value);
		saved.image = saved.category === current.category ? current.image : { snowmobiles: 'snowmobile', equipment: 'helmet', spare_parts: 'belt' }[saved.category];
		saved.spec = saved.category === 'snowmobiles' ? `${saved.kind || 'Тип не указан'} / ${saved.year || 'Год не указан'} / ${saved.mileage > 0 ? `${saved.mileage} км` : 'Новый'}` : saved.category === 'equipment' ? `Размеры ${saved.sizes || 'уточняются'}` : 'Совместимость по модели';
		await new Promise(resolve => setTimeout(resolve, 350));
		const edits = readState('edits'); edits[id] = saved; writeState('edits', edits);
		form.querySelector('[data-editor-feedback]').textContent = 'Товар сохранён в этом браузере. Выбранное фото используется только для предпросмотра.';
		submit.disabled = false; submit.removeAttribute('aria-busy'); submit.textContent = 'Сохранить товар';
		view.hidden = false;
		history.replaceState(null, '', `product-form.html?id=${encodeURIComponent(id)}`);
		document.querySelector('h1').textContent = 'Редактор товара';
	});
}
