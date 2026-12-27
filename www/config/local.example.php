<?php

// Тест-драйв. Названия для списков, адрес менеджера и документы согласуются до запуска.
// define('TEST_DRIVE_ENABLED', true);
// define('TEST_DRIVE_MODELS', []);
// При необходимости ограничить список из config/storefront-cities.php.
// define('TEST_DRIVE_CITIES', ['Екатеринбург']);
// define('TEST_DRIVE_MANAGER_EMAIL', '');

// Подписка на рассылку. Включить после согласования документов, SMTP и отправителя.
// define('NEWSLETTER_ENABLED', true);

// Адресный расчёт ПЭК. Включение и формат упаковки описаны в .docs/integrations/pek.md.
// define('PEK_API_LOGIN', '');
// define('PEK_API_KEY', '');
// define('PEK_SENDER_WAREHOUSE_ID', '');
// define('PEK_PARCEL_PACKAGES', []);

/*
Шаблон локальных настроек. Скопировать в config/local.php и заполнить:

    cp config/local.example.php config/local.php

config/local.php в git не попадает — здесь живёт то, что отличается
между локалкой и продакшеном и не должно попасть в репозиторий.

Почты здесь нет: SMTP настраивается в админке, раздел /admin/smtp,
и хранится в базе. Единственный источник правды — таблица settings
(см. .docs/integrations/smtp.md).
*/

/*
Адрес сайта для ссылок в письмах (сброс пароля). На сервере — обязательно,
реальный адрес с https и слэшем на конце. Локально можно не задавать.
*/
// define('SITE_URL', 'https://example.com/');

// Ключ страницы проверки сервера — .docs/app/deployment.md
define('SERVER_CHECK_KEY', 'замените-на-случайный-ключ-не-короче-16-символов');

// Ключ страницы миграций — .docs/app/deployment.md
define('MIGRATE_KEY', 'замените-на-случайный-ключ-не-короче-16-символов');
