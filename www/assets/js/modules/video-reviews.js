/** Лента видеообзоров и просмотр по требованию. */
export function initVideoReviews() {
	const root = document.querySelector('[data-video-reviews]');
	if (!root) return;

	initVideoCarousel(root);
	initVideoDialog(root);
}

function initVideoCarousel(root) {
	const track = root.querySelector('[data-video-track]');
	const controls = root.querySelector('[data-video-controls]');
	const previous = root.querySelector('[data-video-previous]');
	const next = root.querySelector('[data-video-next]');
	const status = root.querySelector('[data-video-status]');
	const firstCard = track?.firstElementChild;
	if (!firstCard || !controls || !previous || !next || !status) return;

	const distance = () => firstCard.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap);
	const sync = () => {
		const atStart = track.scrollLeft < 2;
		const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
		const fits = atStart && atEnd;
		track.tabIndex = fits ? -1 : 0;
		if ((atStart && document.activeElement === previous) || (atEnd && document.activeElement === next)) {
			track.focus({ preventScroll: true });
		}
		previous.disabled = atStart;
		next.disabled = atEnd;
		const count = track.childElementCount;
		const index = Math.min(count, Math.round(track.scrollLeft / distance()) + 1);
		const message = `Карточка ${index} из ${count}`;
		if (status.textContent !== message) status.textContent = message;
	};
	const move = direction => track.scrollBy({
		left: distance() * direction,
		behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
	});

	previous.addEventListener('click', () => move(-1));
	next.addEventListener('click', () => move(1));
	track.addEventListener('scroll', sync, { passive: true });
	track.addEventListener('keydown', event => {
		if (event.target !== track || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
		event.preventDefault();
		move(event.key === 'ArrowLeft' ? -1 : 1);
	});
	new ResizeObserver(sync).observe(track);
	sync();
	controls.hidden = false;
}

function initVideoDialog(root) {
	const dialog = document.getElementById('video-review-dialog');
	const title = dialog?.querySelector('[data-video-dialog-title]');
	const preview = dialog?.querySelector('[data-video-dialog-preview]');
	const cover = dialog?.querySelector('[data-video-dialog-cover]');
	const player = dialog?.querySelector('[data-video-player]');
	const original = dialog?.querySelector('[data-video-original]');
	if (!(dialog instanceof HTMLDialogElement) || !title || !preview || !cover || !player || !original) return;

	let trigger;
	root.addEventListener('click', event => {
		const watch = event.target.closest('[data-video-title]');
		if (!watch || event.defaultPrevented || event.button !== 0
			|| event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

		event.preventDefault();
		trigger = watch;
		title.textContent = watch.dataset.videoTitle;
		const isPreview = watch instanceof HTMLButtonElement;
		preview.hidden = !isPreview;
		original.hidden = isPreview;
		if (isPreview) {
			cover.src = watch.dataset.videoCover;
		} else {
			original.href = watch.href;
		}
		player.hidden = !watch.dataset.videoEmbed;
		if (!player.hidden) {
			const iframe = document.createElement('iframe');
			iframe.title = watch.dataset.videoTitle;
			iframe.src = watch.dataset.videoEmbed;
			iframe.allowFullscreen = true;
			player.replaceChildren(iframe);
		}
		dialog.showModal();
	});

	dialog.addEventListener('close', () => {
		player.replaceChildren();
		player.hidden = true;
		trigger?.focus({ preventScroll: true });
	});
}
