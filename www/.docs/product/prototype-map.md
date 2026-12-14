# Карта прототипов NORDSHIFT

## Страницы дизайн-системы

| Страница | Назначение | Секции | Источник |
|---|---|---|---|
| `prototypes/ui/ui.html` | Визуальные токены и точные значения | colors, typography, spacing, borderRadius, shadows, transitions | `variables.json` |
| `prototypes/ui/general.html` | Универсальные элементы и интерактивные примеры | typography, buttons, form-elements, special-inputs, badges-chips, icons, divider, avatar, tooltip, modal, notification, pagination, breadcrumbs, tabs, accordion, skeleton, auth-forms | `common-elements.json` |
| `prototypes/ui/app-components.html` | Предметные блоки магазина, все варианты и состояния | 35 секций из таблицы ниже | `app-components.json` |

Общая оболочка: `.ds-layout`, `.ds-sidebar`, `.ds-intro`, `.ds-section`.
Слева две вертикальные группы ссылок: страницы и разделы текущей страницы.
Текущая страница имеет `aria-current="page"`, текущий раздел — `aria-current="true"`.
Основной пример компонента открыт, дополнительные варианты и состояния раскрываются
через `details`. Все части помечены `data-part`; разделы следуют порядку JSON.
В секциях `#product-card`, `#product-collection` и `#catalog-toolbar` есть
три раскладки (`layouts`): плитка, список и компактная таблица. Основной пример
содержит рабочий переключатель; список и таблица доступны также отдельными
раскрываемыми примерами. Результаты — семантический список `ul` с `article`,
компактная таблица здесь означает внешний вид строк, а не таблицу характеристик.
Карточка: `.product-card__media`, `__body`, `__purchase`, `__actions`;
оболочка `.product-collection`, переключатель `.catalog-toolbar__view-mode`.
В начале `#product-card` — `.product-card-preview` с обычной и hover-карточкой
по новым референсам. Части: `__media-indicators`, `__financing`, `__purchase-controls`,
`__details-link`. Hover/фокус раскрывают две кнопки; на телефоне кнопки видны
постоянно. Галерейные индикаторы и блок кредита — структурная демонстрация.

Витрина UI подключает `../../assets/css/main.css` и `../../assets/js/main.js`
по сценарию `/design-system-init`. `prototypes/assets/` предназначена для отдельных
прототипов страниц, которые будут созданы следующим workflow.
Отдельных прототипов главной, каталога, товара, корзины и кабинета пока нет;
шаблоны страниц по витрине компонентов автоматически не создавались.

## Компоненты приложения

Все строки относятся к `prototypes/ui/app-components.html`.
В колонке «Якорь» указан переход из левого сайдбара.

| Ключ JSON | Якорь | BEM-блок | Назначение |
|---|---|---|---|
| `site_header` | `site-header` | `store-header` | Шапка магазина |
| `catalog_menu` | `catalog-menu` | `catalog-menu` | Меню каталога |
| `storefront_hero` | `storefront-hero` | `storefront-hero` | Первый промоблок |
| `category_tile` | `category-tile` | `category-tile` | Плитка категории |
| `product_card` | `product-card` | `product-card` | Карточка товара |
| `product_collection` | `product-collection` | `product-collection` | Товарная подборка |
| `promotion_banner` | `promotion-banner` | `promotion-banner` | Промобаннер |
| `benefits_strip` | `benefits-strip` | `benefits-strip` | Преимущества сервиса |
| `review_card` | `review-card` | `review-card` | Карточка отзыва |
| `newsletter_form` | `newsletter-form` | `newsletter-form` | Подписка |
| `site_footer` | `site-footer` | `store-footer` | Футер магазина |
| `brand_card` | `brand-card` | `brand-card` | Карточка бренда |
| `search_panel` | `search-panel` | `search-panel` | Поисковая панель |
| `catalog_filters` | `catalog-filters` | `catalog-filters` | Фильтры каталога |
| `catalog_toolbar` | `catalog-toolbar` | `catalog-toolbar` | Панель каталога |
| `garage_selector` | `garage-selector` | `garage-selector` | Выбор техники |
| `product_gallery` | `product-gallery` | `product-gallery` | Галерея товара |
| `product_purchase_panel` | `product-purchase-panel` | `product-purchase-panel` | Панель покупки |
| `specification_table` | `specification-table` | `specification-table` | Характеристики |
| `equipment_selector` | `equipment-selector` | `equipment-selector` | Выбор экипировки |
| `compatibility_panel` | `compatibility-panel` | `compatibility-panel` | Совместимость |
| `used_snowmobile_report` | `used-snowmobile-report` | `used-snowmobile-report` | Отчёт о технике с пробегом |
| `cart_item` | `cart-item` | `cart-item` | Товар в корзине |
| `cart_summary` | `cart-summary` | `cart-summary` | Итоги корзины |
| `checkout_form` | `checkout-form` | `checkout-form` | Оформление заказа |
| `order_card` | `order-card` | `order-card` | Карточка заказа |
| `order_timeline` | `order-timeline` | `order-timeline` | История заказа |
| `comparison_table` | `comparison-table` | `comparison-table` | Сравнение товаров |
| `saved_search` | `saved-search` | `saved-search` | Сохранённый поиск |
| `starter_kit` | `starter-kit` | `starter-kit` | Комплект для старта |
| `expert_request` | `expert-request` | `expert-request` | Помощь в выборе |
| `account_profile` | `account-profile` | `account-profile` | Профиль покупателя |
| `product_review_form` | `product-review-form` | `product-review-form` | Форма отзыва |
| `admin_product_editor` | `admin-product-editor` | `admin-product-editor` | Редактор товара |
| `admin_order_panel` | `admin-order-panel` | `admin-order-panel` | Обработка заказа |

## Общие блоки и модули

Во всех примерах `site_header` верхняя `.store-header__service-row` содержит
`.header-location` с `data-part="location"`: SVG-метка и подчёркнутый
«Екатеринбург». Это текстовое отображение города без селектора и геолокации.
Тот же блок подключён в `templates/partials/header.tpl` текущего приложения.

Кнопки `.btn`; поля `.input`, `.field`, `.special-input`; карточка `.card`;
метки `.badge`, `.chip`; таблица `.table` в `.table-scroll`;
навигация `.nav`, `.pagination`; окна `.modal`; сообщения `.alert`, `.toast`;
переключатели `.tabs`, `.accordion`; `.avatar`, `.tooltip`, `.divider`, `.skeleton`.
Примеры токенов: `.token`, `.type-sample`. Медиа без исходных файлов:
`.media-placeholder`; подписи состояний: `.component-feedback`.

JS: `catalog-view.js`, `modal.js`, `tabs.js`, `accordion.js`, `ds-sidebar.js`, `ds-theme.js`,
`notify.js`, `ds-controls.js`, `ds-carousel.js`. API и ограничения —
[ui-components.md](../modules/ui-components.md).

## Переходы и будущая реализация

- Ссылки между тремя страницами работают относительными URL.
- Разделы навигации магазина ведут к примерам каталога и фильтров;
  товар — к панели покупки, бренд — к подборке, заказ — к истории заказа,
  совместимость — к форме помощи. Все эти переходы остаются внутри витрины.
- Формы авторизации ведут к секции `#auth-forms`, реальные `/login` и `/admin/`
  витрина не подменяет. Действия не создают заказы, подписки и отзывы.
- Маппинг на будущие `.tpl` определяется при `/prototype-init` и реализации фаз.
  Разметку компонентов брать из этой витрины вместе с CSS и data-атрибутами JS.
