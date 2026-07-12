#!/usr/bin/env bash

set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${PROJECT_ROOT}"

if [[ ! -f .env ]]; then
    echo "Missing .env. Run ./bin/setup.sh first."
    exit 1
fi

wp() {
    docker compose run --rm wpcli "$@"
}

ensure_term() {
    local taxonomy="$1"
    local name="$2"
    local slug="$3"

    if ! wp term get "${taxonomy}" "${slug}" --by=slug >/dev/null 2>&1; then
        wp term create "${taxonomy}" "${name}" --slug="${slug}" >/dev/null
    fi
}

create_company() {
    local title="$1"
    local country="$2"
    local activity="$3"
    local description="$4"
    local website="$5"

    local existing_id
    existing_id="$(wp post list --post_type=company --name="${title}" --field=ID --format=ids 2>/dev/null || true)"

    if [[ -n "${existing_id}" ]]; then
        echo "Skipping existing company: ${title}"
        return
    fi

    local post_id
    post_id="$(wp post create \
        --post_type=company \
        --post_status=publish \
        --post_title="${title}" \
        --porcelain)"

    wp post term set "${post_id}" company_country "${country}" --by=slug >/dev/null
    wp post term set "${post_id}" company_activity "${activity}" --by=slug >/dev/null

    wp post meta update "${post_id}" company_description "${description}" >/dev/null
    wp post meta update "${post_id}" _company_description field_company_description >/dev/null
    wp post meta update "${post_id}" company_website "${website}" >/dev/null
    wp post meta update "${post_id}" _company_website field_company_website >/dev/null

    echo "Created: ${title}"
}

ensure_term company_country "Германия" germany
ensure_term company_country "Япония" japan
ensure_term company_country "Казахстан" kazakhstan
ensure_term company_country "США" usa

ensure_term company_activity "Технологии" technology
ensure_term company_activity "Автомобилестроение" automotive
ensure_term company_activity "Финансы" finance
ensure_term company_activity "Логистика" logistics

create_company \
    "Nordlicht Systems" \
    germany \
    technology \
    "Разрабатывает корпоративные цифровые продукты и облачные платформы." \
    "https://example.com/nordlicht"

create_company \
    "Sakura Mobility" \
    japan \
    automotive \
    "Производитель решений для городской мобильности и электротранспорта." \
    "https://example.com/sakura"

create_company \
    "Steppe Finance" \
    kazakhstan \
    finance \
    "Финтех-компания, создающая сервисы для малого и среднего бизнеса." \
    "https://example.com/steppe"

create_company \
    "Atlas Route" \
    usa \
    logistics \
    "Платформа управления международной логистикой и цепочками поставок." \
    "https://example.com/atlas"

wp rewrite flush >/dev/null

echo "Demo content is ready at /companies/."
