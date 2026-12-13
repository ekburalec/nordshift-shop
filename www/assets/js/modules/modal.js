/** Native dialogs provide focus trapping, Escape handling and modal isolation. */
export function initModal() {
	const triggers = document.querySelectorAll('[data-modal]');
	if (!triggers.length) return;
	triggers.forEach(trigger => {
		const modal = document.getElementById(trigger.dataset.modal);
		if (!(modal instanceof HTMLDialogElement)) return;
		trigger.addEventListener('click', () => modal.showModal());
	});
	document.querySelectorAll('dialog[data-dialog]').forEach(modal => {
		modal.querySelectorAll('[data-modal-close]').forEach(button => {
			button.addEventListener('click', () => modal.close());
		});
		modal.addEventListener('click', event => {
			if (event.target !== modal) return;
			const bounds = modal.getBoundingClientRect();
			if (event.clientX < bounds.left || event.clientX > bounds.right ||
				event.clientY < bounds.top || event.clientY > bounds.bottom) modal.close();
		});
	});
}
