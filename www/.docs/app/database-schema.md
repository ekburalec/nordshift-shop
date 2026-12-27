# Database Schema

Структура БД проекта: что за таблицы, что значат колонки, как они связаны.
Документ обновляется при **каждом** изменении схемы.

СУБД — SQLite, доступ — только через PDO (`getDB()` из `app/core/db.php`).
Схема создаётся и изменяется **только миграциями** из `database/migrations/`.
Приложение схему не трогает: `getDB()` подключается и проверяет, что все файлы
миграций записаны в таблице `schema_migrations` — если нет, запрос падает
с сообщением «Схема базы устарела».

## Три файла про схему, не перепутать

| Файл | Что это | Кто правит |
|---|---|---|
| `database/migrations/*` | источник схемы: из них база и собирается | разработчик, по файлу на изменение |
| `database/schema.sql` | дамп фактической структуры, чтобы видеть её целиком | никто, выгружается `php bin/dump-schema.php` |
| этот документ | смысл таблиц и колонок, чего в SQL не выразить | разработчик, в том же таске |

---

## Соглашения

- Имя таблицы — множественное число, snake_case: `posts`, `page_comments`
- Первичный ключ — `id INTEGER PRIMARY KEY AUTOINCREMENT`
- Внешний ключ — `{сущность}_id` c `REFERENCES {таблица}(id)`
- Даты — `TEXT NOT NULL DEFAULT (datetime('now'))`, формат `YYYY-MM-DD HH:MM:SS`
- Булевы значения — `INTEGER NOT NULL DEFAULT 0` (0/1)
- Строковые поля — `NOT NULL DEFAULT ''`, а не `NULL`
- Перечисления — `TEXT` + `CHECK (col IN (...))`
- Индексы — на каждый внешний ключ и на колонки, по которым идёт частая сортировка

---

## Как менять схему

Любое изменение — новый файл в `database/migrations/`. Уже применённые файлы
не правятся: на вашей машине они накатились, на сервере накатятся в новой
редакции, и базы разойдутся. Правка применённого файла подсвечивается
раннером как `[ИЗМЕНЕНА]`.

**Имя файла** — `YYYY_MM_DD_HHMMSS_описание.sql` или `.php`, например
`2026_01_15_143000_add_post_cover.sql`. Порядок применения — сортировка
по имени, поэтому дата в начале обязательна. Время отличает два файла,
созданных в один день в разных ветках.

**Новая таблица, новая колонка, индекс** — обычный SQL в `.sql`-файле.
`CREATE TABLE IF NOT EXISTS` больше не нужен: миграция выполняется один раз.

**Изменение данных** (бэкфилл, переименование значений), если его нельзя
выразить одним `UPDATE`, — `.php`-файл, возвращающий функцию:

```php
<?php

return function (PDO $pdo): void {
    // любые запросы через $pdo
};
```

**Операции, которые не работают в транзакции** — `PRAGMA foreign_keys`,
`VACUUM`, перестроение таблицы в SQLite (создать новую → перелить → удалить →
переименовать, потому что `DROP COLUMN` и смена `CHECK` в SQLite недоступны).
Такому файлу нужна первая строка `-- no-transaction`: раннер не откроет
транзакцию, и миграция отвечает за согласованность сама.

**Накатить** — `php migrate.php` (локально) или `/migrate.php?key=КЛЮЧ`
(на сервере, см. `.docs/app/deployment.md`). `php migrate.php --status`
покажет, что будет применено, ничего не выполняя.

После любого изменения — обновить этот файл и перевыгрузить дамп:
`php bin/dump-schema.php`.

---

## Файл базы и демо-контент

Рабочая база `database/database.sqlite` в git **не попадает** — она в `.gitignore`
вместе с `-wal`, `-shm` и копиями `*.bak*`. На сервер переносится руками
(см. `.docs/app/deployment.md`), в репозитории её заменяют два текстовых
источника:

