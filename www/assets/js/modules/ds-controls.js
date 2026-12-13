import { notify } from './notify.js';

/** Wire small, local form controls used by the component reference. */
export function initDsControls() {
	const root = document.querySelector('[data-ds-page]');
	if (!root) return;
	root.addEventListener('click', event => {
		const dismiss = event.target.closest('[data-dismiss]');
		if (dismiss) dismiss.closest('[data-dismissible]').hidden = true;
		const remove = event.target.closest('[data-chip-remove]');
		if (remove) remove.closest('[data-chip]').remove();
		const pressed = event.target.closest('[data-press]');
		if (pressed) {
			const group = pressed.closest('[data-options]');
			if (group) group.querySelectorAll('[data-press]').forEach(item => item.setAttribute('aria-pressed', 'false'));
			pressed.setAttribute('aria-pressed', String(pressed.getAttribute('aria-pressed') !== 'true'));
		}
		const counter = event.target.closest('[data-counter-step]');
		if (counter) {
			const input = counter.closest('[data-counter]').querySelector('input');
			input.value = Math.min(Number(input.max || 99), Math.max(Number(input.min || 1), Number(input.value) + Number(counter.dataset.counterStep)));
			input.dispatchEvent(new Event('input', { bubbles: true }));
		}
		const disclosure = event.target.closest('[data-disclose]');
		if (disclosure) {
			const panel = document.getElementById(disclosure.dataset.disclose);
			if (panel) {
				panel.hidden = !panel.hidden;
				disclosure.setAttribute('aria-expanded', String(!panel.hidden));
			}
		}
		const clear = event.target.closest('[data-clear-input]');
		if (clear) {
			const input = document.getElementById(clear.dataset.clearInput)?.querySelector('input');
			if (input) { input.value = ''; input.focus(); }
		}
	});
	root.querySelectorAll('form[data-demo-form]').forEach(form => {
		form.querySelectorAll('[data-demo-enable]').forEach(button => { button.disabled = false; });
		form.addEventListener('submit', event => {
			event.preventDefault();
			if (!form.reportValidity()) return;
			const feedback = form.querySelector('[data-form-feedback]');
			if (feedback) feedback.textContent = 'Демонстрация завершена. Данные никуда не отправлялись.';
			notify('Демонстрация завершена. Данные никуда не отправлялись.', 'success');
		});
	});
	root.querySelectorAll('[data-range-pair]').forEach(pair => {
		const inputs = [...pair.querySelectorAll('input[type="range"]')];
		inputs.forEach((input, index) => input.addEventListener('input', () => {
			if (Number(inputs[0].value) > Number(inputs[1].value)) input.value = inputs[1 - index].value;
			pair.querySelector('output').textContent = `${inputs[0].value}–${inputs[1].value} тыс. ₽`;
		}));
	});
	root.querySelectorAll('[data-tags-input]').forEach(input => input.addEventListener('keydown', event => {
		if (event.key !== 'Enter' || !input.value.trim()) return;
		event.preventDefault();
		const tag = document.createElement('span');
		tag.className = 'chip';
		tag.textContent = input.value.trim();
		input.previousElementSibling.append(tag);
		input.value = '';
	}));
}
