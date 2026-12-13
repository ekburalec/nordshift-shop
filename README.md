# PHP + Apache + SQLite

Окружение для PHP-проекта: Apache и PHP 8.3 в одном контейнере (`sdd-web`)
и Mailpit — локальный почтовый ящик (`sdd-mailpit`).
База — SQLite: это файл внутри проекта (`www/database/`), отдельного
сервера БД нет. Никакого MySQL, Redis, phpMyAdmin и HTTPS.

## Что где лежит

| Путь | Что это |
|---|---|
| `www/` | **Твой проект.** Всё, что здесь, отдаётся сайтом |
| `.env` | Настройки: порты сайта и Mailpit, имя проекта, пути |
| `Dockerfile` | Из чего собирается контейнер (PHP + расширения + Composer) |
| `docker-compose.yml` | Как запускаются контейнеры: `webserver` (сайт) и `mailpit` (почта) |
| `config/php/php.ini` | Настройки PHP (лимиты, показ ошибок) |
| `config/vhosts/default.conf` | Настройки Apache (корень сайта) |
| `logs/apache2/` | Логи Apache (`error.log`, `access.log`) |
| Mailpit | Локальный почтовый ящик для писем сайта: http://localhost:8026 (см. ниже) |

## Запуск

Все команды выполняются **из этой папки** (`DOCKER/php-sdd`).

Первый запуск (сборка образа, займёт несколько минут):

```bash
docker compose up -d --build
```

Дальше сайт открывается по адресу: **http://localhost:8086**,
письма сайта — в Mailpit: **http://localhost:8026**

Остановить:

```bash
docker compose down
```

Запустить снова (уже без сборки, быстро):

```bash
docker compose up -d
```

Посмотреть логи Apache/PHP:

```bash
docker compose logs -f webserver
```

Без `webserver` в конце — логи обоих контейнеров вперемешку.

## Как разместить свой проект

Просто скопируй файлы проекта в папку `www/`. Перезапускать контейнер не нужно —
папка примонтирована, изменения видны сразу.

Если у проекта точка входа в подпапке (частый случай — `public/`), поменяй в
`config/vhosts/default.conf` обе строки с путём:

```
DocumentRoot /var/www/html/public
<Directory /var/www/html/public>
```

и перезапусти: `docker compose restart`

## Порт

Порт сайта задаётся в `.env` строкой `HOST_PORT=8086`. Взят нестандартный,
чтобы не конфликтовать с `docker-compose-lamp` (там 81 и 444). Если 8086 занят —
поставь любой другой, например 8087, и выполни `docker compose up -d`.

Порт Mailpit — там же, `MAILPIT_UI_PORT=8026` (подробнее — в разделе про Mailpit).

## Composer

Composer уже установлен внутри контейнера:

```bash
docker compose exec webserver composer install
```

Зайти внутрь контейнера в консоль:

```bash
docker compose exec webserver bash
```

## Mailpit — локальная почта

Второй контейнер (`sdd-mailpit`, сервис `mailpit` в `docker-compose.yml`) —
почтовый ящик-заглушка. Сайт отправляет в него письма по SMTP, как в настоящий
почтовый сервер, а Mailpit их просто собирает и показывает. **Наружу ничего не
уходит** — можно смело слать письма на любые адреса.

Поднимается вместе с сайтом той же командой `docker compose up -d`.

### Где смотреть письма

Открой в браузере: **http://localhost:8026**

Там список всех писем. Письмо открывается кликом: вкладки «Text» / «HTML» — как его
увидит получатель, «Headers» и «Raw» — заголовки и исходник. Ссылки в письмах
(например, сброс пароля) рабочие — по ним можно переходить.

### Порты

| Порт | Где | Зачем |
|---|---|---|
| `8026` | на твоём Mac | веб-интерфейс, задаётся в `.env` строкой `MAILPIT_UI_PORT=8026` |
| `1025` | только внутри Docker | SMTP, сюда шлёт письма сайт; с Mac не открывается |

Порт 8026 занят — поставь в `.env` другой, например `MAILPIT_UI_PORT=8027`,
и выполни `docker compose up -d`.

### Как сайт шлёт письма в Mailpit

Настройки почты — в проекте, в `www/config/local.php` (шаблон — `www/config/local.example.php`,
вариант 1). Для Mailpit:

| Настройка | Значение |
|---|---|
| `MAIL_TRANSPORT_ENABLED` | `true` |
| `SMTP_HOST` | `mailpit` — имя сервиса, не `localhost` |
| `SMTP_PORT` | `1025` |
| `SMTP_ENCRYPTION` | `''` (без шифрования) |
| `SMTP_USERNAME` / `SMTP_PASSWORD` | пустые |

Если транспорт в проекте выключен, в Mailpit ничего не придёт — письма тогда
лежат только в файлах `www/storage/mail-log/`. Подробно — `www/.docs/integrations/smtp.md`.

### Полезные команды

Логи Mailpit (видно, принял ли он письмо):

```bash
docker compose logs -f mailpit
```

Перезапустить только Mailpit:

```bash
docker compose restart mailpit
```

Письма хранятся в памяти контейнера: после `docker compose down` или
перезапуска ящик пустой. Очистить вручную — кнопка «Delete all» в интерфейсе.

## Версия PHP и обновления безопасности

Версия PHP закреплена точно в первой строке `Dockerfile`:
`FROM php:8.3.36-apache-bookworm`. Сейчас это 8.3.36 — security-релиз
от 21.10.2026 (CVE-2026-109618, CVE-2026-109619).

Когда выходит новый патч PHP (новости — https://www.php.net/archive/),
поменяй номер в `FROM` на новый и пересобери образ с `--pull`:

```bash
docker compose build --pull webserver && docker compose up -d
docker compose exec webserver php -v
```

## Установленные PHP-расширения

gd, intl, zip, mbstring, curl, bcmath, exif, calendar, opcache.

Если проекту нужно что-то ещё (например `pdo_mysql`, `redis`, `imagick`) —
допиши в `Dockerfile` и пересобери: `docker compose up -d --build`.