| Что | Где | Когда выполняется |
|---|---|---|
| Схема | `database/migrations/*.sql` | `php migrate.php` или `/migrate.php?key=КЛЮЧ` |
| Первый админ | `database/migrations/2026_09_20_000100_seed_initial_admin.php` | там же, один раз и только если `users` пуста |
| Демо-контент | `database/seeds/demo-posts.php`, `database/seeds/demo-pages.php` | только вручную: `php bin/seed.php` |

Демо-сид автоматически не запускается нигде — иначе демо-записи блога
и страниц появились бы на боевом сайте при первом же запросе к нему. Скрипт
работает только из консоли (`PHP_SAPI`), повторный запуск ничего не дублирует
(сверка по `slug`), а при посторонних записях в таблице пропускает эту
сущность целиком и не пишет по ней ничего.

Обложки записей блога и страниц не входят в демосид. Для существующего
каталога миграция `2026_12_26_230000_add_catalog_product_covers.php` берёт
24 исходника из `database/seeds/product-covers/`, создаёт версии
в штатном хранилище и записывает связи в `product_images` для товаров без фото.

Новая демо-сущность — новый файл в `database/seeds/` и строка в массиве
`$entities` в `bin/seed.php`.

---

## Таблицы

### `categories`, `brands`, `products`, `product_images`, `product_variants` — каталог

Миграция `2026_12_24_191548_add_crossover_category.sql` добавляет дочернюю категорию «Кроссоверы» (`crossover`) в раздел `snowmobiles`.

Миграция `2026_12_21_120000_create_catalog.sql` создаёт четыре таблицы и начальные справочники.

| Таблица | Поля и назначение |
|---|---|
| `categories` | `id`, `title`, уникальный `slug`, `position`, `parent_id` (nullable FK на `categories.id`, ON DELETE RESTRICT). Три постоянных корня: `snowmobiles`, `equipment`, `spare_parts`; дочерние категории наследуют корневой раздел. Индекс по родителю и позиции, триггеры защищают корни, предотвращают циклы и перемещения между разделами. |
| `brands` | `id`, уникальные `title` и `slug`. Справочник производителей и служебная запись `brand-unspecified` для товара без указанного производителя. |
| `products` | `id`, `category_id`, `brand_id`, `title`, уникальный `slug`, `price` (целые рубли, >= 0), `description`, `specifications` (JSON-объект текстовых характеристик), `collections` (JSON-массив ручных подборок снегоходов `hunting` и `fishing`, по умолчанию `[]`), `status` (`draft` или `published`), `created_at`, `updated_at`. |
| `product_images` | `id`, `product_id`, `file_id`, `position`. Уникальная пара товар/файл; при удалении товара связи удаляются, при удалении файла ссылка обнуляется. |
| `product_variants` | `id`, `product_id`, `size`, `color`, `configuration`, `price`, `stock`. Цена в целых рублях, цена и остаток неотрицательны. Хотя бы один параметр сочетания заполнен. Сочетание уникально внутри товара. Удаление товара каскадно удаляет его варианты. |

Индексы: `idx_products_category`, `idx_products_brand`, `idx_products_status`, `idx_product_images_product`, `idx_product_images_file`.

`products.video_url` хранит необязательную HTTPS-ссылку на видеообзор
товара. Для существующих товаров и при очистке поля значение пустое.

В `products.specifications` у запчастей поле «Совместимая техника» хранит
необязательный текст со строками `Марка | Модель | Год`. Параметры мембраны
экипировки хранятся как текстовые представления неотрицательных целых чисел.

Миграция `2026_12_25_120000_add_product_variants.sql` также добавляет
`products.stock` (пустое значение означает, что остаток обычного товара не
учитывается) и `products.size_chart` (текст экипировки со строками
`Размер | Мерки`). Старые товары получают прежнюю цену, пустую таблицу
размеров и неучитываемый остаток. Корзина хранится в PHP-сессии.

### `used_snowmobile_reports`, `used_snowmobile_defect_images` — отчёт о снегоходе с пробегом

Таблицы добавлены миграцией `2026_12_27_200000_create_used_snowmobile_reports.sql`.

