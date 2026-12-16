#!/usr/bin/env bash
#
# Boots a published Bagisto image with this package installed, for the Playwright suite.
#
# Required: BAGISTO_IMAGE   e.g. webkul/bagisto:2.5.2-nginx-mysql
# Optional: BAGISTO_CONTAINER (bagisto), BAGISTO_PORT (8080),
#           PACKAGE_DIR (the repository root), PACKAGE_VERSION (2.5.2)
#
# Mailpit shares the container's network, so the mail the image sends to 127.0.0.1:2525 is
# accepted without changing any Bagisto setting. QUEUE_CONNECTION=sync sends mail and reindexes
# prices before the tests check them.

set -euo pipefail

: "${BAGISTO_IMAGE:?Set BAGISTO_IMAGE, e.g. webkul/bagisto:2.5.2-nginx-mysql}"

CONTAINER="${BAGISTO_CONTAINER:-bagisto}"
PORT="${BAGISTO_PORT:-8080}"
APP_URL="http://127.0.0.1:${PORT}"
PACKAGE_DIR="${PACKAGE_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)}"
PACKAGE_VERSION="${PACKAGE_VERSION:-2.5.2}"
PACKAGE_NAME=bagisto/laravel-delivery-time-slot
PACKAGE_MOUNT=/opt/delivery-time-slot
APP_DIR=/var/www/bagisto

in_app() {
    docker exec -w "${APP_DIR}" "${CONTAINER}" "$@"
}

wait_for() {
    curl --silent --fail --output /dev/null \
        --retry 60 --retry-delay 2 --retry-all-errors \
        "$1"
}

echo "::group::Start Bagisto Image (${BAGISTO_IMAGE})"
docker run -d \
    --name "${CONTAINER}" \
    -p "${PORT}:80" \
    -e APP_URL="${APP_URL}" \
    -e QUEUE_CONNECTION=sync \
    "${BAGISTO_IMAGE}"

docker run -d \
    --name "${CONTAINER}-mailpit" \
    --network "container:${CONTAINER}" \
    -e MP_SMTP_BIND_ADDR=0.0.0.0:2525 \
    axllent/mailpit

wait_for "${APP_URL}/"
echo "::endgroup::"

echo "::group::Install Package (${PACKAGE_VERSION})"
docker exec "${CONTAINER}" mkdir -p "${PACKAGE_MOUNT}"

tar -C "${PACKAGE_DIR}" \
    --exclude=./.git \
    --exclude=./node_modules \
    --exclude=./tests \
    -cf - . | docker exec -i "${CONTAINER}" tar -C "${PACKAGE_MOUNT}" -xf -

in_app composer config repositories.delivery-time-slot \
    "{\"type\":\"path\",\"url\":\"${PACKAGE_MOUNT}\",\"options\":{\"symlink\":true,\"versions\":{\"${PACKAGE_NAME}\":\"${PACKAGE_VERSION}\"}}}"

in_app composer require "${PACKAGE_NAME}:${PACKAGE_VERSION}" \
    --update-no-dev --no-interaction --no-progress

in_app sed -i \
    's/^];$/    Webkul\\DeliveryTimeSlot\\Providers\\DeliveryTimeSlotServiceProvider::class,\n];/' \
    bootstrap/providers.php

in_app grep -q 'DeliveryTimeSlotServiceProvider' bootstrap/providers.php

in_app php artisan optimize:clear --no-interaction
in_app php artisan delivery-time-slot:install --no-interaction
in_app chown -R www-data:www-data storage bootstrap/cache
echo "::endgroup::"

# The image's opcache never revalidates the files the install changed.
echo "::group::Reload PHP Runtime"
docker exec "${CONTAINER}" sh -c \
    'for program in php-fpm apache2 lsphp openlitespeed; do
        if supervisorctl status "$program" >/dev/null 2>&1; then
            supervisorctl restart "$program";
        fi;
    done'

wait_for "${APP_URL}/admin/login"
echo "::endgroup::"

echo "Bagisto is ready at ${APP_URL} with ${PACKAGE_NAME} ${PACKAGE_VERSION}."
