# Prototype Map

Прототипы NORDSHIFT — статические HTML/CSS-страницы без бэкенда, расположенные
в папке `prototypes/`. Используются как основа для вёрстки при реализации фаз.
Карта сверена с HTML и CSS 19 декабря 2026 года.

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
содержит рабочий переключатель с иконками; список и таблица доступны также отдельными
раскрываемыми примерами. Результаты — семантический список `ul` с `article`,
компактная таблица здесь означает внешний вид строк, а не таблицу характеристик.
Карточка: `.product-card__media`, `__body`, `__purchase`, `__actions`;
оболочка `.product-collection`, переключатель `.catalog-toolbar__view-mode`.
В начале `#product-card` — `.product-card-preview` с обычной и hover-карточкой
по новым референсам. Части: `__media-indicators`, `__financing`, `__purchase-controls`,
`__details-link`. Hover/фокус раскрывают две кнопки; на телефоне кнопки видны
постоянно. Галерейные индикаторы и блок кредита — структурная демонстрация.

Витрина UI подключает `../../assets/css/main.css` и `../../assets/js/main.js`
по сценарию `/design-system-init`. Прототипы страниц ниже используют собственные
`prototypes/assets/`: снимок нужных UI-компонентов, локальные шрифты, SVG-заглушки
и дополнительные раскладки страниц. Публичные страницы подключают `assets/`,
админские — `../assets/`. Это следует правилу `CLAUDE.md` о размещении ассетов
прототипов. Существующие PHP-страницы и витрина UI продолжают использовать корневые ассеты.

## Контекст прототипов

Созданы 14 декабря 2026 года по согласованному набору из четырёх публичных
и четырёх административных страниц. Один файл товара демонстрирует три типа
ассортимента через `?id=`, один файл корзины — корзину, оформление и результат.
Цены, характеристики, наличие, заказы и связи совместимости — демоданные.
Изображения — локальные условные SVG. Три образца в «Отзывах райдеров»
явно обозначены как демонстрационные.

## Страницы публичной части

### Главная — `prototypes/home.html`

**Назначение:** знакомство с магазином, выбор направления каталога и знакомство с сервисом.

**Содержимое:**

- `.store-header`, `.catalog-menu`, `.header-location` — шапка, выбор города, поиск, каталог.
- `.storefront-hero` — три кадра зимних маршрутов с индикаторами и кнопкой выбора снегохода.
- `.home-page__catalog` — две ленты `.catalog-rail` (13 подборок снегоходов и 8 брендов), шесть плиток `.category-tile` в `.home-page__categories`.
- `.home-page__promotion`, `.home-page__benefits`, `.home-page__reviews` — предложение запчастей, преимущества и демонстрационные отзывы.
- `.video-reviews` — шесть тем видеообзоров и окно просмотра; `.test-drive` — двухэтапная запись на тест-драйв.
- `.home-page__newsletter` — темы, email и согласия; `.store-footer` — подвал.

**Переходы:**

- → `catalog.html?category=snowmobiles` — «Выбрать снегоход», «Снегоходы».
- → `catalog.html?category=snowmobiles&collection=…` — лента подборок (2-тактные, 4-тактные, большие, взрослые, двухместные, детские, длинные, для охоты, для рыбалки, короткие, мини, туристические, утилитарные).
- → `catalog.html?category=snowmobiles&brand=…` — RM, Darex Moto, IRBIS, MotoLand, Stels, BRP, Polaris, Yamaha.
- → `catalog.html?category=equipment` — «Экипировка», «Шлемы», «Комбинезоны», «Ботинки».
- → `catalog.html?category=spare_parts` — «Запчасти», «Аксессуары», «Подобрать запчасти».

### Каталог — `prototypes/catalog.html`

**Назначение:** поиск и фильтрация ассортимента с переключением вида.

**Содержимое:**

- `.storefront-page__breadcrumbs`, `.storefront-page__heading` — хлебные крошки и заголовок.
- `.catalog-page__filters`, `.catalog-page__category-fields`, `.filter-group`, `.filter-range` — параметры категории, диапазоны, выбор техники.
- «Тип двигателя» — бензиновый, дизельный, электрический и гибридный. Все четыре варианта доступны для выбора, включая варианты со счётчиком 0.
- `.catalog-toolbar` — сортировка, счётчик, переключение раскладки.
- На странице до 12 товаров. В плиточной раскладке на широком экране четыре карточки в ряд.
- `.product-collection`, `.product-card` — карточки с изображениями, ценой, количеством, избранным и действиями; сравнение в табличной раскладке.
- `.catalog-page__selection`, `.catalog-page__pagination`, `.catalog-page__empty` — выбранные фильтры, страницы, отсутствие результатов.

**Переходы:**

- → `home.html` — «Главная».
- → `product.html?id=…` — название, изображение или «Подробнее» для 12 демотоваров (summit, viking, polaris, yamaha, helmet, suit, boots, gloves, belt, oil, skids, box).

### Карточка товара — `prototypes/product.html`

**Назначение:** изучение товара, выбор варианта и добавление в корзину.

**Содержимое:**

