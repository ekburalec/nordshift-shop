/** Display prototype feedback through a single accessible toast region. */
export function initNotify() {
	const triggers = document.querySelectorAll('[data-notify]');
	if (!triggers.length) return;
	triggers.forEach(trigger => trigger.addEventListener('click', () => notify(trigger.dataset.notify, trigger.dataset.notifyType)));
}

/** Render a short-lived status message using text nodes only. */
export function notify(message, type = 'info') {
	let region = document.querySelector('[data-toast-region]');
	if (!region) {
		region = document.createElement('div');
		region.className = 'toast__region';
		region.dataset.toastRegion = '';
		region.setAttribute('aria-live', 'polite');
		region.setAttribute('aria-atomic', 'false');
		document.body.append(region);
	}
	const toast = document.createElement('div');
	toast.className = `toast toast--${['success', 'warning', 'error', 'info'].includes(type) ? type : 'info'}`;
	toast.textContent = message;
	region.append(toast);
	setTimeout(() => toast.remove(), 5000);
}
