#!/bin/bash

set -e

# If the script is run with sudo, UID is 0. This is an issue when running
# "usermod -u $WEB_UID www-data" in the web container.
# In this case assign WEB_UID to 1000
[[ $UID == 0 ]] && export WEB_UID=1000 || export WEB_UID=$UID

if command -v podman >/dev/null 2>&1; then
    RUNTIME="podman"
    COMPOSE_CMD=(podman compose)
elif command -v docker >/dev/null 2>&1; then
    RUNTIME="docker"
    if docker compose version >/dev/null 2>&1; then
        COMPOSE_CMD=(docker compose)
    else
        COMPOSE_CMD=(docker-compose)
    fi
else
    echo "Error: neither podman nor docker is installed." >&2
    exit 1
fi

echo "Runtime: $RUNTIME"
echo "COMPOSE: $COMPOSE_CMD"

$RUNTIME build --no-cache --tag=trackhub-web ./docker/web/
"${COMPOSE_CMD[@]}" -p track build --no-cache

if [[ "$1" == "-p" ]]; then
    "${COMPOSE_CMD[@]}" -p track -f docker-compose.yml -f docker-compose-prod.yml build
    "${COMPOSE_CMD[@]}" -p track -f docker-compose.yml -f docker-compose-prod.yml up
    exit
fi

if [ $# -eq 0 ]
  then
    "${COMPOSE_CMD[@]}" -p track build --no-cache
    "${COMPOSE_CMD[@]}" -p track up
else
  "${COMPOSE_CMD[@]}" -p track "$@"
fi
