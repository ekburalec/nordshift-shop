/** Display prototype feedback through a single accessible toast region. */
export function initNotify() {
	const triggers = document.querySelectorAll('[data-notify]');
	if (!triggers.length) return;
	triggers.forEach(trigger => trigger.addEventListener('click', () => notify(trigger.dataset.notify, trigger.dataset.notifyType)));
}

/** Render a short-lived status message with an optional link. */
export function notify(message, type = 'info', action) {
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
	const text = document.createElement('span');
	text.textContent = message;
	toast.append(text);
	if (action) {
		toast.classList.add('toast--with-action');
		const link = document.createElement('a');
		link.className = 'toast__action';
		link.href = action.href;
		link.textContent = action.label;
		toast.append(link);
	}
	region.append(toast);

	const dismiss = () => setTimeout(() => toast.remove(), 5000);
	let timer = dismiss();
	if (!action) return;

	const pause = () => clearTimeout(timer);
	const resume = () => {
		pause();
		timer = dismiss();
	};
	toast.addEventListener('pointerenter', pause);
	toast.addEventListener('focusin', pause);
	toast.addEventListener('pointerleave', () => {
		if (!toast.matches(':focus-within')) resume();
	});
	toast.addEventListener('focusout', event => {
		if (!toast.contains(event.relatedTarget) && !toast.matches(':hover')) resume();
	});
}
