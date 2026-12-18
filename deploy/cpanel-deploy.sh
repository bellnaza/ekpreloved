#!/usr/bin/env bash
# Deploys EK Preloved from the cPanel git clone into the subdomain folder.
# Usage (called by .cpanel.yml): bash deploy/cpanel-deploy.sh /home/USER/public_html/SUBDOMAIN
set -euo pipefail

DEPLOYPATH="${1:?Usage: cpanel-deploy.sh <public folder>}"
APP="$(cd "$(dirname "$0")/.." && pwd)"
cd "$APP"

# This server's PHP (/usr/local/bin/php) and cPanel Composer, falling back to PATH.
PHP="${PHP:-/usr/local/bin/php}"
[ -x "$PHP" ] || PHP="$(command -v php)"
# Composer: first one found of ~/bin/composer, ~/composer.phar, cPanel's, or PATH.
COMPOSER_BIN=""
for c in "$HOME/bin/composer" "$HOME/composer.phar" /opt/cpanel/composer/bin/composer "$(command -v composer || true)"; do
    [ -n "$c" ] && [ -f "$c" ] && { COMPOSER_BIN="$c"; break; }
done
[ -n "$COMPOSER_BIN" ] || { echo "Composer not found. Install it to ~/bin/composer (see docs)."; exit 1; }
COMPOSER=("$PHP" "$COMPOSER_BIN")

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
rm -f "$DEPLOYPATH/hot"
sed "s|__APP__|$APP|g" deploy/public-index.php > "$DEPLOYPATH/index.php"
# Uploaded photos: a real folder when PUBLIC_STORAGE_PATH points there (no symlink needed),
# otherwise a symlink to the app's storage.
if [ -d "$DEPLOYPATH/storage" ] && [ ! -L "$DEPLOYPATH/storage" ]; then
    echo "  photos folder: $DEPLOYPATH/storage (real folder)"
else
    rm -f "$DEPLOYPATH/storage"
    ln -s "$APP/storage/app/public" "$DEPLOYPATH/storage"
fi

echo "✓ EK Preloved deployed from $APP"