| Таблица | Поля и назначение |
|---|---|
| `used_snowmobile_reports` | `product_id` — первичный ключ и ссылка на `products.id` с каскадным удалением. `condition_description`, `defects_status`, `defects`, `documents`, `inspection_status`, `inspection_date` (ГГГГ-ММ-ДД), `inspection_results` (JSON-объект результатов по четырём узлам) и `inspection_notes`. Пустые значения означают отсутствие внесённых сведений. |
| `used_snowmobile_defect_images` | `id`, `product_id` — ссылка на отчёт с каскадным удалением, `file_id` — индексированная ссылка на `files.id` с `ON DELETE SET NULL`. Пара отчёт/файл уникальна. |

### `product_reviews` — отзывы о товарах

Одна запись на пару `product_id` и `customer_id`. При удалении товара
или аккаунта связанные отзывы удаляются. Отзыв хранит `rating` от 1 до 5,
`body` до 2000 символов, `status` (`pending`, `published`, `rejected`),
`created_at`, `moderated_at` и `moderated_by` (ссылка на пользователя).
Индекс `idx_product_reviews_published` поддерживает выборку и расчёт рейтинга
опубликованных отзывов, `idx_product_reviews_status` — фильтрацию модерации.

### `orders`, `order_items`, `order_status_history` — заказы

Миграция `2026_12_27_210000_add_order_delivery_terms.sql` добавляет снимок
условий получения в `orders`. `delivery_status` принимает `pickup`, `quoted`
или `manual`; у старых заказов сохраняется `NULL`. `delivery_cost_kopecks`
хранит 0 для самовывоза и рассчитанную сумму для тарифа ПЭК. Для тарифа
`delivery_days_min` и `delivery_days_max` хранят срок в сутках. При
согласовании цена и срок остаются `NULL`. Адрес и способ получения по-прежнему
хранятся в `delivery_city`, `delivery_address` и `delivery_method`.

Миграция `2026_12_27_183000_add_preorders.sql` добавляет `preorder_enabled`
для `products` и `product_variants`, а также `is_preorder` для `order_items`.
Все три поля принимают `0` или `1`, значение по умолчанию — `0`.
Разрешение товара применяется только к товару без вариантов. Пометка
позиции заказа сохраняется при смене остатков и настроек каталога.

Миграция `2026_12_26_120000_create_orders.sql` добавляет три таблицы.

| Таблица | Поля и назначение |
|---|---|
| `orders` | `id` — основа номера заказа, `checkout_key` — уникальный ключ оформления, `status` — текущий статус, `customer_user_id` — необязательная ссылка на покупателя, `customer_name`, `customer_phone`, `customer_email`, `delivery_method`, `delivery_city`, `delivery_address`, `payment_method`, `customer_comment`, `consent_at`, `items_total` — сумма товаров в целых рублях, `created_at`, `updated_at`. Способы получения: `pickup` с пустым адресом и `transport` с заполненным адресом. Способы оплаты: `invoice`, `on-receipt`. |
| `order_items` | `id`, `order_id` (FK), `product_id`, `variant_id` (пустой для товара без варианта), снимки `product_title`, `variant_label`, `unit_price`, `quantity` и `line_total`, состояние резерва `stock_reservation_state`. Идентификаторы товара и варианта сохраняются как часть снимка. |
| `order_status_history` | `id`, `order_id` (FK), `previous_status`, `new_status`, `admin_user_id` (nullable FK), `admin_email` (снимок автора), `comment`, `created_at`. При создании заказа прежний статус и автор пустые. |

Допустимые значения статуса: `new`, `processing`, `shipped`, `completed`,
`cancelled`. Новый заказ, позиции и начальное событие записываются
атомарно. Индексы: `idx_orders_status_id` для выборки по статусу,
`idx_order_items_order` и `idx_order_status_history_order` для выборок по заказу.

