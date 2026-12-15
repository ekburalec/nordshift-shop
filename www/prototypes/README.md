# Прототипы

Статические HTML-прототипы страниц и дизайн-система проекта.

## Как это работает

1. `/design-direction-init` → `.docs/design/direction.md` + три JSON
   в `.docs/design/system/` — визуальное направление и состав элементов
2. `/design-system-init` → `prototypes/ui/` — дизайн-система из трёх страниц
3. `/prototype-init` → `prototypes/*.html` — прототипы страниц
4. `/prototype-map-init` → `.docs/product/prototype-map.md` — карта прототипов

Витрина UI создана: `ui/ui.html`, `ui/general.html`, `ui/app-components.html`.
Она подключает общие `assets/` в корне проекта через `../../assets/`,
как задано сценарием `/design-system-init`. Описание действующего оформления —
`../.docs/design/system/design-system.md`, карта — `../.docs/product/prototype-map.md`.
Прототипы отдельных страниц используют собственные `prototypes/assets/`.
Состав страниц, блоки, переходы и JS-модули перечислены в карте прототипов.

Начните с `home.html`. Основной сценарий: `catalog.html` →
`product.html?id=helmet` → `cart.html` (корзина и оформление).
Управление: `admin/products.html` → `admin/product-form.html`,
`admin/orders.html` → `admin/order.html`.
Все цены, характеристики, наличие и заказы — демонстрационные;
контакты оформления не отправляются и не сохраняются.

## Структура

```
prototypes/
├── ui/                         ← дизайн-система, общая навигация между страницами
│   ├── ui.html                 ← визуальные токены
│   ├── general.html            ← универсальные UI-элементы
│   └── app-components.html     ← компоненты приложения
├── admin/                      ← прототипы страниц админки
├── assets/
│   ├── css/                    ← стили прототипов (base/ blocks/ sections/ utils/)
│   ├── js/
│   └── img/
└── *.html                      ← прототипы страниц
```

## Правило при реализации страницы

Сначала проверь, есть ли прототип. Если есть — бери разметку, CSS-классы
и структуру напрямую оттуда. Не изобретай новую разметку и не придумывай
новые CSS-классы, когда прототип уже существует.

**Перед первой фазой реализации** скопируй `prototypes/assets/` → `assets/`.
Это делается один раз; дальше все стили и скрипты живут в `assets/`.
