FROM php:8.3-fpm-alpine

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# PHP extensions:
# - pdo_pgsql: PostgreSQL access through PDO (database stage)
# - opcache:   bytecode cache
# Add more (e.g. gd for image uploads) when a feature needs them.
RUN apk add --no-cache postgresql-libs \
    && apk add --no-cache --virtual .build-deps \
        postgresql-dev \
        $PHPIZE_DEPS \
    && docker-php-ext-install -j"$(nproc)" \
        opcache \
        pdo_pgsql \
    && apk del .build-deps

# Application PHP settings. Raise the upload limits when file uploads are implemented.
RUN { \
      echo 'memory_limit = 256M'; \
      echo 'upload_max_filesize = 8M'; \
      echo 'post_max_size = 10M'; \
      echo 'max_file_uploads = 20'; \
    } > /usr/local/etc/php/conf.d/app.ini

# No COPY of the source: the project is mounted as a volume at /app (docker-compose.yaml).