Миграция `2026_12_26_130000_add_order_item_stock_reservations.sql` добавляет
`order_items.stock_reservation_state`. Допустимые значения: `NULL`, если
резерв отсутствует, `active` для активного резерва, `released` после снятия
резерва или подтверждённого возврата и `consumed` после списания.
Подтверждение возврата записывается в `order_status_history` с прежним
и новым статусами `cancelled` и комментарием о возврате. Для существующих
строк состояние остаётся
`NULL`. Количество берётся из `order_items.quantity`. Частичный индекс
`idx_order_items_active_reservations` ускоряет расчёт суммы активных резервов
по паре `product_id`, `variant_id`.

Миграция `2026_12_26_170000_add_order_customer_user_id.sql` добавляет
`orders.customer_user_id` со ссылкой на `users.id` и правилом
`ON DELETE SET NULL`. Для существующих и гостевых заказов поле пустое.
Частичный индекс `idx_orders_customer_user_id_id` обслуживает выборку
истории покупателя по убыванию номера заказа.

### `test_drive_requests` — заявки на тест-драйв

| Поля | Назначение |
|---|---|
| `id`, `submission_key` | Номер заявки и уникальный ключ отправки формы. |
| `model`, `desired_date`, `city` | Выбранные модель, желаемая дата в формате `YYYY-MM-DD` и город. |
| `customer_name`, `phone` | Имя и телефон клиента. |
| `consent_version`, `created_at` | Отпечаток опубликованных документов и время принятия согласия и заявки (UTC). |
| `notification_status` | `pending` до попытки отправки, `sent` после приёма письма SMTP-сервером, `failed` при сбое, `disabled` при отключённом SMTP. |

Модель и город хранятся как значения на момент заявки и сохраняются при изменении списков на главной.

### `posts` — референс-сущность

Пример, по которому строятся остальные таблицы. Удалить при старте
реального проекта.

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK | |
| `title` | TEXT NOT NULL | Заголовок |
| `slug` | TEXT NOT NULL UNIQUE | Адрес: `/blog/{slug}` |
| `excerpt` | TEXT NOT NULL DEFAULT '' | Краткое описание |
| `content` | TEXT NOT NULL DEFAULT '' | Текст |
| `status` | TEXT NOT NULL DEFAULT 'draft' | `draft` \| `published` |
| `position` | INTEGER NOT NULL DEFAULT 1 | Порядок сортировки |
| `cover_file_id` | INTEGER NULL → `files(id)` ON DELETE SET NULL | Обложка; NULL — без обложки |
| `created_at` | TEXT NOT NULL | |
| `updated_at` | TEXT NOT NULL | |

Индексы: `idx_posts_status (status, position)`

---

### `pages` — статические страницы

Политика конфиденциальности, обработка персональных данных и подобные
тексты, которые живут отдельно от блога. Набор колонок повторяет `posts`,
отличается адрес: `/pages/{slug}`. Сортировка списка — `position`, затем
заголовок по алфавиту.

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK | |
| `title` | TEXT NOT NULL | Заголовок |
| `slug` | TEXT NOT NULL UNIQUE | Адрес: `/pages/{slug}` |
| `excerpt` | TEXT NOT NULL DEFAULT '' | Краткое описание, оно же `description` страницы |
| `content` | TEXT NOT NULL DEFAULT '' | Текст |
| `status` | TEXT NOT NULL DEFAULT 'draft' | `draft` \| `published` |
| `position` | INTEGER NOT NULL DEFAULT 1 | Порядок сортировки |
| `cover_file_id` | INTEGER NULL → `files(id)` ON DELETE SET NULL | Обложка; NULL — без обложки |
| `created_at` | TEXT NOT NULL | |
| `updated_at` | TEXT NOT NULL | |

Индексы: `idx_pages_status (status, position)`

---

### `files` — загруженные файлы

