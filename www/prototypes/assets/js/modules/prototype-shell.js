import { readState, writeState } from './prototype-state.js';

/** Shared theme, navigation disclosures and local-only subscription feedback. */
export function initPrototypeShell() {
	const toggle = document.querySelector('[data-prototype-theme]');
	if (!toggle) return;
	const applyTheme = dark => {
		document.documentElement.classList.toggle('dark-mode', dark);
		toggle.setAttribute('aria-pressed', String(dark));
		toggle.setAttribute('aria-label', dark ? 'Светлая тема' : 'Тёмная тема');
	};
	applyTheme(readState('theme'));
	toggle.dataset.ready = 'true';
	toggle.addEventListener('click', () => {
		const dark = !document.documentElement.classList.contains('dark-mode');
		applyTheme(dark);
		writeState('theme', dark);
	});
	document.querySelectorAll('[data-js-enable]').forEach(button => { button.disabled = false; });
	document.querySelectorAll('[data-catalog-menu]').forEach(menu => {
		document.addEventListener('click', event => { if (!menu.contains(event.target)) menu.open = false; });
		menu.addEventListener('keydown', event => {
			if (event.key === 'Escape') { menu.open = false; menu.querySelector('summary').focus(); }
		});
	});
	document.querySelectorAll('[data-local-form]').forEach(form => {
		form.addEventListener('submit', event => {
			event.preventDefault();
			if (!form.reportValidity()) return;
			form.querySelector('[data-form-feedback]').textContent = form.dataset.localForm;
			form.reset();
		});
	});
}
