#!/usr/bin/env bash
# Pemakaian: bash setup.sh [nama-folder-proyek]
# Membuat proyek Laravel 13 baru, menyalin file FundFlow, mengatur MySQL, migrasi + seed.
set -e
APP="${1:-fundflow-app}"
SRC="$(cd "$(dirname "$0")" && pwd)"

composer create-project laravel/laravel "$APP" "^13.0"
for d in app bootstrap database public resources routes tests; do
  mkdir -p "$APP/$d"
  cp -R "$SRC/$d/." "$APP/$d/"
done

cd "$APP"
sed -i.bak -E 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/; s/^# ?DB_HOST=.*/DB_HOST=127.0.0.1/; s/^# ?DB_PORT=.*/DB_PORT=3306/; s/^# ?DB_DATABASE=.*/DB_DATABASE=fundflow/; s/^# ?DB_USERNAME=.*/DB_USERNAME=root/; s/^# ?DB_PASSWORD=.*/DB_PASSWORD=/' .env && rm -f .env.bak
sed -i.bak -E 's/^APP_NAME=.*/APP_NAME=FundFlow/; s/^APP_LOCALE=.*/APP_LOCALE=id/' .env && rm -f .env.bak

echo ""
echo ">> Pastikan MySQL berjalan & database 'fundflow' sudah dibuat (lihat README langkah 4)."
read -r -p "Lanjut migrate + seed sekarang? [y/N] " ans
if [[ "$ans" =~ ^[Yy]$ ]]; then
  php artisan migrate:fresh --seed
  echo ">> Selesai. Jalankan: cd $APP && php artisan serve"
fi
