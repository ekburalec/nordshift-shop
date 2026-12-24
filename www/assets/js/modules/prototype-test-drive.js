/** Two sequential booking steps. Contacts stay in the form and are never sent. */
export function initPrototypeTestDrive() {
	const root = document.querySelector('[data-test-drive]');
	if (!root) return;
	const form = root.querySelector('form');
	const panels = [...form.querySelectorAll('[data-drive-panel]')];
	const progress = [...root.querySelectorAll('[data-drive-progress]')];
	const date = form.elements.namedItem('drive-date');
	const parts = new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Yekaterinburg', year: 'numeric', month: '2-digit', day: '2-digit' }).formatToParts(new Date());
	date.min = ['year', 'month', 'day'].map(type => parts.find(part => part.type === type).value).join('-');
	let step = 0;
	const show = next => {
		step = next;
		panels.forEach((panel,index) => { panel.hidden = index !== step; panel.disabled = index !== step; });
		progress.forEach((item,index) => {
			item.classList.toggle('test-drive__step--complete', index <= step);
			if (index === step) item.setAttribute('aria-current','step');
			else item.removeAttribute('aria-current');
		});
		panels[step].querySelector('[data-drive-step-focus]').focus();
	};
	form.querySelector('[data-drive-back]').addEventListener('click', () => show(0));
	form.querySelectorAll('input[type="text"]').forEach(input => {
		input.addEventListener('input', () => input.setCustomValidity(''));
	});
	form.addEventListener('submit', event => {
		event.preventDefault();
		panels[step].querySelectorAll('input[type="text"]').forEach(input => {
			input.setCustomValidity(input.value.trim() ? '' : 'Заполните поле.');
		});
		if (!form.reportValidity()) return;
		if (step === 0) { show(1); return; }
		form.hidden = true;
		form.reset();
		root.querySelector('[data-drive-feedback]').textContent = 'Демонстрация записи завершена. Заявка не отправлена, контактные данные не сохранены.';
		root.querySelector('[data-drive-restart]').hidden = false;
		root.querySelector('[data-drive-feedback]').focus();
	});
	root.querySelector('[data-drive-restart]').addEventListener('click', event => {
		form.hidden = false;
		root.querySelector('[data-drive-feedback]').textContent = '';
		event.currentTarget.hidden = true;
		show(0);
	});
}
