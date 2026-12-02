#!/usr/bin/env bash
# Jalankan dari root proyek: bash scripts/prepare-production.sh
# Sebelum menjalankan: atur .env produksi dan unggah public/build hasil npm run build.
set -euo pipefail

cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.."
test -f artisan && test -f composer.json
if [ ! -f .env ]; then
    echo 'Siapkan .env produksi terlebih dahulu.' >&2
    exit 1
fi
if [ ! -f public/build/manifest.json ]; then
    echo 'Jalankan npm ci && npm run build, atau unggah public/build dari komputer lokal.' >&2
    exit 1
fi

# Hapus penanda Vite lokal dan cache bootstrap dari mesin sebelumnya.
rm -f -- public/hot public/fonts-manifest.dev.json
find bootstrap/cache -maxdepth 1 -type f -name '*.php' -delete
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
php artisan optimize:clear

# --force mengganti symlink lama; direktori gambar asli tetap disimpan.
# Bila hosting melarang symlink, route /storage/{path} melayani file publik.
if ! php artisan storage:link --force; then
    echo 'Symlink gagal. Gunakan route fallback /storage/{path}; periksa aturan hosting.' >&2
fi

# Bangun cache baru menggunakan konfigurasi server produksi.
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo 'Persiapan selesai. Document root domain harus mengarah ke direktori public proyek.'
