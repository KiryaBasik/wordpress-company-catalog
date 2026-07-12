#!/usr/bin/env bash

set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${PROJECT_ROOT}"

if [[ ! -f .env ]]; then
    cp .env.example .env
fi

set -a
# shellcheck disable=SC1091
source .env
set +a

docker compose up -d db wordpress

echo "Waiting for WordPress files..."
until docker compose run --rm wpcli core version >/dev/null 2>&1; do
    sleep 2
done

if ! docker compose run --rm wpcli core is-installed >/dev/null 2>&1; then
    docker compose run --rm wpcli core install \
        --url="${WP_URL}" \
        --title="${WP_TITLE}" \
        --admin_user="${WP_ADMIN_USER}" \
        --admin_password="${WP_ADMIN_PASSWORD}" \
        --admin_email="${WP_ADMIN_EMAIL}" \
        --skip-email
fi

docker compose run --rm wpcli plugin install advanced-custom-fields --activate
docker compose run --rm wpcli plugin activate company-catalog
docker compose run --rm wpcli theme activate company-directory
docker compose run --rm wpcli rewrite structure '/%postname%/' --hard
docker compose run --rm wpcli rewrite flush --hard

echo
echo "WordPress is ready:"
echo "Site: ${WP_URL}"
echo "Admin: ${WP_URL}/wp-admin"
echo "Login: ${WP_ADMIN_USER}"
