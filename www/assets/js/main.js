import { initSortDropdown } from './modules/sort-dropdown.js';
import { initFilterPanel } from './modules/filter-panel.js';
import { initVehicleFilter } from './modules/vehicle-filter.js';
/*
Точка входа. Здесь только импорты модулей и их вызов.
Никакой логики в этом файле быть не должно.

Каждый модуль:
— лежит отдельным файлом в modules/;
— экспортирует одну init-функцию;
— сам проверяет, есть ли его элементы на странице, и молча выходит, если нет.
*/

import { initThemeToggle } from './modules/theme-toggle.js';
import { initConfirmSubmit } from './modules/confirm-submit.js';
import { initPasswordToggle } from './modules/password-toggle.js';
import { initCopyLink } from './modules/copy-link.js';
import { initSmtpForm } from './modules/smtp-form.js';
import { initNavCurrent } from './modules/nav-current.js';

import { initCityPicker } from './modules/city-picker.js';
import { initModal } from './modules/modal.js';
import { initTabs } from './modules/tabs.js';
import { initAccordion } from './modules/accordion.js';
import { initDsSidebar } from './modules/ds-sidebar.js';
import { initDsTheme } from './modules/ds-theme.js';
import { initNotify } from './modules/notify.js';
import { initDsControls } from './modules/ds-controls.js';
import { initDsCarousel } from './modules/ds-carousel.js';
import { initCatalogMenu } from './modules/catalog-menu.js';
import { initCatalogView } from './modules/catalog-view.js';
import { initProductEditor } from './modules/product-editor.js';
import { initProductVariantEditor } from './modules/product-variant-editor.js';
import { initPrototypeRouteGallery } from './modules/prototype-route-gallery.js';
import { initPrototypeCatalogRails } from './modules/prototype-catalog-rails.js';
import { initVideoReviews } from './modules/video-reviews.js';
import { initProductCardGallery } from './modules/product-card-gallery.js';
import { initProductGallery } from './modules/product-gallery.js';
import { initProductPurchase } from './modules/product-purchase.js';
import { initCartDrawer } from './modules/cart-drawer.js';
import { initFavorites } from './modules/favorites.js';
import { initProductComparison } from './modules/product-comparison.js';
import { initCheckoutForm } from './modules/checkout-form.js';
import { initTestDrive } from './modules/test-drive.js';
import { initPrototypeNewsletter as initNewsletter } from './modules/prototype-newsletter.js';

document.addEventListener('DOMContentLoaded', () => {
	initSortDropdown();
	initFilterPanel();
	initVehicleFilter();
	initThemeToggle();
	initConfirmSubmit();
	initPasswordToggle();
	initCopyLink();
	initSmtpForm();
	initNavCurrent();
	initModal();
	initCityPicker();
	initTabs();
	initAccordion();
	initDsSidebar();
	initDsTheme();
	initNotify();
	initDsControls();
	initDsCarousel();
	initCatalogMenu();
	initCatalogView();
	initProductEditor();
	initProductVariantEditor();
	initPrototypeRouteGallery();
	initPrototypeCatalogRails();
	initVideoReviews();
	initProductCardGallery();
	initProductGallery();
	initProductPurchase();
	initCartDrawer();
	initFavorites();
	initProductComparison();
	initCheckoutForm();
	initTestDrive();
	initNewsletter();
});
