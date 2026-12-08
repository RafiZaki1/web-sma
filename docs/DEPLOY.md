# Menjalankan & Deploy

Database utama: **MySQL** (Laragon di komputer lokal). Web online di **Vercel** membaca salinan isi
database yang ikut di repo, tanpa database online.

## Vercel (tanpa database online)

Vercel tidak punya server database dan filesystem-nya hanya-baca, jadi web di sana berjalan
**baca saja**: semua halaman tampil, tetapi login admin dan formulir SPMB dinonaktifkan
(pengunjung diarahkan ke WhatsApp). Isi web dikelola di admin lokal.

Pengaturan Vercel (sekali saja): Settings → Build and Deployment → *Framework Preset* = **Other**.
Tidak perlu environment variable apa pun; semuanya sudah diatur di `vercel.json` (dengan `SITE_MODE=prototype` aktif secara default).

### Proteksi Akses Demo Prototipe
Selama prototipe belum disetujui sekolah (`SITE_MODE=prototype`):
- **Cara 1 — Kata sandi aplikasi (HTTP Basic Auth):** Tambahkan environment variable di Vercel (atau `.env` lokal):
  - `DEMO_ACCESS_USER` (default: `demo`)
  - `DEMO_ACCESS_PASSWORD` (isi kata sandi rahasia; jika kosong, proteksi kata sandi nonaktif)
- **Cara 2 — Vercel Deployment Protection:** Di dashboard Vercel → *Project Settings → Deployment Protection*, aktifkan *Vercel Authentication* atau *Password Protection* (fitur bawaan Vercel).
- **Saat siap tayang resmi:** Ubah `SITE_MODE=official` pada environment variable dan hapus header `X-Robots-Tag: noindex, nofollow` di `vercel.json`.

**Alur update konten:**

1. Ubah isi lewat admin lokal (`http://localhost/sman1-mojokerto/public/admin` atau `php artisan serve`).
   Untuk mengambil berita terbaru, tekan **↻ Impor sekarang** di menu Berita.
2. Ekspor isi ke file database untuk Vercel:
   ```
   php artisan portal:snapshot
   ```
   (menyalin semua konten + foto upload; akun admin dan pertanyaan SPMB tidak ikut)
3. Kirim ke GitHub, Vercel otomatis deploy ulang:
   ```
   git add -A
   git commit -m "Update konten"
   git push
   ```

## Vercel + admin online (database TiDB Cloud)

Kalau environment variable database diisi di Vercel, web otomatis keluar dari mode baca saja:
login admin, dashboard, inbox SPMB, dan formulir SPMB berjalan online. Tanpa variabel itu web tetap
baca saja seperti di atas.

**1. Buat database online (gratis)**
1. Daftar di <https://tidbcloud.com> → *Create Cluster* → **Serverless**, region **Singapore (ap-southeast-1)**.
2. Buka cluster → **Connect** → *Generate Password*. Catat **Host**, **Port** (4000), **User**, **Password**.
3. Di menu *SQL Editor* jalankan: `CREATE DATABASE sman1_mojokerto;`

**2. Pindahkan isi database lokal ke TiDB** (Terminal Laragon, MySQL Laragon menyala)
```
mysqldump -uroot --no-tablespaces sman1_mojokerto > smansa.sql
mysql -h HOST -P 4000 -u USER -p --ssl-mode=VERIFY_IDENTITY sman1_mojokerto < smansa.sql
```
Ganti `HOST` dan `USER` dengan data dari langkah 1; password diminta setelah Enter.
Akun admin ikut pindah, jadi login online memakai email & password admin lokal.
File `smansa.sql` berisi data admin: hapus setelah selesai, jangan di-commit.

**3. Isi environment variable di Vercel** (Project → Settings → Environment Variables, centang *Production*)

| Nama | Isi |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` (wajib; tanpa ini web tetap baca saja) |
| `APP_URL` | alamat web, mis. `https://sman1-mojokerto.vercel.app` |
| `DB_HOST` | Host dari TiDB |
| `DB_PORT` | `4000` |
| `DB_DATABASE` | `sman1_mojokerto` |
| `DB_USERNAME` | User dari TiDB |
| `DB_PASSWORD` | Password dari TiDB |
| `CRON_SECRET` | teks acak panjang (untuk impor berita otomatis tiap hari pukul 06.00 WIB) |

**4. Deploy ulang**: Deployments → titik tiga di deploy terakhir → **Redeploy** (atau `git push`).
Buka `https://alamat-web/admin`, login, dashboard tampil.

Catatan:
- Upload foto dan dokumen di admin online disimpan di database (tabel `media`). Foto diperkecil di
  browser sebelum dikirim; dokumen dibatasi sekitar 2–4 MB sesuai batas server. Untuk berkas banyak
  atau besar pakai S3 (mis. Cloudflare R2): isi `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`,
  `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`.
- Lampiran foto pada formulir pengaduan tetap nonaktif di Vercel kecuali memakai S3.
- Foto yang diunggah di komputer lokal tidak ikut ke online; unggah ulang lewat admin online.
- Setelah kode baru di-deploy, bila admin menampilkan **Database perlu diperbarui**, klik tombolnya
  (hanya menjalankan migrasi, tanpa data contoh).
- Setelah admin online aktif, kelola isi langsung di web online. `portal:snapshot` tidak dipakai lagi.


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

## Konten contoh untuk presentasi

Agenda, dokumen unduhan, sebagian data guru, tenaga kependidikan, prosedur alumni, draf sambutan,
dan tautan media sosial saat ini adalah **contoh** dan tampil dengan label halus "Data contoh".

- Isi ulang/perbarui contoh di database lokal (MySQL Laragon harus menyala):
  ```
  php artisan migrate
  php artisan db:seed --class=AgendaSeeder
  php artisan db:seed --class=DocumentSeeder
  php artisan db:seed --class=TeacherSeeder
  php artisan db:seed --class=AchievementSeeder
  ```
- PDF contoh berlogo sekolah dibuat dengan `php docs/tools/buat-pdf-contoh.php` (hasil di `public/dokumen/`).
- Mengganti dengan data resmi: lewat Admin (Agenda, Dokumen, Pendidik), lalu set kolom
  "Sumber data" ke "Data resmi sekolah" supaya label contoh hilang. Draf sambutan, WhatsApp,
  media sosial, dan prosedur alumni diatur di `config/sekolah.php` (lihat komentar di file).
- Kontak pengembang di `/tentang-proposal`: isi `PENGEMBANG_NAMA`, `PENGEMBANG_EMAIL`,
  `PENGEMBANG_WHATSAPP` di environment.
- Formulir publik berjalan dalam **mode demo** selama `SITE_MODE=prototype` atau tanpa database
  online: divalidasi dan menampilkan notifikasi sukses, tetapi tidak mengirim data.
