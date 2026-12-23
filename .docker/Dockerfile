##################
# STAGE 0 : BASE #
##################
FROM php:8.5-fpm AS base

## Install dependencies
RUN --mount=type=bind,from=ghcr.io/php/pie:bin,source=/pie,target=/usr/local/bin/pie \
	apt-get --allow-releaseinfo-change update \
	&& apt-get install -y git rsync zip libpq-dev libicu-dev libgmp-dev \
	# Install pdo & pgsql
	&& docker-php-ext-install pdo_pgsql \
	# Install intl
	&& docker-php-ext-configure intl \
	&& docker-php-ext-install intl \
	# Install redis
	&& pie install phpredis/phpredis \
	&& docker-php-ext-enable redis

## Add the entrypoint script
ADD .docker/conf/php/php.ini /usr/local/etc/php/php.ini
ADD .docker/entrypoint.sh /entrypoint.sh

WORKDIR /var/www/les_editions_lunaires

# Copy App files
COPY composer.json composer.lock symfony.lock .env* ./
COPY assets assets /
COPY bin bin/
COPY config config/
COPY public public/
COPY src src/
COPY templates templates/

## Create empty var cache and var log directory
RUN mkdir -p /var/www/les_editions_lunaires/var/cache /var/www/les_editions_lunaires/var/log

ENTRYPOINT ["/entrypoint.sh"]
CMD ["php-fpm", "-F"]

###################
# STAGE 1 : BUILD #
###################
FROM base as build

## Install composer 2
ADD ["https://getcomposer.org/installer", "https://composer.github.io/installer.sig", "./"]
RUN php ./installer --2 --install-dir="/usr/local/bin/" --filename="composer" && rm -f installer installer.sig
RUN mkdir -p /var/www/.composer/cache && chown -R www-data /var/www/.composer

CMD ["php-fpm", "-F"]

####################
### STAGE 2: Dev ###
####################

FROM build as dev

RUN --mount=type=bind,from=ghcr.io/php/pie:bin,source=/pie,target=/usr/local/bin/pie \
    apt-get update && apt-get install -y --no-install-recommends gcc libc6-dev \
    && pie install xdebug/xdebug && docker-php-ext-enable xdebug

# installing project
ENV APP_ENV=dev
ENV APP_ENV ${APP_ENV}
ENV OPCACHE_ENABLE=off

CMD ["php-fpm", "-F"]
