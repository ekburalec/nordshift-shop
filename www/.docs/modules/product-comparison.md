# Модуль выбора снегоходов для сравнения

`assets/js/modules/product-comparison.js` экспортирует `initProductComparison()`. Точка входа `assets/js/main.js` вызывает его при загрузке DOM.

- `templates/components/product-comparison-button.tpl` размечает кнопку с `data-comparison-product` и `aria-pressed`. В каталоге условие показа использует `root_slug` из выборки опубликованных товаров. Контроллер страницы товара проверяет корень по пути категории.
- `templates/components/product-comparison-link.tpl` выводит счётчик с `data-comparison-count` внутри области `role="status"`.
- Ключ `nordshift-comparison-products` в `localStorage` содержит JSON-массив строковых идентификаторов в порядке выбора. При чтении модуль отбрасывает некорректные идентификаторы и дубли, оставляя до четырёх значений.
- События `storage` и `pageshow` обновляют состояние после изменений в соседней вкладке и при возврате к странице из истории.
- Уведомления о лимите и об ошибке записи выводит общий модуль `notify.js`.
