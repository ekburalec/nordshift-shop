import { getProducts, readState, money, imageUrl } from './prototype-state.js';
import { orders } from './prototype-orders.js';

const categories = { snowmobiles: 'Снегоходы', equipment: 'Экипировка', spare_parts: 'Запчасти' };
const statuses = { new: 'Новый', processing: 'В обработке', shipped: 'Передан в доставку', completed: 'Завершён', cancelled: 'Отменён' };

/** Search and filter local products or orders without changing their records. */
export function initPrototypeAdminList() {
	const root = document.querySelector('[data-admin-products], [data-admin-orders]');
	if (!root) return;
	const productList = root.hasAttribute('data-admin-products');
	const rows = [...root.querySelectorAll('tbody tr')];
	const products = getProducts();
	if (productList) products.forEach(product => {
		let row = rows.find(item => item.dataset.adminProduct === product.id);
		if (!row) {
			row = rows[0].cloneNode(true); row.dataset.adminProduct = product.id;
			root.querySelector('tbody').append(row); rows.push(row);
		}
		row.querySelector('[data-admin-product-title]').textContent = product.title;
		row.querySelector('.admin-list__product span').textContent = product.article;
		row.querySelector('img').src = imageUrl(product.image);
		row.querySelectorAll('a').forEach(link => { link.href = `product-form.html?id=${encodeURIComponent(product.id)}`; });
		row.querySelector('[data-admin-product-price]').textContent = money(product.price);
		row.querySelector('[data-admin-product-stock]').textContent = `${product.stock} шт.`;
		row.querySelector('[data-admin-product-status]').textContent = product.publication === 'draft' ? 'Черновик' : 'Опубликован';
		row.cells[1].textContent = categories[product.category];
	});
	const orderState = readState('orders');
	if (!productList) rows.forEach(row => {
		const order = orders.find(item => item.id === Number(row.dataset.adminOrder));
		row.querySelector('[data-order-row-status]').textContent = statuses[orderState[order.id]?.status] || order.statusLabel;
	});
	const render = () => {
		const query = root.querySelector('input[type="search"]').value.trim().toLocaleLowerCase('ru');
		let count = 0;
		rows.forEach(row => {
			let shown;
			if (productList) {
				const product = products.find(item => item.id === row.dataset.adminProduct);
				const category = root.querySelector('#admin-product-category').value;
				const publication = root.querySelector('#admin-product-publication').value;
				shown = `${product.title} ${product.article}`.toLocaleLowerCase('ru').includes(query) && (!category || product.category === category) && (!publication || (product.publication || 'published') === publication);
			} else {
				const order = orders.find(item => item.id === Number(row.dataset.adminOrder));
				const status = root.querySelector('#admin-order-status').value;
				shown = `${order.id} ${order.customer}`.toLocaleLowerCase('ru').includes(query) && (!status || (orderState[order.id]?.status || order.status) === status);
			}
			row.hidden = !shown; if (shown) count++;
		});
		root.querySelector('[data-admin-count]').textContent = `Найдено: ${count}`;
		root.querySelector('[data-admin-empty]').hidden = count > 0;
	};
	root.querySelector('input[type="search"]').addEventListener('input', render);
	root.querySelectorAll('select').forEach(select => select.addEventListener('change', render));
	root.querySelector('[data-admin-reset]').addEventListener('click', () => {
		root.querySelector('input[type="search"]').value = '';
		root.querySelectorAll('select').forEach(select => { select.value = ''; });
		render();
	});
	render();
}
