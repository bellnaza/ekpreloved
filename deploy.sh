#!/usr/bin/env bash
# EK Preloved: update the live site on cPanel. Run from the project folder in cPanel → Terminal:
#   bash deploy.sh
# Set PHP if cPanel's default `php` is older than 8.3, e.g.  PHP=/opt/cpanel/ea-php84/root/usr/bin/php bash deploy.sh
set -euo pipefail
PHP="${PHP:-php}"
COMPOSER="${COMPOSER:-composer}"

cd "$(dirname "$0")"
[ -f .env ] || { echo "Missing .env: copy .env.production.example to .env and fill it in first."; exit 1; }

"$PHP" artisan down --retry=30 || true
git pull --ff-only
"$COMPOSER" install --no-dev --optimize-autoloader --no-interaction
"$PHP" artisan migrate --force
"$PHP" artisan storage:link 2>/dev/null || true
"$PHP" artisan filament:assets
"$PHP" artisan optimize:clear
"$PHP" artisan optimize
"$PHP" artisan filament:optimize
"$PHP" artisan up
echo "EK Preloved is live: $("$PHP" artisan tinker --execute 'echo config("app.url");' 2>/dev/null)"
