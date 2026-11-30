FROM php:8.4.27-fpm

ARG APP_VERSION=dev
ENV APP_VERSION=${APP_VERSION}

ARG ERROR_FOLDER=/var/log/error
ENV ERROR_FOLDER=${ERROR_FOLDER}
RUN mkdir ${ERROR_FOLDER}

WORKDIR /var/www/html

RUN apt-get update
RUN apt-get install -y --no-install-recommends \
    apt-utils

RUN apt-get install -y \
    zlib1g-dev \
    libzip-dev \
    unzip \
    libpng-dev \
    libpq-dev \
    libxml2-dev \
    libicu-dev

RUN docker-php-ext-install pdo pdo_pgsql pgsql gd intl zip opcache
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN pecl install redis-6.3.0 \
    && docker-php-ext-enable redis

RUN chown www-data:www-data ${ERROR_FOLDER} && chmod 755 -R ${ERROR_FOLDER}
RUN apt-get clean && rm -rf /var/lib/apt/lists/*