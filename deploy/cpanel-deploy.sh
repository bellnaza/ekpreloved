# This server's PHP (cPanel), falling back to whatever is on PATH.
PHP="${PHP:-/usr/local/bin/php}"
[ -x "$PHP" ] || PHP="$(command -v php)"#!/usr/bin/env bash
# Deploys EK Preloved from the cPanel git clone into the subdomain folder.
# Usage (called by .cpanel.yml): bash deploy/cpanel-deploy.sh /home/USER/public_html/SUBDOMAIN
set -euo pipefail

DEPLOYPATH="${1:?Usage: cpanel-deploy.sh <public folder>}"
APP="$(cd "$(dirname "$0")/.." && pwd)"
cd "$APP"

# cPanel's PHP 8.4 and Composer, falling back to whatever is on PATH.
PHP="${PHP:-/opt/cpanel/ea-php84/root/usr/bin/php}"
[ -x "$PHP" ] || PHP="$(command -v php)"
if [ -x /opt/cpanel/composer/bin/composer ]; then COMPOSER=("$PHP" /opt/cpanel/composer/bin/composer); else COMPOSER=(composer); fi

if [ ! -f .env ]; then
    echo "First deploy: create $APP/.env from .env.production.example, then deploy again."
    exit 1
fi

echo "→ Installing PHP packages"
"${COMPOSER[@]}" install --no-dev --optimize-autoloader --no-interaction --no-progress

"$PHP" artisan down --retry=30 || true
trap '"$PHP" artisan up >/dev/null 2>&1 || true' EXIT   # never leave the site in maintenance mode

echo "→ Database"
"$PHP" artisan migrate --force

echo "→ Caches and admin assets"
"$PHP" artisan filament:assets
"$PHP" artisan optimize:clear
"$PHP" artisan optimize
"$PHP" artisan filament:optimize

echo "→ Publishing public files to $DEPLOYPATH"
mkdir -p "$DEPLOYPATH"
/bin/cp -R public/. "$DEPLOYPATH/"
rm -f "$DEPLOYPATH/hot" "$DEPLOYPATH/storage"
sed "s|__APP__|$APP|g" deploy/public-index.php > "$DEPLOYPATH/index.php"
ln -s "$APP/storage/app/public" "$DEPLOYPATH/storage"   # uploaded item photos

echo "✓ EK Preloved deployed from $APP"
