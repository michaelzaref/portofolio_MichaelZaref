FROM webdevops/php-nginx:8.3

ENV WEB_DOCUMENT_ROOT=/app/public
ENV WEB_DOCUMENT_INDEX=index.php
ENV PHP_DISPLAY_ERRORS=0
ENV PHP_MEMORY_LIMIT=256M

WORKDIR /app

COPY --chown=application:application . /app

RUN mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache \
    && chown -R application:application storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache
