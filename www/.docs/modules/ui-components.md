# UI-компоненты и витрина дизайн-системы

## Назначение и подключение

Локальные ES modules из `assets/js/modules/`, подключённые в `assets/js/main.js`.
Все init-функции вызываются в DOMContentLoaded и проверяют наличие своих DOM-узлов.
Основные примеры — три статические страницы `prototypes/ui/`.
Серверные сценарии магазина, API, отправка писем и сохранение заказов не реализуются.

## API

| Файл и экспорт | HTML-контракт | Поведение |
|---|---|---|
| `modal.js` — `initModal()` | `[data-modal="id"]`, `dialog[data-dialog]`, `[data-modal-close]` | Нативный showModal/close, Escape, фокус внутри окна, возврат фокуса; клик за пределами окна закрывает его |
| `tabs.js` — `initTabs()` | `[data-tabs]`, tablist/tab/tabpanel, aria-controls | Выбор кликом, ArrowLeft/Right, Home/End; синхронные aria-selected, tabindex и hidden |
| `accordion.js` — `initAccordion()` | `[data-accordion="single|multiple"]`, `[data-accordion-trigger]`, aria-controls | Один или несколько раскрытых разделов, синхронные aria-expanded и hidden |
| `ds-sidebar.js` — `initDsSidebar()` | `[data-ds-sidebar]`, `[data-ds-toggle]`, `[data-ds-anchor]` | Мобильное раскрытие, закрытие по ссылке и Escape, IntersectionObserver подсвечивает текущую секцию |
| `ds-theme.js` — `initDsTheme()` | `[data-ds-theme]` | `.dark-mode` на html, localStorage `theme`, актуальные текст кнопки и aria-pressed; хранилище необязательно |
| `notify.js` — `initNotify()`, `notify(message, type)` | `[data-notify]`, опционально data-notify-type | Сообщения success/warning/error/info в aria-live области; удаляются через 5 секунд; текст через textContent |
| `ds-controls.js` — `initDsControls()` | `[data-ds-page]`, контракты ниже | Локальная интерактивность демонстрационных полей и форм |
| `ds-carousel.js` — `initDsCarousel()` | `[data-carousel]`, `[data-slide]`, `[data-slide-step]`, `[data-slide-to]`, `[data-playback]` | Ручное переключение; смена каждые 6 секунд только после явного включения; остановка при наведении, фокусе внутри блока и скрытии вкладки |

## Контракты демонстрационных контролов

- `data-dismiss` внутри `data-dismissible` скрывает сообщение;
  `data-chip-remove` внутри `data-chip` удаляет выбранный чип.
- `data-press` переключает aria-pressed; `data-options` объединяет взаимоисключающие варианты.
- `data-counter-step="-1|1"` внутри `data-counter` меняет number с учётом min/max.
- `data-disclose="id"` раскрывает связанную область и обновляет aria-expanded.
- `data-clear-input="id"` очищает input внутри указанного контейнера.
- `data-range-pair` содержит два range и output: нижняя граница не превышает верхнюю.
- `data-tags-input` добавляет введённый тег по Enter через textContent.
- `form[data-demo-form]` вызывает reportValidity и выводит локальный результат.
  Кнопка `data-demo-enable` включается только при инициализации JS;
  busy-состояния сохраняют disabled. Без JS форма не отправляется.

## Зависимости и ограничения

Только браузерные API: dialog, IntersectionObserver, localStorage, нативные формы.
Внешних библиотек и сетевых запросов из новых модулей нет.
Модули `ds-*` предназначены для витрины. Toast — демонстрационный, без очереди
долгих операций. Счётчики, размеры, сохранение и покупка показывают UI-поведение;
реальные сценарии требуют контроллеров, валидации и CSRF при реализации фаз.
Тема витрины восстанавливается после загрузки ES-модуля; текущие PHP-шаблоны
сохраняют собственную раннюю инициализацию темы через theme-init.tpl.

## Проверка

Playwright/Chrome: все страницы на 320/480/899/900/1280px в двух темах,
полное покрытие variants/states/parts JSON, корректные id/ARIA/label,
раскрытые варианты без переполнения, модалки четырёх размеров,
клавиатурные табы, single/multiple аккордеоны, счётчик, уведомления,
память темы, ручные слайды, таблица размеров и форма без POST-запросов.
Отдельно проверены панель без JS, контраст текста и отображение существующего `/login`.
