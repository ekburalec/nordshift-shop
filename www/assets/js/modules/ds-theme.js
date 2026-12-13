/** Restore and announce the design-system theme without changing public templates. */
export function initDsTheme() {
	const toggle = document.querySelector('[data-ds-theme]');
	if (!toggle) return;
	try {
		document.documentElement.classList.toggle('dark-mode', localStorage.getItem('theme') === 'dark');
	} catch {
		// Storage can be unavailable; the in-memory switch still works.
	}
	const synchronize = () => {
		const dark = document.documentElement.classList.contains('dark-mode');
		toggle.setAttribute('aria-pressed', String(dark));
		toggle.textContent = dark ? 'Светлая тема' : 'Тёмная тема';
	};
	toggle.addEventListener('click', () => {
		const dark = document.documentElement.classList.toggle('dark-mode');
		try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch { /* Optional persistence. */ }
		synchronize();
	});
	synchronize();
}
