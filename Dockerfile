FROM dunglas/frankenphp:php8.6-alpine AS base
# Add the extensions that your project needs, such as pdo_mysql or pdo_pgsql
RUN install-php-extensions mbstring

FROM base AS build
RUN install-php-extensions @composer
COPY . .
RUN composer install --no-dev --no-interaction --no-progress

FROM base
# Without the right to use ports below 1024, which this port does not need
RUN setcap -r /usr/local/bin/frankenphp && apk upgrade --no-cache && adduser -D -u 1000 app
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr \
    SESSION_DRIVER=file CACHE_STORE=file QUEUE_CONNECTION=sync \
    SERVER_NAME=:8080 XDG_CONFIG_HOME=/tmp XDG_DATA_HOME=/tmp
COPY --from=build /app .
RUN chown -R app storage
USER app
EXPOSE 8080
HEALTHCHECK CMD ["wget", "-qO", "/dev/null", "http://127.0.0.1:8080/up"]
CMD ["./docker-start.sh"]
