# Current Task

## Current phase

Phase 5

## Task

Задача 2. Добавить защищённый просмотр списка и карточек заказов в админке.

## Scope

- `app/controllers/admin/index.php`, `app/controllers/admin/orders/{index,list,view}.php`
- `app/models/orders.php`, `app/helpers/order-display.php`
- `templates/admin/pages/orders/{list,view}.tpl`, `templates/admin/partials/shop-sidebar.tpl`
- `assets/css/main.css`, `assets/css/sections/order-page.css`
- Документация заказов, дизайн-системы, чек-листа продукта и плана фазы

## Out of scope

- Изменение статуса, гостевое оформление, оплата, расчёт доставки и изменение остатков.
- Изменение схемы или рабочей базы данных.

## Acceptance criteria

- Администратор находит заказ по номеру и статусу. Список отсортирован от новых заказов к старым.
- Карточка показывает две позиции одного товара со снимками цен, контакты, получение, оплату, комментарий и историю.
- Гость перенаправляется на вход. Страницы заказов отдаются с `Cache-Control: private, no-store`. Неизвестный номер возвращает 404.
- Список и карточка работают без JavaScript. На ширине 320 px таблицы прокручиваются внутри своих областей. Разметка и состояния сверены с прототипами.

## Important rules

- Следовать `.docs/app/architecture-rules.md`, `.docs/app/ARCHITECTURE.md` и `.docs/specs/`.
- SQL с параметрами в моделях. Шаблоны админки в `templates/admin/`, вывод строк через `e()`.
- Использовать разметку и классы утверждённых прототипов.
