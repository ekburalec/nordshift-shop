/** Manual, responsive carousel. Placeholder videos never start external playback. */
export function initPrototypeVideoReviews() {
	const root = document.querySelector('[data-video-reviews]');
	if (!root) return;
	const track = root.querySelector('[data-video-track]');
	const previous = root.querySelector('[data-video-previous]');
	const next = root.querySelector('[data-video-next]');
	const status = root.querySelector('[data-video-status]');
	const cards = [...track.children];
	const distance = () => cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap);
	const sync = () => {
		previous.disabled = track.scrollLeft < 2;
		next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
		status.textContent = `Обзор ${Math.min(cards.length, Math.round(track.scrollLeft / distance()) + 1)} из ${cards.length}`;
	};
	const move = direction => track.scrollBy({ left: distance() * direction, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
	previous.addEventListener('click', () => move(-1));
	next.addEventListener('click', () => move(1));
	track.addEventListener('scroll', sync, { passive: true });
	track.addEventListener('keydown', event => {
		if (event.target !== track || !['ArrowLeft','ArrowRight'].includes(event.key)) return;
		event.preventDefault(); move(event.key === 'ArrowLeft' ? -1 : 1);
	});
	root.querySelectorAll('[data-video-title]').forEach(button => {
		button.addEventListener('click', () => { document.querySelector('[data-video-dialog-title]').textContent = button.dataset.videoTitle; });
	});
	new ResizeObserver(sync).observe(track);
	sync();
}
