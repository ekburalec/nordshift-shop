export function initCatalogMenu() {
	const menu = document.querySelector('[data-catalog-menu]');
	if (!menu) return;

	document.addEventListener('click', event => {
		if (menu.open && !menu.contains(event.target)) menu.open = false;
	});

	menu.addEventListener('keydown', event => {
		if (event.key !== 'Escape' || !menu.open) return;

		const section = event.target.closest('.catalog-menu__section[open]');
		const disclosure = section || menu;
		disclosure.open = false;
		disclosure.querySelector('summary').focus();
		event.preventDefault();
	});
}