- `.product-page`, `.product-gallery`, `.product-page__zoom` — изображения и увеличение.
- `.product-purchase-panel`, `.product-page__price`, `.product-page__buy`, `.product-page__actions` — цена, варианты и действия.
- `.tabs`, `.product-page__details`, `.product-page__specs` — вкладки «О товаре», «Характеристики», «Отзывы», «Оплата», «Доставка» и «Гарантия». Состояние и документы показаны во вкладке «О товаре» для б/у техники.
- `.product-page__options`, `.product-page__delivery-map` — варианты оплаты и получения, статичная иллюстрация карты и условия гарантии.
- `.product-page__compatibility` — подбор совместимости.
- `.product-collection`, `.product-card` — сопутствующие товары.

**Переходы:**

- → `home.html` — «Главная», → `catalog.html` — «Перейти в каталог».
- → `product.html?id=helmet|suit|belt|oil` — сопутствующие товары.
- Кнопки открывают окна изображения, таблицы размеров и доставки; добавление обновляет демонстрационную корзину.

### Корзина и оформление — `prototypes/cart.html`

**Назначение:** управление составом покупки и оформление демонстрационного заказа.

**Содержимое:**

- `.cart-page__layout`, `.cart-page__item`, `.cart-page__feedback` — строки с товарами, количество, удаление и возврат.
- `.cart-page__summary`, `.cart-summary`, `.cart-page__total` — суммы.
- `.cart-page__checkout`, `.checkout-form`, `.cart-page__fields`, `.cart-page__address` — контакты с отдельными полями имени и фамилии, получение, адрес, оплата и согласие.
- `.cart-page__empty`, `.cart-page__success` — пустая корзина и результат оформления.
  В рабочем подтверждении этот блок включает состав заказа, контакты,
  оплату, получение, итог и отмену через `<details>` с POST-формой.

**Переходы:**

- → `home.html` — «Главная», → `catalog.html` — возврат в каталог и продолжение покупок.
- → `cart.html?checkout=1` — оформление из боковой корзины; экран оформления и возврат к списку также переключаются кнопками.

### Общие переходы публичных страниц

- → `home.html` — логотип NORDSHIFT.
- → `catalog.html?category=snowmobiles|equipment|spare_parts` — меню «Каталог».
- → `catalog.html?q=…` — поисковая форма.
- → `cart.html` — корзина (при включённом JS открывается боковая панель).
- → `ui/ui.html` — «Дизайн-система», → `admin/products.html` — «Админка».

---

## Страницы админки

### Товары — `prototypes/admin/products.html`

**Назначение:** управление товарным списком.

**Содержимое:**

- `.admin-shell` — сайдбар и рабочая область.
- `.admin-list__toolbar` — поиск и фильтры, добавление товара.
- `.admin-list__table`, `.admin-list__product`, `.table` — список из 12 товаров.
- `.admin-list__empty` — пустая выдача.

**Переходы:**

- → `product-form.html?new=1` — «Добавить товар».
- → `product-form.html?id=…` — название товара или кнопка «Изменить».

### Редактор товара — `prototypes/admin/product-form.html`

**Назначение:** создание и изменение товара, управление публикацией.

**Содержимое:**

- `.admin-shell`, `.admin-editor__body`, `.admin-editor__fields` — основные поля карточки.
- `.admin-editor__category` — предметные поля выбранной категории.
- `.admin-editor__preview` — изображение и предпросмотр.
- `.admin-editor__publication` — статус публикации и сохранение.

**Переходы:**

- → `products.html` — «К списку товаров».
- → `../product.html?id=summit` — «Посмотреть товар» (JS подставляет выбранный ID и параметр preview).

### Заказы — `prototypes/admin/orders.html`

**Назначение:** поиск и просмотр заказов.

**Содержимое:**

- `.admin-shell`, `.admin-list__toolbar` — навигация, поиск и фильтры.
- `.admin-list__table`, `.table` — четыре демонстрационных заказа.
- `.admin-list__empty` — пустая выдача.

**Переходы:**

- → `order.html?id=1042|1041|1040|1039` — номер заказа или «Открыть заказ».

### Заказ — `prototypes/admin/order.html`

**Назначение:** изучение состава заказа и обработка статуса.

**Содержимое:**

- `.admin-shell`, `.order-page__section`, `.table` — состав заказа.
- `.order-page__facts` — покупатель и получение.
- `.order-page__timeline` — история статусов.
- `.order-page__status` — выбор статуса и комментарий.

**Переходы:**

- → `orders.html` — «К списку заказов».
- Сохранение статуса обновляет локальную историю.

### Общие переходы админки

- → `products.html` — «Товары» и логотип управления магазином.
- → `orders.html` — «Заказы».
- → `../home.html` — «В магазин», «Витрина магазина».
- → `../ui/ui.html` — «Дизайн-система».

---

Общая служебная полоса `.prototype-bar` обозначает демоданные, открывает
витрину UI, магазин или админку и переключает тему. В публичной оболочке
каталог раскрывается через `details`; поиск ведёт в реальный HTML-прототип
каталога. Избранное, доставка и пояснение согласия открываются в `dialog`.
На главной, в каталоге, на странице товара и в корзине кнопка доставки
находится в верхней строке шапки, а разделы магазина доступны в меню «Каталог».
В каталоге, карточке товара и корзине пункты `.storefront-page__breadcrumbs`
разделены стрелками вправо.

