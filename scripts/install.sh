#!/usr/bin/env bash
# Menyalin overlay ke proyek Laravel 12 yang baru dibuat. Memberi backup (.bak) pada file yang ditimpa.
set -euo pipefail
TARGET="${1:?Pemakaian: bash scripts/install.sh /path/ke/proyek-laravel}"
SRC="$(cd "$(dirname "$0")/.." && pwd)"
[ -f "$TARGET/artisan" ] || { echo "Bukan proyek Laravel: $TARGET"; exit 1; }

for f in bootstrap/app.php bootstrap/providers.php routes/web.php app/Models/User.php app/Providers/AppServiceProvider.php \
         database/factories/UserFactory.php database/seeders/DatabaseSeeder.php resources/css/app.css resources/js/app.js \
         vite.config.js tests/TestCase.php tests/Pest.php; do
  [ -f "$TARGET/$f" ] && cp "$TARGET/$f" "$TARGET/$f.bak"
done
for d in app bootstrap database resources routes tests docs; do
  mkdir -p "$TARGET/$d"; cp -R "$SRC/$d/." "$TARGET/$d/"
done
cp "$SRC/vite.config.js" "$TARGET/vite.config.js"
cp "$SRC/.env.example.append" "$TARGET/.env.example.append"
# Migration users/notifications bawaan Laravel: notifications dibuat oleh overlay, hapus duplikat bila ada.
ls "$TARGET"/database/migrations | grep -q 'create_notifications_table' && \
  [ "$(ls "$TARGET"/database/migrations | grep -c 'create_notifications_table')" -gt 1 ] && echo "PERINGATAN: ada >1 migration notifications, hapus salah satu."
echo "Overlay terpasang. Lanjutkan: .env, php artisan migrate --seed, npm install laravel-echo pusher-js && npm run build"
