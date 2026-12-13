/** Manual promotional slides; the playback control never starts unrequested motion. */
export function initDsCarousel() {
	const carousels = document.querySelectorAll('[data-carousel]');
	if (!carousels.length) return;
	carousels.forEach(carousel => {
		const slides = [...carousel.querySelectorAll('[data-slide]')];
		const indicators = [...carousel.querySelectorAll('[data-slide-to]')];
		const playback = carousel.querySelector('[data-playback]');
		let index = slides.findIndex(slide => !slide.hidden);
		let timer;
		const show = selected => {
			index = (selected + slides.length) % slides.length;
			slides.forEach((slide, position) => { slide.hidden = position !== index; });
			indicators.forEach((button, position) => button.setAttribute('aria-pressed', String(position === index)));
		};
		const stop = () => {
			clearInterval(timer);
			timer = undefined;
			if (playback) { playback.textContent = 'Включить смену'; playback.setAttribute('aria-pressed', 'false'); }
		};
		carousel.querySelectorAll('[data-slide-step]').forEach(button => button.addEventListener('click', () => {
			stop();
			show(index + Number(button.dataset.slideStep));
		}));
		indicators.forEach(button => button.addEventListener('click', () => { stop(); show(Number(button.dataset.slideTo)); }));
		if (playback) playback.addEventListener('click', () => {
			if (timer) { stop(); return; }
			timer = setInterval(() => show(index + 1), 6000);
			playback.textContent = 'Остановить смену';
			playback.setAttribute('aria-pressed', 'true');
		});
		carousel.addEventListener('pointerenter', stop);
		carousel.addEventListener('focusin', event => { if (event.target !== playback) stop(); });
		document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
		show(Math.max(0, index));
	});
}