### Состояния и сценарии

- Каталог: 12 исходных демотоваров, 6 на странице, поиск по названию, бренду,
  артикулу/OEM, выпадающая сортировка с четырьмя радиокнопками и подписью в одной строке, общие и предметные фильтры, пустая выдача,
  сохранение параметров поиска. Мобильные фильтры изначально закрыты при включённом JS.
  Слева длинный фильтр по видеореференсу: цена, классификация, бренд, страна, тип двигателя, объём, мощность (л.с. и Вт), подача топлива, тактность, КПП, цвет, возраст водителя, габариты, места, ширина гусеницы и тип техники. Также доступны состояние и год; охлаждение, ПСМ и пробег вынесены в «Дополнительные параметры». Чекбоксы имеют поиск, прокрутку и счётчики, числовые диапазоны — два ползунка и поля. В общем каталоге панель техники видна по умолчанию, выбор технического значения отбирает подходящие снегоходы. У экипировки и запчастей собственные параметры. Раздел выбирается через навигацию каталога, в боковом фильтре отдельного поля «Раздел» нет. Состав и оформление длинной панели согласованы пользователем 19 декабря 2026 года. Технические характеристики четырёх снегоходов — условные демоданные в filterAttributes.
- Три вида выдачи используют одни DOM-карточки и сохраняют количество
  и избранное. Виды переключаются кнопками-иконками с доступными названиями
  «Плитка», «Список» и «Таблица». Hover/фокус раскрывает покупку плитки;
  на телефоне действия видны.
- Товар: `summit`, `viking`, `polaris`, `yamaha` — техника;
  `helmet`, `suit`, `boots`, `gloves` — экипировка;
  `belt`, `oil`, `skids`, `box` — детали/аксессуары.
  Для экипировки требуется размер; для деталей доступны три результата
  совместимости. Отсутствие на складе блокирует покупку; неизвестный ID
  показывает состояние «Товар не найден».
- Корзина первоначально содержит шлем M и ремень. Варианты учитываются
  отдельными строками; количество ограничено общим демоостатком товара.
  Работают удаление, возврат последней удалённой строки, пересчёт и пустая корзина.
  Иконка в шапке витрины открывает корзину справа. Кнопки «−» и «+»
  стоят рядом с количеством справа от товара. «Оформить заказ» открывает
  существующую форму на `cart.html?checkout=1`.
  При оформлении контакты и согласие обязательны, адрес обязателен для доставки.
  Цена перевозки остаётся неизвестной; сумма товаров показывается отдельно.
  Завершение очищает демокорзину, контакты не сохраняются.
- Редактор: три набора предметных полей, создание и изменение товара,
  публикация/черновик, локальный предпросмотр JPG/PNG/WebP до 5 МБ.
  Изменения видны в списке, каталоге и товаре; файл не загружается и не сохраняется.
- Заказы: четыре демозаказа, поиск, статусы, история с комментарием.
  Суммы заказа — снимок демоданных, изменение товарной цены их не меняет.
  Это демонстрация интерфейса, а не утверждённые правила переходов статусов.

### Модули страниц

Все пути в этом подразделе — `prototypes/assets/js/modules/`.

| Модуль | Назначение |
|---|---|
| `prototype-data.js`, `prototype-orders.js` | Товарные и заказные fixtures без персональных данных |
| `prototype-state.js` | Пространство хранения `nordshift-prototype-v1-*`, чтение/запись, fallback в память, цены и адреса ассетов |
| `prototype-shell.js` | Тема, меню, включение контролов, локальная подписка |
| `prototype-commerce.js` | Счётчик корзины, добавление, варианты, избранное, обновление карточек из локальных изменений |
| `prototype-catalog.js` | Поиск, фильтры, зависимый выбор техники, сортировка и пагинация |
| `prototype-catalog-compare.js` | Кнопка сравнения рядом с избранным у каждого товара в табличном виде, локальное сохранение выбора |
| `prototype-route-gallery.js` | Перелистывание первого экрана индикаторами и клавиатурой, синхронизация со свайпом |
| `prototype-product.js` | Выбранный товар, параметры, размеры, совместимость, неизвестный ID |
| `prototype-city.js` | Запрос геопозиции, подтверждение предложенного города и ручной выбор из списка |
| `prototype-cart-items.js` | Общие строки корзины, остатки, количество и итоги |
| `prototype-cart.js`, `prototype-cart-drawer.js` | Страница оформления и боковая корзина с удалением и возвратом товара |
| `prototype-admin-list.js` | Фильтры таблиц товаров и заказов |
| `prototype-editor.js` | Локальное сохранение товара и временный предпросмотр файла |
| `prototype-order.js` | Состав заказа, локальный статус и история |
| `filter-panel.js`, `sort-dropdown.js` | Управление панелью фильтра и раскрывающейся сортировкой |
| `product-card-gallery.js` | Переключение изображений карточек |
| `prototype-catalog-rails.js` | Прокрутка лент главной |
| `prototype-newsletter.js` | Темы и согласия формы подписки |
| `prototype-test-drive.js` | Этапы записи на тест-драйв |
| `prototype-video-reviews.js` | Прокрутка обзоров и окно просмотра |
| `catalog-view.js`, `modal.js`, `tabs.js`, `notify.js` | Копии общих UI-модулей; переключение вида, окна, клавиатурные табы, уведомления |

