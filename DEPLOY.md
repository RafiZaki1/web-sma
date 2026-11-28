# Menjalankan & Deploy (MySQL)

## Lokal (Laragon)

1. Start Laragon (Apache/Nginx + MySQL).
2. Buat database `sman1_mojokerto` (HeidiSQL/phpMyAdmin, atau
   `mysql -uroot -e "CREATE DATABASE sman1_mojokerto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`).
3. Salin `.env.example` ke `.env`, lalu:
   ```
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```
   Seeder menampilkan password admin sekali (kecuali `ADMIN_PASSWORD` diisi di `.env`).
4. Buka `http://sman1-mojokerto.test` (atau `php artisan serve` → `http://localhost:8000`).
   Admin: `/admin`.

## Hosting (cPanel / VPS)

1. Buat database MySQL dan user-nya di panel hosting.
2. Upload project (tanpa `vendor`, `node_modules`, `.env`), arahkan document root domain ke folder `public/`.
   Aset CSS/JS sudah ter-build di `public/build`, jadi Node tidak wajib di server.
3. Buat `.env` dari `.env.example`, isi:
   `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-sekolah`,
   `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`.
4. Lewat Terminal/SSH:
   ```
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize
   ```
5. Cron (menu *Cron Jobs* di cPanel), tiap menit:
   ```
   * * * * * cd /home/USER/sman1-mojokerto && php artisan schedule:run >> /dev/null 2>&1
   ```
   Ini menjalankan impor berita otomatis setiap jam.

**Tanpa akses Terminal?** Isi `CRON_SECRET` di `.env`, lalu panggil sekali
`POST /cron/setup` dengan header `Authorization: Bearer <CRON_SECRET>` untuk migrasi & data awal,
dan jadwalkan `GET /cron/import-news` (header yang sama) dari layanan cron URL.
