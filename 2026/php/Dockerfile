FROM php:8.6-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libonig-dev \
    && docker-php-ext-install mbstring \
    && rm -rf /var/lib/apt/lists/*

RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini" \
    && echo "memory_limit=-1" > "$PHP_INI_DIR/conf.d/zz-dev.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