Общий учёт загрузок всех модулей; его показывает файловый менеджер `/admin/files`
(`.docs/modules/file-manager.md`). Какие колонки сущностей ссылаются на `files.id`,
записано в реестре `FILE_REFERENCES` (`config/files.php`), отдельной таблицы связей нет.
Одна строка — один загруженный исходник со всеми нарезанными версиями.
Пишет сервис `app/services/images.php`, описание — `.docs/modules/images.md`.

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK | |
| `module` | TEXT NOT NULL | Раздел, для которого загружен: `blog`, `pages` |
| `preset` | TEXT NOT NULL DEFAULT '' | Пресет из `config/images.php`: `post_cover`, `page_cover` |
| `original_name` | TEXT NOT NULL DEFAULT '' | Имя файла у пользователя |
| `mime_type` | TEXT NOT NULL | Формат загруженного исходника: `image/jpeg` \| `image/png` \| `image/webp`. Версии всегда WebP |
| `stored_bytes` | INTEGER NOT NULL DEFAULT 0 | Суммарный вес всех версий на диске |
| `variants` | TEXT NOT NULL DEFAULT '{}' | JSON: версия → размер и пути файлов по плотностям |
| `uploaded_by` | INTEGER NULL → `users(id)` ON DELETE SET NULL | Кто загрузил |
| `created_at` | TEXT NOT NULL | Дата загрузки (UTC) |

Индексы: `idx_files_module (module, created_at)`

---

### `users` — пользователи (модуль входа)

Остаётся в проекте. Первый админ создаётся миграцией
`2026_09_20_000100_seed_initial_admin.php` из констант `ADMIN_INITIAL_*`
(`config/app.php`) — один раз и только если таблица пуста.

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK | |
| `email` | TEXT NOT NULL UNIQUE | В нижнем регистре |
| `password_hash` | TEXT NOT NULL | `password_hash()`, `PASSWORD_DEFAULT` |
| `role` | TEXT NOT NULL DEFAULT 'admin' | `admin` — администратор, `user` — покупатель. При регистрации роль `user` указывается явно |
| `created_at` | TEXT NOT NULL | |
| `updated_at` | TEXT NOT NULL | |
| `registration_consent_at` | TEXT NULL | Момент согласия на обработку данных при регистрации, UTC |
| `registration_consent_snapshot` | TEXT NULL | JSON с псевдонимом, заголовком и текстом принятой редакции согласия |
| `profile_name` | TEXT NOT NULL DEFAULT '' | Имя покупателя, до 120 символов |
| `profile_phone` | TEXT NOT NULL DEFAULT '' | Контактный телефон покупателя, необязательный |

Миграция `2026_12_26_160348_add_customer_registration_consent.sql` добавляет два
поля согласия. Обе колонки остаются `NULL` у ранее созданных записей. Новая
регистрация записывает согласие вместе с аккаунтом одним запросом.

### `customer_addresses` — адресная книга покупателя

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK AUTOINCREMENT | Идентификатор адреса |
| `user_id` | INTEGER NOT NULL | → `users.id`, `ON DELETE CASCADE` |
| `address` | TEXT NOT NULL | Полный адрес, от 1 до 300 символов |

Индекс `idx_customer_addresses_user` покрывает выборку адресов владельца.

### `password_resets` — ссылки сброса пароля

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK | |
| `user_id` | INTEGER NOT NULL | → `users.id`, `ON DELETE CASCADE` |
| `token_hash` | TEXT NOT NULL UNIQUE | SHA-256 от токена из письма |
| `expires_at` | TEXT NOT NULL | UTC, `created_at + 60 минут` |
| `used_at` | TEXT NOT NULL DEFAULT '' | Пусто — ссылка не использована |
| `created_at` | TEXT NOT NULL | |

Индексы: `idx_password_resets_user (user_id)`

### `login_attempts` — неудачные попытки входа

| Колонка | Тип | Описание |
|---|---|---|
| `id` | INTEGER PK | |
| `email` | TEXT NOT NULL | Введённый email, в нижнем регистре |
| `ip` | TEXT NOT NULL | `REMOTE_ADDR` |
| `created_at` | TEXT NOT NULL | UTC |

Индексы: `idx_login_attempts_lookup (email, ip, created_at)`.
Записи старше суток удаляются при каждой новой неудачной попытке.

### `settings` — настройки, редактируемые из админки

