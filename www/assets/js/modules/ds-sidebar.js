/** Enhance the usable no-JS sidebar with a mobile disclosure and scroll spy. */
export function initDsSidebar() {
	const sidebar = document.querySelector('[data-ds-sidebar]');
	if (!sidebar) return;
	const toggle = sidebar.querySelector('[data-ds-toggle]');
	const links = [...sidebar.querySelectorAll('[data-ds-anchor]')];
	const sections = links.map(link => document.getElementById(link.hash.slice(1))).filter(Boolean);
	sidebar.classList.add('ds-sidebar--collapsible');
	const setExpanded = expanded => {
		sidebar.classList.toggle('ds-sidebar--expanded', expanded);
		toggle.setAttribute('aria-expanded', String(expanded));
	};
	setExpanded(false);
	toggle.addEventListener('click', () => setExpanded(toggle.getAttribute('aria-expanded') !== 'true'));
	links.forEach(link => link.addEventListener('click', () => setExpanded(false)));
	sidebar.addEventListener('keydown', event => {
		if (event.key !== 'Escape') return;
		setExpanded(false);
		toggle.focus();
	});
	const mark = id => {
		links.forEach(link => {
			const active = link.hash === `#${id}`;
			link.classList.toggle('ds-sidebar__link--active', active);
			if (active) link.setAttribute('aria-current', 'true');
			else link.removeAttribute('aria-current');
		});
	};
	const visible = new Set();
	const observer = new IntersectionObserver(entries => {
		entries.forEach(entry => {
			if (entry.isIntersecting) visible.add(entry.target);
			else visible.delete(entry.target);
		});
		const current = sections.find(section => visible.has(section));
		if (current) mark(current.id);
	}, { rootMargin: '-100px 0px -45% 0px', threshold: 0 });
	sections.forEach(section => observer.observe(section));
	if (sections.length) mark(location.hash.slice(1) || sections[0].id);
}
