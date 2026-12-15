import { getProducts, money, imageUrl, publicUrl, readState } from './prototype-state.js';

/** Product identity, category-specific options, sizes and fixture fitment results. */
export function initPrototypeProduct() {
	const root = document.querySelector('[data-product-page]');
	if (!root) return;
	const id = new URLSearchParams(location.search).get('id') || 'summit';
	const preview = new URLSearchParams(location.search).get('preview') === '1';
	const product = getProducts().find(item => item.id === id && (preview || item.publication !== 'draft'));
	if (!product) {
		const heading = document.createElement('h1'); heading.textContent = 'Товар не найден';
		const text = document.createElement('p'); text.textContent = 'Возможно, товар снят с публикации. Выберите другой в каталоге.';
		const link = document.createElement('a'); link.href = publicUrl('catalog.html'); link.textContent = 'Перейти в каталог';
		root.replaceChildren(heading, text, link);
		return;
	}
	document.title = `${product.title} — NORDSHIFT`;
	const text = (hook, value) => { root.querySelector(`[data-product-${hook}]`).textContent = value; };
	text('title', product.title); text('article', product.article); text('price', money(product.price));
	text('stock', product.stock > 0 ? `В наличии: ${product.stock} шт. · демо` : 'Нет в наличии · демо');
	text('description', product.description); text('spec', product.spec);
	document.querySelectorAll('[data-product-image]').forEach(image => { image.src = imageUrl(product.image); image.alt = `Условное изображение: ${product.title}`; });
	const buy = root.querySelector('[data-product-buy]');
	buy.dataset.addToCart = product.id;
	buy.disabled = product.stock <= 0;
	buy.textContent = product.stock > 0 ? 'В корзину' : 'Нет в наличии';
	const quantity = root.querySelector('[data-product-quantity]');
	quantity.max = Math.max(1, product.stock);
	const favorite = root.querySelector('[data-product-favorite]');
	favorite.dataset.favorite = product.id;
	favorite.setAttribute('aria-pressed', String(readState('favorites').includes(product.id)));
	root.querySelector('[data-product-used]').hidden = !(product.id === 'polaris' || product.mileage > 0);
	const equipment = root.querySelector('[data-product-equipment]');
	equipment.hidden = product.category !== 'equipment';
	if (!equipment.hidden) {
		const size = equipment.querySelector('#product-size');
		const sizes = product.sizes ? product.sizes.split(',').map(value => value.trim()).filter(Boolean) : product.image === 'boots' ? ['41', '42', '43', '44'] : ['M', 'L', 'XL'];
		size.replaceChildren(new Option('Выберите размер', ''), ...sizes.map(value => new Option(value, value)));
		size.required = true;
		const color = equipment.querySelector('#product-color');
		const colors = product.colors ? product.colors.split(',').map(value => value.trim()).filter(Boolean) : ['Графит', 'Оранжевый'];
		color.replaceChildren(...colors.map(value => new Option(value, value === 'Графит' ? 'graphite' : value === 'Оранжевый' ? 'orange' : value)));
		const guide = document.querySelector('#size-dialog');
		const rows = product.image === 'helmet' ? sizes.map((value,index) => [value, `${57 + index * 2}–${58 + index * 2}`]) : product.image === 'boots' ? sizes.map((value,index) => [value, `${26 + index * .5}`]) : product.image === 'gloves' ? sizes.map((value,index) => [value, `${20 + index * 2}–${21 + index * 2}`]) : sizes.map((value,index) => [value, `${96 + index * 6}–${101 + index * 6}`]);
		guide.querySelector('thead th:nth-child(2)').textContent = product.image === 'helmet' ? 'Обхват головы, см' : product.image === 'boots' ? 'Длина стопы, см' : product.image === 'gloves' ? 'Обхват ладони, см' : 'Обхват груди, см';
		guide.querySelector('tbody').replaceChildren(...rows.map(([name, value]) => {
			const tr = document.createElement('tr'); const th = document.createElement('th'); th.scope = 'row'; th.textContent = name;
			const td = document.createElement('td'); td.textContent = value; tr.append(th,td); return tr;
		}));
	}
	const specs = [['Бренд', product.brand], ['Артикул', product.article], ['Раздел', { snowmobiles: 'Снегоходы', equipment: 'Экипировка', spare_parts: 'Запчасти' }[product.category]]];
	if (product.category === 'snowmobiles') specs.push(['Тип', product.kind || 'Не указан'], ['Год', product.year || 'Не указан'], ['Пробег', product.mileage ? `${product.mileage} км` : product.id === 'polaris' ? '1 200 км' : 'Без пробега']);
	if (product.category === 'equipment') specs.push(['Размеры', product.sizes || (product.image === 'boots' ? '41–44' : 'M–XL')], ['Температурный режим', 'Нет данных']);
	if (product.category === 'spare_parts') specs.push(['OEM-номер', product.oem || 'Не указан']);
	root.querySelector('[data-product-specs]').replaceChildren(...specs.map(([name, value]) => {
		const row = document.createElement('div'); const dt = document.createElement('dt'); dt.textContent = name;
		const dd = document.createElement('dd'); dd.textContent = value; row.append(dt,dd); return row;
	}));
	const compatibility = root.querySelector('[data-product-compatibility]');
	compatibility.hidden = product.category !== 'spare_parts';
	compatibility.querySelector('select').addEventListener('change', event => {
		compatibility.querySelector('[data-fitment-result]').textContent = !event.target.value ? 'Для проверки выберите снегоход.' : !product.vehicle ? 'Недостаточно данных. Уточните параметры и крепления.' : product.vehicle === event.target.value ? 'Подходит по демоданным. Перед покупкой подтвердите артикул.' : 'Не подходит по демоданным. Выберите другую деталь.';
	});
}
