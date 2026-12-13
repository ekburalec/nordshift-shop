/** Keep one disclosure open in single mode; multiple mode is independent. */
export function initAccordion() {
	const groups = document.querySelectorAll('[data-accordion]');
	if (!groups.length) return;
	groups.forEach(group => {
		const triggers = [...group.querySelectorAll('[data-accordion-trigger]')];
		triggers.forEach(trigger => {
			trigger.addEventListener('click', () => {
				const expanded = trigger.getAttribute('aria-expanded') !== 'true';
				if (group.dataset.accordion === 'single') triggers.forEach(item => setExpanded(item, false));
				setExpanded(trigger, expanded);
			});
		});
	});
}

/** Synchronize disclosure visibility with its accessible control. */
function setExpanded(trigger, expanded) {
	const panel = document.getElementById(trigger.getAttribute('aria-controls'));
	if (!panel) return;
	trigger.setAttribute('aria-expanded', String(expanded));
	panel.hidden = !expanded;
}
