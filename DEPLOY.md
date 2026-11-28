# Deploy ke Vercel

Aplikasi ini Laravel (PHP), jadi di Vercel dijalankan lewat runtime komunitas
[`vercel-php`](https://github.com/vercel-community/php) (PHP 8.5, versi tertinggi yang tersedia).
Semua konfigurasi sudah ada di `vercel.json` dan `api/index.php`.

## 1. Siapkan database PostgreSQL

Filesystem Vercel hanya-baca, jadi SQLite tidak bisa dipakai. Cara termudah:

1. Di dashboard Vercel buka project → **Storage** → **Create Database** → pilih **Neon (Postgres)**.
2. Hubungkan ke project. Vercel otomatis menambah variabel `POSTGRES_URL` / `DATABASE_URL`.

Bisa juga memakai Supabase atau penyedia Postgres/MySQL lain; yang dibutuhkan hanya connection URL.

## 2. Isi Environment Variables

Project → **Settings → Environment Variables** (Production):

| Variabel | Nilai |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` di komputer lokal |
| `APP_URL` | `https://nama-project.vercel.app` (atau domain sekolah) |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | salin nilai `POSTGRES_URL` dari langkah 1 |
| `CRON_SECRET` | string acak panjang, mis. hasil `php -r "echo bin2hex(random_bytes(24));"` |
| `ADMIN_EMAIL` | email admin |
| `ADMIN_PASSWORD` | password admin yang kuat (atau kosongkan untuk dibuatkan acak) |

Variabel lain (cache di `/tmp`, session cookie, log ke stderr, `APP_DEBUG=false`) sudah diatur di `vercel.json`.

**Upload foto dari admin (opsional).** Tanpa pengaturan ini, form admin memakai URL gambar.
Untuk mengaktifkan upload, buat bucket S3-compatible (Supabase Storage, Cloudflare R2, AWS S3) lalu isi:
`UPLOAD_DISK=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`,
`AWS_ENDPOINT`, `AWS_URL` (URL publik bucket), `AWS_USE_PATH_STYLE_ENDPOINT=true`.

## 3. Deploy

Push ke GitHub → Vercel build otomatis. Di **Settings → Build and Deployment** pastikan
*Framework Preset* = **Other** (nilai di `vercel.json` sudah mengatur build command dan output directory `public`).

## 4. Buat tabel & data awal (sekali saja)

Setelah deploy pertama berhasil, jalankan dari PowerShell:

```powershell
Invoke-RestMethod -Method Post -Uri "https://nama-project.vercel.app/cron/setup" -Headers @{ Authorization = "Bearer ISI_CRON_SECRET" }
```

atau dari terminal Linux/Mac/Git Bash:

```bash
curl -X POST https://nama-project.vercel.app/cron/setup -H "Authorization: Bearer ISI_CRON_SECRET"
```

Perintah ini menjalankan migrasi dan, bila database masih kosong, mengisi data awal.
Jika `ADMIN_PASSWORD` dikosongkan, password admin acak tampil di respons — simpan lalu ganti di `/admin/akun`.
Aman dipanggil ulang setelah ada perubahan migrasi (data tidak di-seed ulang).

## 5. Impor berita otomatis

`vercel.json` mendaftarkan Vercel Cron yang memanggil `/cron/import-news` setiap hari pukul 06.00 WIB
(paket Hobby hanya mengizinkan cron harian; di paket Pro jadwal bisa diubah ke tiap jam: `"0 * * * *"`).
Vercel mengirim `CRON_SECRET` otomatis. Admin juga bisa menekan **↻ Impor sekarang** di `/admin/berita`.

## Hosting selain Vercel

Di hosting PHP biasa (cPanel, VPS, Railway) cukup: `composer install --no-dev`, salin `.env.example` ke `.env`,
isi variabel di atas (boleh tetap SQLite/MySQL), `php artisan key:generate`, `php artisan migrate --seed --force`,
`php artisan storage:link`, dan cron `* * * * * php artisan schedule:run` untuk impor berita tiap jam.