| Колонка | Тип | Описание |
|---|---|---|
| `key` | TEXT PK | Ключ вида `раздел.имя`, например `mail.smtp_host` |
| `value` | TEXT NOT NULL DEFAULT '' | Значение строкой; типы разбирает сервис раздела |
| `updated_at` | TEXT NOT NULL | UTC, обновляется при каждой записи |

Плоское хранилище «ключ → строка», без схемы на каждое значение.
Смысл ключей знает не модель (`app/models/settings.php`), а сервис
раздела: сейчас это `app/services/mail-settings.php`, ключи `mail.*`
(см. `.docs/integrations/smtp.md`).

Пустой раздел означает «настройки ещё не задавали»: работают умолчания
из `config/`, для почты это выключенный транспорт.

Настройки почты хранятся только здесь — файлов-дублёров у них нет.
Пароль SMTP лежит в открытом виде; защита — закрытый `.htaccess`
доступ к файлу базы. Копия базы (бэкап, выгрузка на локалку) уносит
с собой и пароль, и рабочий почтовый сервер.

---

### `newsletter_subscriptions` — подписки на рассылку

| Колонка | Назначение |
|---|---|
| `id` | Идентификатор подписки |
| `email` | Уникальный адрес в нижнем регистре |
| `topic_mask` | Биты тем. 1 — техника, 2 — охота, 4 — рыбалка, 8 — туризм |
| `personal_consent_version` | Версия согласия на обработку данных с учётом политики |
| `mailing_consent_version` | Версия согласия на получение рассылки |
| `consent_at` | Время принятия двух согласий в UTC |
| `unsubscribe_token` | Уникальный токен для индивидуальной ссылки |
| `unsubscribed_at` | Время отписки в UTC. `NULL` означает активную подписку |

### `newsletter_deliveries` — принятые SMTP письма

| Колонка | Назначение |
|---|---|
| `issue` | Идентификатор выпуска |
| `subscription_id` | Подписка из `newsletter_subscriptions` |
| `sent_at` | Время приёма письма SMTP в UTC |

Составной ключ выпуска и подписки позволяет пропускать уже отправленные
письма при повторном запуске выпуска.

## Связи

```
files  1 ── n posts             posts.cover_file_id → files.id      ON DELETE SET NULL
users  1 ── n files             files.uploaded_by   → users.id      ON DELETE SET NULL
users  1 ── n password_resets   password_resets.user_id → users.id  ON DELETE CASCADE
orders 1 ── n order_items      order_items.order_id → orders.id    ON DELETE CASCADE
newsletter_subscriptions 1 ── n newsletter_deliveries   newsletter_deliveries.subscription_id → newsletter_subscriptions.id ON DELETE CASCADE
users  1 ── n orders           orders.customer_user_id → users.id ON DELETE SET NULL
orders 1 ── n order_status_history order_status_history.order_id → orders.id ON DELETE CASCADE
users  1 ── n order_status_history order_status_history.admin_user_id → users.id ON DELETE SET NULL
```

`login_attempts` и `settings` ни с чем не связаны: первая пишет email строкой,
а не ссылкой на `users` (попытки входа бывают и под несуществующим адресом),
вторая — плоское хранилище «ключ → строка».

Связь «сущность → файл» внешним ключом не исчерпывается: каждая такая колонка
дополнительно перечисляется в реестре `FILE_REFERENCES` (`config/files.php`),
иначе файловый менеджер сочтёт файл неиспользуемым и разрешит удалить.

---

## Таблица schema_migrations

Служебная таблица раннера миграций. К данным проекта отношения не имеет,
поэтому вынесена из раздела «Таблицы».

| Колонка | Тип | Назначение |
|---|---|---|
| `filename` | `TEXT PRIMARY KEY` | имя применённого файла миграции |
| `checksum` | `TEXT` | sha256 содержимого на момент применения |
| `applied_at` | `TEXT` | когда применена |

На базе, которая уже содержит схему (перенесена с рабочего сервера, отдана
разработчику готовой), файлы отмечаются применёнными без выполнения:
`php migrate.php --baseline`. Делается один раз.
