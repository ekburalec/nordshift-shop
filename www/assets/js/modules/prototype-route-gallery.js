/** Let visitors browse winter routes without moving the hero text or CTA. */
export function initPrototypeRouteGallery() {
	const gallery = document.querySelector('[data-route-gallery]');
	if (!gallery) return;

	const track = gallery.querySelector('[data-route-track]');
	const controls = gallery.querySelector('[data-route-controls]');
	const steps = [...gallery.querySelectorAll('[data-route-step]')];
	const status = gallery.querySelector('[data-route-status]');
	const last = steps.length - 1;
	let current = 0;

	const sync = () => {
		current = Math.min(last, Math.max(0, Math.round(track.scrollLeft / track.clientWidth)));
		steps.forEach((step, index) => step.setAttribute('aria-current', String(index === current)));

		const label = steps[current].getAttribute('aria-label');
		const announcement = `${label}, кадр ${current + 1} из ${steps.length}`;
		if (status.textContent !== announcement) status.textContent = announcement;
	};

	const select = index => {
		if (index < 0 || index > last) return;
		track.scrollLeft = track.clientWidth * index;
		sync();
	};

	steps.forEach((step, index) => step.addEventListener('click', () => select(index)));
	track.addEventListener('scroll', sync, { passive: true });
	gallery.addEventListener('keydown', event => {
		if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
		event.preventDefault();
		select(current + (event.key === 'ArrowLeft' ? -1 : 1));
	});

	controls.hidden = false;
	sync();
}
