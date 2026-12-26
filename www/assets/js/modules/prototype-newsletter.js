/** Keep the All checkbox and individual newsletter topics in sync. */
export function initPrototypeNewsletter() {
	const form = document.querySelector('[data-newsletter]');
	if (!form) return;
	const all = form.querySelector('[data-newsletter-all]');
	const allControl = form.querySelector('[data-newsletter-all-control]');
	const topics = [...form.querySelectorAll('[data-newsletter-topic]')];
	if (!all || !topics.length) return;
	if (allControl) allControl.hidden = false;
	const sync = () => {
		const count = topics.filter(topic => topic.checked).length;
		all.checked = count === topics.length;
		all.indeterminate = count > 0 && count < topics.length;
		topics[0].setCustomValidity(count ? '' : 'Выберите хотя бы одну тему рассылки.');
	};
	all.addEventListener('change', () => { topics.forEach(topic => { topic.checked = all.checked; }); sync(); });
	topics.forEach(topic => topic.addEventListener('change', sync));
	form.addEventListener('reset', () => queueMicrotask(sync));
	sync();
}
