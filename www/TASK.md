# Current Task

## Current phase

Phase 9

## Task

Добавить удаление товара из списка админки.

## Scope

- `app/controllers/admin/products/{index,list,delete,update}.php`
- `app/models/products.php`, `templates/admin/pages/products/list.tpl`
- Документация каталога и чек-лист функционала

## Out of scope

Массовое удаление и удаление файлов фотографий.

## Acceptance criteria

Отмена подтверждения сохраняет товар. Подтверждение удаляет его из списка и витрины. Активный резерв или ожидаемый возврат блокирует удаление. Снимки в заказах остаются доступны.

## Important rules

Соблюдать архитектуру проекта и использовать POST с проверкой CSRF и роли администратора. Проверять связанные заказы в операции удаления.
