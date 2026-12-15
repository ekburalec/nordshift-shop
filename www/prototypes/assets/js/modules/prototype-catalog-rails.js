const SCROLL_INTERVAL = 5000;

/** Advance and measure each catalog rail independently. */
export function initPrototypeCatalogRails() {
	document.querySelectorAll('[data-catalog-rail]').forEach(initRail);
}

function initRail(rail) {
	const viewport = rail.querySelector('[data-rail-viewport]');
	const list = rail.querySelector('ul');
	const track = rail.querySelector('[data-rail-track]');
	const thumb = track?.firstElementChild;
	if (!viewport || !list || !thumb || !list.firstElementChild) return;

	const items = [...list.children];
	const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
	const scrollLimit = () => viewport.scrollWidth - viewport.clientWidth;
	const updateIndicator = () => {
		const visibleWidth = viewport.clientWidth;
		if (!visibleWidth) return;
		const width = visibleWidth / viewport.scrollWidth;
		const position = Math.min(Math.max(viewport.scrollLeft, 0), scrollLimit());
		thumb.style.width = `${width * 100}%`;
		thumb.style.transform = `translateX(${position / visibleWidth * 100}%)`;
	};

	rail.classList.add('catalog-rail--enhanced');
	track.hidden = false;
	viewport.addEventListener('scroll', updateIndicator, { passive: true });

	const observer = new ResizeObserver(updateIndicator);
	observer.observe(viewport);
	observer.observe(list);

	window.setInterval(() => {
		if (document.hidden || reducedMotion.matches || rail.matches(':hover, :focus-within')) return;
		const end = scrollLimit();
		if (end <= 0) return;

		const current = viewport.scrollLeft;
		const start = items[0].offsetLeft;
		const next = items.find(item => item.offsetLeft - start > current + 1);
		const left = current >= end - 1 ? 0 : Math.min(next ? next.offsetLeft - start : end, end);
		viewport.scrollTo({ left, behavior: 'smooth' });
	}, SCROLL_INTERVAL);
}
