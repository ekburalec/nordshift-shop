/** Switch existing product cards between grid, list and compact table layouts. */
export function initCatalogView() {
	const catalogs = document.querySelectorAll('[data-product-view]');
	if (!catalogs.length) return;
	catalogs.forEach(catalog => {
		const buttons = [...catalog.querySelectorAll('[data-catalog-layout]')];
		const cards = [...catalog.querySelectorAll('[data-product-card]')];
		const feedback = catalog.querySelector('[data-view-feedback]');
		if (!buttons.length || !cards.length) return;
		const layouts = ['grid', 'list', 'table'];
		const labels = { grid: 'Плитка', list: 'Список', table: 'Таблица' };
		const select = layout => {
			if (!layouts.includes(layout)) return;
			catalog.dataset.productView = layout;
			layouts.forEach(mode => {
				catalog.classList.toggle(`product-collection--${mode}`, layout === mode);
				cards.forEach(card => card.classList.toggle(`product-card--${mode}`, layout === mode));
			});
			buttons.forEach(button => {
				const selected = button.dataset.catalogLayout === layout;
				button.setAttribute('aria-pressed', String(selected));
				button.classList.toggle('catalog-toolbar__view-button--active', selected);
			});
			if (feedback) feedback.textContent = `Отображение товаров: ${labels[layout].toLowerCase()}`;
			catalog.dispatchEvent(new Event('catalog:layout-change'));
		};
		buttons.forEach(button => {
			button.disabled = false;
			button.addEventListener('click', () => select(button.dataset.catalogLayout));
		});
		select(catalog.dataset.productView || 'grid');
	});
}
