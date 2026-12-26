export function initTestDrive() {
	const root = document.querySelector('[data-test-drive]');
	if (!root) return;

	const feedback = root.querySelector('[data-drive-feedback]');
	feedback?.focus();

	const form = root.querySelector('form');
	if (!form) return;

	const panels = [...form.querySelectorAll('[data-drive-panel]')];
	const progress = [...root.querySelectorAll('[data-drive-progress]')];
	let step = 0;

	function showStep(next, focus = true) {
		step = next;
		panels.forEach((panel, index) => {
			panel.hidden = index !== step;
			panel.disabled = index !== step;
		});
		progress.forEach((item, index) => {
			item.classList.toggle('test-drive__step--complete', index <= step);
			if (index === step) item.setAttribute('aria-current', 'step');
			else item.removeAttribute('aria-current');
		});
		if (focus) panels[step].querySelector('[data-drive-step-focus]').focus();
	}

	const back = form.querySelector('[data-drive-back]');
	back.addEventListener('click', () => showStep(0));
	form.addEventListener('submit', event => {
		if (step === 0) {
			event.preventDefault();
			showStep(1);
			return;
		}
		panels[0].disabled = false;
	});
	window.addEventListener('pageshow', () => { panels[0].disabled = step === 1; });

	progress[0].parentElement.hidden = false;
	form.querySelector('[data-drive-controls]').hidden = false;
	back.hidden = false;
	showStep(Number(form.dataset.driveInitialStep), false);
}
