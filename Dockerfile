# Версия PHP закреплена точно (а не плавающий тег 8.3), чтобы пересборка
# не подхватывала старый закэшированный образ.
# 8.3.36 — security-релиз от 21.10.2026: CVE-2026-109618, CVE-2026-109619 (RCE).
# https://www.php.net/archive/2026.php#2026-10-21-5
FROM php:8.3.36-apache-bookworm

ARG DEBIAN_FRONTEND=noninteractive

# Базовые утилиты и библиотеки, нужные для сборки PHP-расширений
RUN apt-get -y update && \
    apt-get -y --no-install-recommends install \
        nano \
        wget \
        curl \
        git \
        unzip \
        zip \
        openssl \
        libzip-dev \
        libicu-dev \
        libonig-dev \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev && \
    rm -rf /var/lib/apt/lists/*

# Часто используемые PHP-расширения
RUN docker-php-ext-configure gd --enable-gd --with-freetype --with-jpeg --with-webp && \
    docker-php-ext-install -j"$(nproc)" \
        gd \
        intl \
        zip \
        mbstring \
        curl \
        bcmath \
        exif \
        calendar \
        opcache

# Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Модули Apache: ЧПУ-ссылки (.htaccess RewriteRule) и заголовки
RUN a2enmod rewrite headers
