#!/bin/sh
# Startup container KampusLMS di Railway.
# set -e: langkah mana pun yang gagal menghentikan startup, dan penyebabnya
# tampil di Deploy Logs (tidak ada lagi "|| true" yang menelan error).
set -eu

log() { echo "[start] $*"; }

# 1. Apache: hanya mpm_prefork, dan port mengikuti PORT dari Railway
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
export PORT="${PORT:-8080}"
sed -i "s/Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost \*:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# 2. Bersihkan cache lama
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 3. Database
if [ "${FRESH_SEED:-}" = "true" ]; then
    # HAPUS semua data. Pakai sekali, lalu hapus variabelnya di Railway.
    log "FRESH_SEED=true -> migrate:fresh --seed"
    php artisan migrate:fresh --seed --force
else
    log "migrate"
    php artisan migrate --force

    # Seed lengkap hanya bila diminta (DatabaseSeeder tidak aman diulang).
    if [ "${RUN_SEED:-}" = "true" ]; then
        log "RUN_SEED=true -> db:seed"
        php artisan db:seed --force
    fi
fi

# 4. Ganti kata sandi akun demo dari variabel lingkungan (aman diulang).
#    Gagal (variabel kosong / kurang dari 12 karakter) = startup berhenti.
log "DemoAccountSeeder"
php artisan db:seed --class=DemoAccountSeeder --force

# 5. Migrasi/seed berjalan sebagai root; tanpa chown, Apache (www-data) tidak bisa menulis
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 6. supervisord = proses utama container (Apache + queue worker)
exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
