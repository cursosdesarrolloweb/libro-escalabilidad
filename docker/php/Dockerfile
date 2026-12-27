FROM php:8.5-fpm

COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql pcntl redis zip intl bcmath \
    && apt-get update \
    && apt-get install -y --no-install-recommends git unzip procps \
    && rm -rf /var/lib/apt/lists/* \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && sed -i 's/^access.log/;access.log/' /usr/local/etc/php-fpm.d/docker.conf
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY php-fpm.conf /usr/local/etc/php-fpm.d/zz-app.conf
COPY start.sh /usr/local/bin/start
COPY bashrc /root/.bashrc
RUN useradd -m -u 1000 -s /bin/bash app && chmod +x /usr/local/bin/start
COPY bashrc /home/app/.bashrc

WORKDIR /var/www/html
ENTRYPOINT ["start"]
CMD []
