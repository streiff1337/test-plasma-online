#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
[ ! -e .env ] || exit 0

umask 077
password=$(openssl rand -hex 32)
root_password=$(openssl rand -hex 32)
sed -e "s/^DB_PASSWORD=.*/DB_PASSWORD=$password/" \
    -e "s/^MYSQL_ROOT_PASSWORD=.*/MYSQL_ROOT_PASSWORD=$root_password/" .env.example > .env
