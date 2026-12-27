/** Select tabs with pointer or the standard arrow, Home and End keys. */
export function initTabs() {
	const groups = document.querySelectorAll('[data-tabs]');
	if (!groups.length) return;
	groups.forEach(group => {
		const tabs = [...group.querySelectorAll('[role="tab"]')];
		const panels = [...group.querySelectorAll('[role="tabpanel"]')];
		const tabList = group.querySelector('[role="tablist"]');
		const activate = selected => {
			tabs.forEach(tab => {
				const active = tab === selected;
				tab.setAttribute('aria-selected', String(active));
				tab.tabIndex = active ? 0 : -1;
				tab.classList.toggle('tabs__tab--active', active);
			});
			panels.forEach(panel => { panel.hidden = panel.id !== selected.getAttribute('aria-controls'); });
		};
		tabs.forEach((tab, index) => {
			tab.addEventListener('click', () => activate(tab));
			tab.addEventListener('keydown', event => {
				let next;
				if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
				if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
				if (event.key === 'Home') next = 0;
				if (event.key === 'End') next = tabs.length - 1;
				if (next === undefined) return;
				event.preventDefault();
				activate(tabs[next]);
				tabs[next].focus();
			});
		});

		if (tabList?.hidden) {
			const selected = tabs.find(tab => tab.getAttribute('aria-selected') === 'true');
			if (!selected) return;
			activate(selected);
			tabList.hidden = false;
		}
	});
}