Точка входа — `prototypes/assets/js/main.js`. Новая серверная логика
не добавлена: сохранение, покупка и подписка не отправляют запросов.
Полный контракт демонстрационных модулей — [UI-компоненты](../modules/ui-components.md).

### Ориентир для PHP-шаблонов

В Phase 1 реализованы главная, каталог, карточка товара, список и форма товаров.
В Phase 4 к редактору и карточке подключены варианты и таблица размеров,
а к витрине — боковая корзина и страница `/cart`. Оформление относится к Phase 5.

| Прототип | PHP-шаблон | Статус |
|---|---|---|
| `home.html` | `templates/pages/home.tpl` | Phase 1, `/` |
| `catalog.html` | `templates/pages/catalog/list.tpl` | Phase 1, `/catalog` |
| `product.html` | `templates/pages/catalog/product.tpl` | Phase 1, `/product/{slug}` |
| `ui/app-components.html#comparison-table` | `templates/pages/catalog/compare.tpl` | Phase 11, таблица и переключатель «Только различия» на `/catalog/compare` |
| `cart.html` | `templates/pages/cart/index.tpl` + компоненты оформления | Запланирован |
| `admin/products.html` | `templates/admin/pages/products/list.tpl` | Phase 1, `/admin/products` |
| `admin/product-form.html` | `templates/admin/pages/products/form.tpl` | Phase 1, создание и редактирование |
| `admin/orders.html` | `templates/admin/pages/orders/list.tpl` | Запланирован |
| `admin/order.html` | `templates/admin/pages/orders/show.tpl` | Запланирован |

Гараж как страница, самостоятельные страницы брендов
и дашборд отложены. В первой фазе снимок `prototypes/assets/`
перенесён в `assets/` с сохранением существующих модулей приложения. Рабочие страницы используют данные SQLite и подключают только активные модули. Функции прототипов вне Phase 1 остаются в статических прототипах.

