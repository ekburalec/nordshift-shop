/** Keep the selected radio in the disclosure summary and support closing the list. */
export function initSortDropdown() {
	document.querySelectorAll('[data-sort-dropdown]').forEach(dropdown => {
		const trigger = dropdown.querySelector('summary');
		const form = dropdown.closest('[data-sort-form]');
		const value = dropdown.querySelector('[data-sort-value]');
		const selected = () => dropdown.querySelector('input:checked');
		const update = () => { value.textContent = selected().nextElementSibling.textContent; };
		const close = (restoreFocus = false) => {
			dropdown.open = false;
			if (restoreFocus) trigger.focus();
		};
		update();
		dropdown.addEventListener('change', () => {
			update();
			form?.requestSubmit();
		});
		dropdown.addEventListener('click', event => {
			if (event.target.matches('input[type="radio"]') && event.detail > 0) close(true);
		});
		dropdown.addEventListener('keydown', event => {
			if (event.key === 'Escape' && dropdown.open) {
				event.preventDefault();
				close(true);
			}
			if (event.key === 'Enter' && event.target.matches('input[type="radio"]')) {
				event.preventDefault();
				close(true);
			}
		});
		document.addEventListener('click', event => {
			if (dropdown.open && !dropdown.contains(event.target)) close();
		});
		dropdown.addEventListener('focusout', event => {
			if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) close();
		});
	});
}
