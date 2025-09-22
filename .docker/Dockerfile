FROM composer:latest AS composer
FROM php:8.3-fpm AS app

RUN apt-get update && apt-get install -y libffi-dev libopendkim11 libopendkim-dev git && \
    docker-php-ext-install ffi

COPY --from=composer /usr/bin/composer /usr/local/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_MEMORY_LIMIT=-1