В Phase 8 для `/account/login` и `/account/register` используется компонент
[`auth-form`](../../prototypes/ui/general.html#auth-forms), для `/account` —
внутренняя раскладка витрины. Сводки заказов построены на
[`order-card`](../../prototypes/ui/app-components.html#order-card).
Отдельной страницы-прототипа кабинета нет.
В Phase 12 на `/account` добавлены формы профиля и адресной книги по вариантам
`personal_details` и `address_book` компонента
[`account-profile`](../../prototypes/ui/app-components.html#account-profile).

## Переиспользуемые компоненты

Реестр CSS-файлов из `assets/css/blocks/` (104 файла после переноса снимка Phase 1; базовые 97 блоков ниже и семь дополнительных блоков снимка).
В последней колонке указаны HTML-файлы относительно `prototypes/`, в которых
найден класс блока или его BEM-элемент/модификатор. Если блок используется
в действующем приложении, приведены примеры путей относительно `templates/`.
Компоненты, подключаемые только JS либо заменённые собственной разметкой
прототипа, могут отсутствовать в статическом HTML.

| CSS | BEM-блоки | Назначение | Использование |
|---|---|---|---|
| `blocks/accordion.css` | `.accordion` | Раскрывающиеся секции | `ui/general.html` |
| `blocks/account-profile.css` | `.account-profile` | Профиль покупателя | `ui/app-components.html` |
| `blocks/admin-order-panel.css` | `.admin-order-panel` | Управление заказом | `ui/app-components.html` |
| `blocks/admin-product-editor.css` | `.admin-product-editor` | Редактор карточки товара | `ui/app-components.html` |
| `blocks/alert.css` | `.alert` | Сообщение о результате или ошибке | `ui/general.html` |
| `blocks/auth-form.css` | `.auth-form` | Формы входа и восстановления | `ui/general.html` |
| `blocks/avatar.css` | `.avatar` | Аватар | `ui/app-components.html`, `ui/general.html` |
| `blocks/back-link.css` | `.back-link` | Ссылка назад | Шаблоны: `admin/pages/backups/restore.tpl`, `admin/pages/files/check.tpl`, `admin/pages/files/view.tpl`, `admin/pages/logs/view.tpl` |
| `blocks/backup-table.css` | `.backup-table` | Таблица резервных копий | Шаблоны: `admin/pages/backups/list.tpl` |
| `blocks/badge.css` | `.badge` | Метка и счётчик | `ui/app-components.html`, `ui/general.html` |
| `blocks/benefits-strip.css` | `.benefits-strip` | Преимущества магазина | `ui/app-components.html` |
| `blocks/brand-card.css` | `.brand-card` | Карточка бренда | `ui/app-components.html` |
| `blocks/button.css` | `.btn` | Кнопки и их состояния | `admin/order.html`, `admin/orders.html`, `admin/product-form.html`, `admin/products.html`, `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html`, `ui/general.html`, `ui/ui.html` |
| `blocks/card.css` | `.card` | Контейнер карточки | В HTML-прототипах не найден |
| `blocks/cart-item.css` | `.cart-item` | Строка товара в корзине | `ui/app-components.html` |
| `blocks/cart-summary.css` | `.cart-summary` | Итоги корзины | `cart.html`, `ui/app-components.html` |
| `blocks/catalog-filters.css` | `.catalog-filters` | Предметные фильтры | `ui/app-components.html` |
| `blocks/catalog-menu.css` | `.catalog-menu` | Меню каталога | `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html` |
| `blocks/catalog-toolbar.css` | `.catalog-toolbar` | Сортировка и вид выдачи | `catalog.html`, `ui/app-components.html` |
| `blocks/category-tile.css` | `.category-tile` | Плитка категории | `home.html`, `ui/app-components.html` |
| `blocks/check-group.css` | `.check-group` | Группа проверок целостности | Шаблоны: `admin/pages/system.tpl`, `admin/pages/files/check.tpl` |
| `blocks/checkout-form.css` | `.checkout-form` | Форма заказа | `cart.html`, `ui/app-components.html` |
| `blocks/chip.css` | `.chip` | Чип фильтра | `ui/app-components.html`, `ui/general.html` |
| `blocks/comparison-table.css` | `.comparison-table` | Сравнение товаров | `ui/app-components.html#comparison-table`, рабочая страница `/catalog/compare` |
| `blocks/compatibility-panel.css` | `.compatibility-panel` | Проверка совместимости | `ui/app-components.html` |
| `blocks/component-feedback.css` | `.component-feedback` | Сообщение о состоянии компонента | `ui/app-components.html` |
| `blocks/copy-field.css` | `.copy-field` | Поле с копированием | Шаблоны: `admin/pages/pages/form.tpl` |
| `blocks/divider.css` | `.divider` | Разделитель | `ui/general.html` |
| `blocks/ds-intro.css` | `.ds-intro` | Введение витрины UI | `ui/app-components.html`, `ui/general.html`, `ui/ui.html` |
| `blocks/ds-layout.css` | `.ds-layout` | Раскладка витрины UI | `ui/app-components.html`, `ui/general.html`, `ui/ui.html` |
| `blocks/ds-section.css` | `.ds-section` | Секция витрины UI | `ui/app-components.html`, `ui/general.html`, `ui/ui.html` |
| `blocks/ds-sidebar.css` | `.ds-sidebar` | Навигация витрины UI | `ui/app-components.html`, `ui/general.html`, `ui/ui.html` |
| `blocks/empty-state.css` | `.empty-state` | Пустое состояние | Шаблоны: `pages/home.tpl`, `pages/pages/list.tpl`, `admin/pages/backups/list.tpl`, `admin/pages/blog/list.tpl` и др. |
| `blocks/equipment-selector.css` | `.equipment-selector` | Выбор варианта экипировки | `ui/app-components.html` |
| `blocks/expert-request.css` | `.expert-request` | Запрос помощи эксперта | `ui/app-components.html` |
| `blocks/field.css` | `.field` | Обёртка поля и подпись | `admin/order.html`, `admin/orders.html`, `admin/product-form.html`, `admin/products.html`, `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html`, `ui/general.html` |
| `blocks/file-card.css` | `.file-card` | Карточка файла | Шаблоны: `admin/pages/files/view.tpl` |
| `blocks/file-filter.css` | `.file-filter` | Фильтры файлов | Шаблоны: `admin/pages/files/list.tpl` |
| `blocks/file-input.css` | `.file-input` | Выбор файла | Шаблоны: `admin/pages/backups/list.tpl` |
| `blocks/file-table.css` | `.file-table` | Таблица файлов | Шаблоны: `admin/pages/files/check.tpl`, `admin/pages/files/list.tpl`, `admin/pages/files/view.tpl` |
| `blocks/file-thumb.css` | `.file-thumb` | Миниатюра файла | Шаблоны: `admin/components/file-thumb.tpl` |
| `blocks/file-toolbar.css` | `.file-toolbar` | Панель файлов | Шаблоны: `admin/pages/files/check.tpl`, `admin/pages/files/list.tpl` |
| `blocks/filter-group.css` | `.filter-panel`, `.filter-group`, `.filter-range` | Фильтры, группы, числовые диапазоны | `catalog.html`, `ui/app-components.html` |
| `blocks/form.css` | `.form` | Раскладка формы | Шаблоны: `admin/components/password-field.tpl`, `admin/pages/email.tpl`, `admin/pages/password.tpl`, `admin/pages/smtp.tpl` и др. |
| `blocks/garage-selector.css` | `.garage-selector` | Выбор техники | `ui/app-components.html` |
| `blocks/header-location.css` | `.header-location` | Индикация города | `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html` |
| `blocks/icon.css` | `.icon` | Размеры иконок | `admin/order.html`, `admin/orders.html`, `admin/product-form.html`, `admin/products.html`, `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html`, `ui/general.html` |
| `blocks/image-field.css` | `.image-field` | Поле изображения | Шаблоны: `admin/pages/blog/form.tpl`, `admin/pages/pages/form.tpl` |
| `blocks/input.css` | `.input` | Ввод и выбор значения | `admin/order.html`, `admin/orders.html`, `admin/product-form.html`, `admin/products.html`, `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html`, `ui/general.html` |
| `blocks/log-entry.css` | `.log-list`, `.log-entry` | Запись журнала | Шаблоны: `admin/pages/logs/view.tpl` |
| `blocks/log-filter.css` | `.log-filter` | Фильтр журнала | Шаблоны: `admin/pages/logs/view.tpl` |
| `blocks/log-table.css` | `.log-table` | Таблица журнала | Шаблоны: `admin/pages/logs/list.tpl` |
| `blocks/media-placeholder.css` | `.media-placeholder` | Заглушка медиа | `ui/app-components.html` |
| `blocks/meta-list.css` | `.meta-list` | Список метаданных | Шаблоны: `admin/pages/backups/restore.tpl`, `admin/pages/files/view.tpl` |
| `blocks/modal.css` | `.modal` | Диалоговые окна | `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html`, `ui/general.html` |
| `blocks/nav.css` | `.nav` | Навигация | `ui/app-components.html`, `ui/general.html` |
| `blocks/newsletter-form.css` | `.newsletter-form` | Форма подписки | `ui/app-components.html` |
| `blocks/order-card.css` | `.order-card` | Карточка заказа | `ui/app-components.html` |
| `blocks/order-timeline.css` | `.order-timeline` | История заказа | `ui/app-components.html` |
| `blocks/page-list.css` | `.page-list` | Список страниц | Шаблоны: `pages/pages/list.tpl` |
| `blocks/pagination.css` | `.pagination` | Постраничная навигация | `ui/general.html` |
| `blocks/password-field.css` | `.password-field` | Поле пароля | Шаблоны: `admin/components/password-field.tpl` |
| `blocks/post-list.css` | `.post-list` | Список публикаций | Шаблоны: `pages/home.tpl` |
| `blocks/post.css` | `.post` | Публикация и её текст | Шаблоны: `pages/home.tpl`, `pages/blog/view.tpl`, `pages/pages/view.tpl` |
| `blocks/presets.css` | `.presets` | Предустановки | Шаблоны: `admin/pages/smtp.tpl` |
| `blocks/product-card-preview.css` | `.product-card-preview` | Демонстрация карточки товара | `ui/app-components.html` |
| `blocks/product-card.css` | `.product-card` | Карточка товара | `catalog.html`, `product.html`, `ui/app-components.html` |
| `blocks/product-collection.css` | `.product-collection` | Товарная выдача | `catalog.html`, `product.html`, `ui/app-components.html` |
| `blocks/product-gallery.css` | `.product-gallery` | Галерея товара | `product.html`, `ui/app-components.html` |
| `blocks/product-purchase-panel.css` | `.product-purchase-panel` | Панель покупки | `product.html`, `ui/app-components.html` |
| `blocks/product-review-form.css` | `.product-review-form` | Форма отзыва | `ui/app-components.html` |
| `blocks/promotion-banner.css` | `.promotion-banner` | Промобаннер | `ui/app-components.html` |
| `blocks/requirement-table.css` | `.requirement-table` | Таблица требований сервера | Шаблоны: `admin/components/requirement-table.tpl` |
| `blocks/review-card.css` | `.review-card` | Карточка отзыва | `ui/app-components.html` |
| `blocks/saved-search.css` | `.saved-search` | Сохранённый поиск | `ui/app-components.html` |
| `blocks/search-panel.css` | `.search-panel` | Поисковая панель | `ui/app-components.html` |
| `blocks/site-footer.css` | `.site-footer` | Подвал приложения | Шаблоны: `partials/footer.tpl`, `admin/partials/footer.tpl` |
| `blocks/site-header.css` | `.site-header` | Шапка приложения | Шаблоны: `partials/header.tpl`, `admin/partials/header.tpl` |
| `blocks/skeleton.css` | `.skeleton` | Заглушка загрузки | `ui/app-components.html`, `ui/general.html` |
| `blocks/special-input.css` | `.special-input` | Специальные контролы | `ui/app-components.html`, `ui/general.html` |
| `blocks/specification-table.css` | `.specification-table` | Таблица характеристик | `ui/app-components.html` |
| `blocks/starter-kit.css` | `.starter-kit` | Стартовый комплект | `ui/app-components.html` |
| `blocks/status.css` | `.status` | Метка состояния | Шаблоны: `admin/components/requirement-table.tpl`, `admin/pages/backups/list.tpl`, `admin/pages/blog/list.tpl`, `admin/pages/files/list.tpl` и др. |
| `blocks/store-footer.css` | `.store-footer` | Подвал магазина | `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html` |
| `blocks/store-header.css` | `.store-header` | Шапка магазина | `cart.html`, `catalog.html`, `home.html`, `product.html`, `ui/app-components.html` |
| `blocks/storefront-hero.css` | `.storefront-hero` | Первый экран магазина | `home.html`, `ui/app-components.html` |
| `blocks/table.css` | `.table`, `.table-scroll` | Таблицы | `admin/order.html`, `admin/orders.html`, `admin/products.html`, `product.html`, `ui/app-components.html` |
| `blocks/tabs.css` | `.tabs` | Вкладки | `product.html`, `ui/general.html` |
| `blocks/theme-toggle.css` | `.theme-toggle` | Переключение темы | Шаблоны: `partials/header.tpl`, `admin/partials/header.tpl` |
| `blocks/toast.css` | `.toast` | Всплывающие сообщения | `ui/general.html` |
| `blocks/toggle-field.css` | `.toggle-field` | Поле-переключатель | Шаблоны: `admin/pages/smtp.tpl` |
| `blocks/token-fixtures.css` | `.token` | Варианты образцов токенов | `ui/ui.html` |
| `blocks/token.css` | `.token` | Образец токена | `ui/ui.html` |
| `blocks/tooltip.css` | `.tooltip` | Подсказка | `ui/general.html` |
| `blocks/type-sample.css` | `.type-sample` | Образцы типографики | `ui/general.html` |
| `blocks/usage-list.css` | `.usage-list` | Список использования файла | Шаблоны: `admin/pages/files/view.tpl` |
| `blocks/used-snowmobile-report.css` | `.used-snowmobile-report` | Отчёт о технике с пробегом | `ui/app-components.html` |

Дополнительные блоки снимка `prototypes/assets/css/blocks/`:

- `admin-shell.css`, `admin-list.css`, `admin-editor.css` — оболочка, списки и редактор админки.
- `catalog-rail.css` — ленты категорий и брендов на главной.
- `cart-drawer.css` — боковая корзина публичных страниц.
- `city-picker.css` — окно выбора города.
- `prototype-bar.css` — служебная полоса всех восьми прототипов.

## Компоненты приложения в дизайн-системе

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
В HTML-прототипе и витрине кнопка города открывает окно выбора. Выбор
показывается во всех шапках витрины и сохраняется локально. В приложении
список из 13 городов задан в `config/storefront-cities.php`.
Если город ещё не выбран, на первой странице сеанса вкладки сайт запрашивает
геопозицию и показывает подсказку под локацией. При новом сеансе вкладки
подсказка появляется снова, если город всё ещё не выбран. Ручной выбор
доступен в шапке на любой странице. В пределах 60 км от центра города из
списка предлагается ближайший город. Без совпадения предлагается Екатеринбург.
Координаты обрабатываются в браузере. Название подтверждённого или выбранного
вручную города сохраняется в `localStorage`, отметка показа подсказки
хранится в `sessionStorage` до конца сеанса вкладки.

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
- Маппинг восьми прототипов страниц на будущие `.tpl` приведён выше;
  при реализации фаз разметку, CSS и data-атрибуты JS брать из соответствующего
  прототипа, общие состояния сверять с витриной UI.

### Подписка по структурному референсу

В `#newsletter` общий заголовок с оранжевыми линиями расположен над
описанием и формой подписки.

Блок `home-page__newsletter` главной повторяет структуру пользовательского
референса: слева заголовок и описание, в центре темы «Все», «Техника»,
«Охота», «Рыбалка», «Туризм» и объединённые поле email/кнопка, справа два
раздельных обязательных согласия (обработка данных и информационная рассылка).
Цвета и шрифты остаются NORDSHIFT. До 1200px описание переносится выше,
до 768px форма идёт одной колонкой, до 380px поле и кнопка разделяются.
`prototype-newsletter.js` синхронизирует «Все» с темами, показывает смешанное
состояние и требует хотя бы одну тему. Согласия изначально не выбраны.
Подписка остаётся локальной демонстрацией, email и темы не отправляются.

### Галерея зимних маршрутов

На первом экране три демонстрационных кадра из `prototypes/assets/img/routes/`:
«Лес и целина», «Дальний маршрут» и «Зимняя рыбалка». Слайды переключаются
индикаторами, клавишами со стрелками и свайпом. Кнопка «Выбрать снегоход»
постоянно ведёт в общий каталог снегоходов. Автопрокрутки нет.

### Ленты категорий и брендов снегоходов

Ленты категорий и брендов под первым экраном главной занимают всю ширину
каталога. Под лентами расположены плитки «Категории товаров», затем блок
«Подготовьте снегоход к сезону» со ссылкой на запчасти. Фильтры, сортировка,
счётчик и карточки доступны на внутренней странице каталога.
Подборки открываются в каталоге по `collection` или `brand`; совпадения
берутся из демоданных, для подборок без товаров предусмотрена пустая выдача.

`prototype-catalog-rails.js` сдвигает каждую ленту примерно раз в пять секунд
до начала следующего элемента и возвращает к началу после показа конца.
Оранжевые индикаторы отражают фактическую прокрутку, включая ручную. Наведение,
фокус и системная настройка уменьшения движения приостанавливают автосдвиг.

### Категории по референсу Shop by Category

Главная: в `.home-page__categories` видимый заголовок `.home-page__categories-title`
«Категории товаров» расположен по центру с тонкими оранжевыми линиями по бокам.
Ниже шесть компактных `.category-tile`: условное предметное изображение сверху,
подпись снизу, приглушённая подложка, радиус 10px. На планшете три колонки,
на телефоне две. Структурный референс: `.docs/design/refs/shop-by-category.png`.
Ассортимент и палитра остаются NORDSHIFT; линии закреплены референсом.

### Рабочая галерея карточек

В прототипах каталога и товара три `.product-card__indicator` под
картинкой — кнопки, а не декор. `product-card-gallery.js` переключает общий вид
и два фрагмента локальной SVG-иллюстрации, обновляет alt и aria-pressed.
Реальных фотографий пока нет. В списке и таблице каталога индикаторы находятся
прямо под миниатюрой. Они видны постоянно, имеют высоту 44px и работают
по нажатию и стрелкам клавиатуры. Выбор каждой карточки независим
и сохраняется при смене плитки/списка/таблицы. Это заменяет прежние декоративные
индикаторы только в прототипах страниц; витрина UI пока остаётся образцом структуры.

### Запись на тест-драйв — два последовательных этапа

На главной перед подпиской добавлен `#test-drive`, блок `.test-drive`.
Заголовок расположен над обоими этапами и использует оранжевые линии
по бокам, как секция преимуществ `#benefits`.
Первый этап — обязательные модель и желаемая дата (не раньше текущей даты
Asia/Yekaterinburg). Второй — имя, телефон, город и согласие на обработку данных.
«Далее» валидирует первый этап; «Назад» сохраняет введённые значения.
Скрытый fieldset отключён, индикатор отражает текущий этап через aria-current.
`prototype-test-drive.js` управляет шагами и фокусом. Завершение — явная
демонстрация без отправки заявки и хранения контактов, доступно заполнение снова.
На десктопе поля этапов идут в две/три колонки, до 768px — одной колонкой.
Оформление использует токены NORDSHIFT и наклонный Roboto Condensed.
Референсы: `.docs/design/refs/test-drive-step-1.png`, `test-drive-step-2.png`.

### Видеообзоры на главной

Заголовок `.video-reviews__heading` использует те же оранжевые линии
по бокам, что и заголовки «Категории товаров» и «Истории райдеров» (`#rider-reviews`).

Перед тест-драйвом добавлен `#video-reviews`, `.video-reviews`: заголовок,
горизонтальный список из шести демонстрационных тем, по четыре превью от 1024px,
два на планшете, одно на телефоне. Карточка содержит условную SVG-иллюстрацию,
заголовок, место даты («Дата не указана») и кнопку «Смотреть».
`prototype-video-reviews.js` реализует ручное перелистывание, отключение стрелок
на границах, клавиатуру и статус текущего обзора. Список поддерживает touch-scroll
и scroll-snap; движение учитывает reduced-motion. «Смотреть» открывает dialog
с названием обзора и честным отсутствием ролика. Реальные видео, превью и даты
пока не предоставлены; чужие публикации из референса не используются как данные.
Референс: `.docs/design/refs/video-reviews.png`. Оформление использует палитру
NORDSHIFT и наклонный Roboto Condensed, без добавления новой гарнитуры.

Полоса прокрутки .video-reviews__track скрыта через scrollbar-width и ::-webkit-scrollbar; управление стрелками, клавиатурой и свайпом сохранено.

Стрелки видеообзоров отнесены от превью: на широком экране внешнее смещение
32px, на 1024–1399px дорожка получает боковой отступ 32px для отдельного места
кнопкам без переполнения страницы. На мобильном управление остаётся под списком.
## Дополнение Phase 2

Рабочая главная отображает шесть плиток, совпадающих с `home.html`, со ссылками на корневые и дочерние категории. Существующие прототипы `admin/products.html` и `admin/product-form.html` служат основой для справочников `/admin/categories` и `/admin/brands`. Каталог использует реальные пути дерева; параметры `category`, `brand`, `collection` совместимы с прежними переходами.

Подкатегории доступны через меню «Каталог» в шапке. В карточке товара ссылка `.product-purchase-panel__brand a` открывает выдачу по бренду в категории товара.

Боковая панель рабочего `/catalog` использует группы, диапазоны и раскрываемые дополнительные параметры из `catalog.html`. Счётчики и границы диапазонов строятся по опубликованным товарам SQLite. Типы двигателя и возрастные категории подставляются из справочника снегоходов, остальные значения технических параметров берутся из товаров. Поиск по вариантам и ползунки обслуживает общий `filter-panel.js`. Колонка фильтров всегда раскрыта в прототипе и рабочем каталоге. В рабочем каталоге выбранные через навигацию категория и подборка сохраняются при отправке формы.

## Дополнение Phase 3

Каталог добавляет выбор модели снегохода и параметры экипировки на базе
`.filter-group` и `.filter-range`. В запчастях блок «Ваша техника» использует
`.catalog-page__category-fields` из прототипа. `vehicle-filter.js` сужает
варианты модели и года по выбранной технике. В редакторе товара список
совместимости использует существующие `.field` и `.input`. В карточке
запчасти список выводится в `.product-page__specs`.
