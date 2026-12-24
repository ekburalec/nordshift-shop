import { orders } from './prototype-orders.js';
import { getProducts, readState, writeState, money } from './prototype-state.js';

const statusLabels = { new: 'Новый', processing: 'В обработке', shipped: 'Передан в доставку', completed: 'Завершён', cancelled: 'Отменён' };

/** Fixture order contents and a locally persisted status history. */
export function initPrototypeOrder() {
	const root = document.querySelector('[data-order-page]');
	if (!root) return;
	const id = Number(new URLSearchParams(location.search).get('id') || 1042);
	const order = orders.find(item => item.id === id);
	if (!order) { root.textContent = 'Заказ не найден. Вернитесь к списку заказов.'; return; }
	const state = readState('orders');
	let saved = state[id] || { status: order.status, history: [{ date: order.date, label: order.statusLabel, comment: '' }] };
	if (!statusLabels[saved.status] || !Array.isArray(saved.history)) saved = { status: order.status, history: [{ date: order.date, label: order.statusLabel, comment: '' }] };
	const contents = { 1042: ['helmet', 'belt'], 1041: ['suit'], 1040: ['boots'], 1039: ['belt'] }[id];
	// Order values are snapshots, independent of later catalog edits.
	const amounts = { helmet: 24900, belt: 8900, suit: 42900, boots: 18900 };
	const products = getProducts();
	const tbody = root.querySelector('[data-order-items]'); tbody.replaceChildren();
	contents.forEach(productId => {
		const product = products.find(item => item.id === productId);
		const row = document.createElement('tr');
		[product.title + (productId === 'helmet' ? ' / размер M' : ''), '1', money(amounts[productId])].forEach(value => { const cell = document.createElement('td'); cell.textContent = value; row.append(cell); });
		tbody.append(row);
	});
	document.title = `Заказ № ${id} — NORDSHIFT`;
	document.querySelector('h1').textContent = `Заказ № ${id}`;
	root.querySelector('[data-order-number]').textContent = `№ ${id}`;
	root.querySelector('[data-order-caption]').textContent = `Заказ № ${id} · демоданные`;
	root.querySelector('[data-order-total]').textContent = money(order.total);
	root.querySelector('[data-order-customer]').textContent = order.customer;
	root.querySelector('[data-order-payment]').textContent = order.payment;
	const select = root.querySelector('#order-status');
	const render = () => {
		root.querySelector('[data-order-current]').textContent = statusLabels[saved.status]; select.value = saved.status;
		const timeline = root.querySelector('[data-order-timeline]'); timeline.replaceChildren();
		saved.history.forEach(event => { const item = document.createElement('li'); item.textContent = `${event.date} — ${event.label}${event.comment ? `. ${event.comment}` : ''}`; timeline.append(item); });
	};
	root.querySelector('[data-order-status-form]').addEventListener('submit', async event => {
		event.preventDefault();
		const feedback = root.querySelector('[data-order-feedback]');
		if (select.value === saved.status) { feedback.textContent = 'Выберите другой статус.'; return; }
		const submit = event.currentTarget.querySelector('[type="submit"]'); submit.disabled = true; submit.setAttribute('aria-busy', 'true');
		const status = select.value;
		const comment = root.querySelector('#status-comment').value.trim();
		await new Promise(resolve => setTimeout(resolve, 350));
		const date = new Intl.DateTimeFormat('ru-RU', { dateStyle: 'short', timeStyle: 'short', timeZone: 'Asia/Yekaterinburg' }).format(new Date());
		saved = { status, history: [...saved.history, { date, label: statusLabels[status], comment }] };
		const state = readState('orders'); state[id] = saved; writeState('orders', state);
		root.querySelector('#status-comment').value = ''; render();
		feedback.textContent = 'Статус сохранён в этом браузере.';
		submit.disabled = false; submit.removeAttribute('aria-busy');
	});
	render();
}
