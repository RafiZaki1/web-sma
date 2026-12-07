# KNOWLEDGE.md — Web Sekolah (Fact Check / Cek Hoaks)

Dokumen ini adalah sumber kebenaran untuk AI coding assistant. BACA SELURUHNYA sebelum menulis atau mengubah kode.
Jika instruksi di chat bertentangan dengan dokumen ini, tanyakan dulu, jangan menebak.

---

## 1. Ringkasan Proyek

- Aplikasi web sekolah (SMKN 2 Mojokerto, domain email admin default: `admin@smkn2mojokerto.sch.id`).
- Backend: **Laravel 11+ (API only)**, response JSON, pesan berbahasa **Indonesia**.
- Fitur yang sedang dikerjakan: **Fact Check / pengecekan hoaks**. Fitur berikutnya (belum dibuat): **lapor bullying** dengan akun khusus guru BK. Jangan mencampur keduanya.
- Tujuan Fact Check: ketika ada berita hoaks di media sosial tentang sekolah, siswa/publik bisa melaporkan link, admin menelusuri, lalu mempublikasikan klarifikasi resmi.

## 2. Konvensi Kode (WAJIB)

- Format response selalu lewat `App\Support\ApiResponse`:
  - `ApiResponse::success($data, $message, $meta = null, $code = 200)`
  - `ApiResponse::error($message, $errors = null, $code = 400)`
- Pesan untuk pengguna: bahasa Indonesia, sopan, jelas. Nama variabel, method, dan komentar kode: bahasa Inggris.
- Namespace controller: `App\Http\Controllers\Public\*` dan `App\Http\Controllers\Admin\*`.
- Primary key memakai UUID via trait `HasUuids`. Jangan menambah `$keyType` / `$incrementing` manual.
- Casting enum lewat method `casts()` pada model (gaya Laravel 11).
- Validasi: `$request->validate()` atau Form Request. Status selalu divalidasi dengan `Rule::enum(...)`, jangan hanya `string`.
- Migration yang sudah dijalankan JANGAN diedit. Perubahan skema = migration baru dengan `down()` yang benar.
- Tampilkan kode lengkap per file, bukan potongan. Jangan mengubah struktur folder yang sudah ada.
- Sebelum menyebut nama middleware, route, atau class yang tidak terlihat, cek kodenya dulu. Jangan menebak (contoh: nama middleware admin ada di `routes/api.php`).

## 3. Model Data

### Tabel `fact_checks` (satu tabel untuk laporan masuk DAN klarifikasi resmi)

| Kolom | Catatan |
|---|---|
| `id` | uuid, primary |
| `title` | string(255) |
| `claim` | **mediumText** |
| `verdict_explanation` | text, **nullable** (kosong selama laporan belum ditelusuri) |
| `status` | enum `FactCheckStatus`: `VERIFIED`, `FALSE`, `UNCONFIRMED` (default) |
| `source_url` | string nullable, link berita/post yang dilaporkan |
| `source` | enum `FactCheckSource`: `ADMIN` (default), `REPORT` |
| `kategori` | string nullable: `hoaks_sekolah`, `hoaks_guru`, `hoaks_siswa`, `lainnya` |
| `reporter_note` | mediumText nullable — **privat**, tidak boleh bocor ke publik |
| `report_count` | unsigned int default 1 — jumlah laporan untuk link yang sama |
| `link_risk` | enum `LinkRisk`: `CLEAN`, `UNVERIFIED` (default), `SUSPICIOUS` |
| `link_risk_note` | string nullable |
| `published_at` | timestamp nullable — **NULL = belum terbit (tidak tampil di publik)** |
| `reviewed_at` | timestamp nullable |
| `deleted_at` | soft delete |
| `created_at`, `updated_at` | |

Index: `(status, published_at)`, `(source, published_at)`, `source_url`.

### Tabel moderasi
- `blocked_words`: `word`, `type` (`PROFANITY|HARASSMENT|OTHER`), `is_active`.
- `blocked_domains`: `domain` (unique), `type` (`GAMBLING|PHISHING|OTHER`), `source` (`MANUAL|SAFE_BROWSING`), `note`.
- `moderation_logs`: `context`, `field` (`catatan|link`), `verdict` (`BLOCKED|FLAGGED`), `reason_code`, `matched_term`, `ip_hash`, `created_at`.
  **Dilarang menyimpan teks lengkap dari pengguna.** Hanya kode alasan dan kata/domain yang cocok.

### Tabel bawaan yang dipakai
`users` (akun admin), `jobs`, `failed_jobs`, `cache` (queue email & rate limit).

## 4. Aturan Bisnis Inti

1. **Laporan TIDAK langsung tampil di publik.** Saat `report`, `published_at` harus `NULL`.
2. Endpoint publik HANYA mengembalikan data dengan scope `published()` (`published_at` tidak null dan `<= now()`).
3. `show` publik untuk data yang belum terbit = **404**.
4. `reporter_note` ada di `$hidden` model. Hanya admin yang memanggil `makeVisible('reporter_note')`.
5. Admin **tidak bisa publish** tanpa `verdict_explanation` terisi (422).
6. `status` yang valid hanya tiga nilai di enum `FactCheckStatus`. Nilai lain ditolak 422 (nilai ngawur di DB akan membuat seluruh list error saat cast enum).
7. Link yang sama dilaporkan lagi saat masih pending → `report_count++`, **tidak** membuat record baru. Perbandingan memakai URL ternormalisasi (host lowercase, tanpa fragment, tanpa `utm_*`/`fbclid`/`gclid`, tanpa trailing slash).
8. Hapus = soft delete.
9. `title` default untuk laporan: `Laporan: {host}`, atau `Laporan tanpa link`. `claim` default: catatan pelapor, atau `Laporan link: {link}`.
11. **Link opsional** (diubah 2026-12-08): minimal salah satu dari link atau catatan harus terisi. Laporan tanpa link tidak digabung.
12. **Catatan tidak dibatasi di formulir** (diubah 2026-12-08). Batas pengaman di server: 100.000 karakter.
10. Hanya admin yang boleh mengubah `published_at` (lewat `publish` / `unpublish`). `update` biasa tidak menyentuh `published_at`.

## 5. Alur Sistem

```
PELAPOR mengetik → POST /fact-checks/precheck (debounce 600ms) → issues? tombol kirim nonaktif
   → POST /fact-checks/report (server memeriksa ULANG, frontend tidak dipercaya)
   → moderasi lolos → dedupe link → simpan pending (source=REPORT, status=UNCONFIRMED, published_at=NULL)
   → email via QUEUE ke admin → 201 "Laporan diterima dan menunggu verifikasi admin."

ADMIN: daftar pending → detail → telusuri → isi klarifikasi + status → publish → tampil di publik
       (bisa unpublish; bisa membuat klarifikasi sendiri lewat store dengan source=ADMIN)

PUBLIK: GET /fact-checks (search, filter status) dan GET /fact-checks/{id} hanya untuk yang terbit
```

## 6. Moderasi Konten (saat laporan dikirim)

Urutan pemeriksaan: **normalisasi → kata kasar → data pribadi → link → AI (opsional)**.

- **Normalisasi teks:** lowercase, hapus huruf berulang >2, leetspeak (`4→a 1→i 3→e 0→o 5→s @→a $→s`), varian tanpa spasi/tanda untuk `a n j i n g`.
- **Kata kasar:** cocokkan dengan `blocked_words` aktif (cache 10 menit, flush saat admin ubah). Gunakan word-boundary bila bisa.
- **Data pribadi di catatan:** no HP Indonesia dan NIK 16 digit → diblokir.
- **Link (`LinkInspector`):**
  - Wajib `http/https`, panjang ≤ 2048, tolak host IP literal, tolak `user:pass@`.
  - Host berawalan `xn--` → `SUSPICIOUS` (bukan blokir).
  - Host ada di `blocked_domains` → blokir.
  - Token di **HOST** cocok kata judol kuat (`slot, gacor, maxwin, togel, sbobet, judi, jackpot, scatter, rtp`, dst) → blokir.
  - Kata judol di **PATH** → JANGAN blokir, hanya `SUSPICIOUS` + catatan (berita tentang judi online itu sah).
  - Google Safe Browsing (`threatMatches:find`, env `SAFE_BROWSING_API_KEY`, timeout 3 detik): terdeteksi → blokir + simpan domain ke `blocked_domains`. API error/timeout → **jangan blokir**, `UNVERIFIED`.
  - **Dilarang membuka/mengunduh isi halaman target.** Tidak ada request HTTP ke URL pengguna.
- **AI (opsional, `ModerationAiClient`, default `NullClient`):**
  - Input HANYA teks catatan, tanpa link dan tanpa identitas. Timeout 4 detik.
  - Output JSON `{abusive, harassment, doxxing, confidence}`.
  - `confidence ≥ 0.85` → blokir; `0.5–0.85` → `FLAGGED` (diterima, ditandai untuk admin); error/timeout → abaikan (**fail-open**).
  - AI tidak boleh menjadi satu-satunya penentu. Aturan lebih dulu.
- **Blokir per pengiriman, bukan banned:** setelah teks diperbaiki, pengguna bisa mengirim lagi. Jeda anti-uji-filter: 5 blokir dalam 10 menit per `ip_hash` (`hash(ip + app key)`) → 429 jeda 10 menit.
- Pesan penolakan: jelas dan sopan, **jangan menampilkan daftar kata terlarang**. Contoh:
  - "Ada kata kasar pada catatan, mohon ubah kalimatnya."
  - "Link ini tidak dapat diterima karena terindikasi judi online atau phishing."

## 7. Endpoint

**Publik**
- `GET /fact-checks` — hanya terbit; query: `search` (max 100), `status` (enum), `page`; urut `published_at desc`; 10/halaman
- `GET /fact-checks/{id}` — hanya terbit, selain itu 404
- `POST /fact-checks/precheck` — `throttle:30,1`, tidak menyimpan apa pun; **aturan lokal saja**, tanpa AI dan Safe Browsing (hemat kuota)
- `POST /fact-checks/report` — `throttle:5,1`, dan **maksimal 3 kiriman per IP per 24 jam** (`FACTCHECK_REPORTS_PER_DAY`). Penolakan oleh aturan lokal tidak dihitung; penolakan AI dihitung.

**Admin** (middleware auth admin yang SUDAH ADA di `routes/api.php`)
- `fact-checks`: index, show, store, update, destroy, `POST {id}/publish`, `POST {id}/unpublish`
  - index: filter `state` (`pending|published|all`, default `all`), `status`, `source`, `search`; urut pending dulu → `report_count desc` → `created_at desc`; 15/halaman
- CRUD `blocked-words` dan `blocked-domains` (flush cache saat berubah)
- `GET moderation-logs` — read-only, paginate 20, filter `reason_code`

## 8. Keamanan & Privasi (tidak boleh dilanggar)

- **Link tidak pernah dibuka oleh server.** Jika kelak ingin mengikuti redirect link pendek, wajib proteksi SSRF (blok IP privat, batasi hop, timeout) dan harus lewat persetujuan eksplisit.
- Admin dilindungi dari link berbahaya: link ditampilkan sebagai **teks dengan label risiko**, bukan tombol yang langsung bisa diklik. Di halaman publik, link memakai `rel="nofollow noopener noreferrer"`.
- `source_url` hanya dikirim ke publik untuk record yang sudah terbit.
- Jangan menyimpan IP mentah. Pakai `ip_hash`.
- Jangan log teks lengkap pengguna.
- Email notifikasi: link ditulis sebagai teks. Penerima dari `config('factcheck.notify_email')` (env `FACTCHECK_NOTIFY_EMAIL`), fallback `config('mail.from.address')`. **Jangan** pakai `User::first()`.
- Email dikirim lewat **queue** (`ShouldQueue`) dan dibungkus `try/catch` + `Log::warning` agar tidak menggagalkan request.
- Query `LIKE`: escape karakter `%` dan `_`.
- Jangan pernah mempercayai validasi frontend. Server selalu memeriksa ulang.

## 9. Struktur File yang Diharapkan

```
app/Enums/FactCheckStatus.php, FactCheckSource.php, LinkRisk.php
app/Models/FactCheck.php, BlockedWord.php, BlockedDomain.php, ModerationLog.php
app/Http/Controllers/Public/FactCheckController.php
app/Http/Controllers/Admin/FactCheckAdminController.php (+ controller blocked words/domains/logs)
app/Services/Moderation/
    TextNormalizer.php, ProfanityFilter.php, PiiDetector.php, LinkInspector.php,
    ModerationAiClient.php (interface), NullClient.php, AiModerator.php,
    ContentModerationService.php, ModerationResult.php
app/Mail/AdminFactCheckNotificationMail.php
config/factcheck.php, config/moderation.php
database/seeders/BlockedWordSeeder.php, BlockedDomainSeeder.php  (idempotent, updateOrCreate)
tests/Feature/FactCheck*  (Pest atau PHPUnit, ikuti yang dipakai proyek)
```

## 10. Environment

```
FACTCHECK_NOTIFY_EMAIL=
SAFE_BROWSING_API_KEY=
# provider AI dipilih lewat config/moderation.php (kosong = NullClient, moderasi AI nonaktif)
QUEUE_CONNECTION=database   # queue worker WAJIB berjalan (supervisor / php artisan queue:work)
```

Deployment umum: VPS/VM Debian dengan Nginx, MariaDB, dan Cloudflare Tunnel.

## 11. Testing (minimal harus ada)

- Laporan pending tidak muncul di `GET /fact-checks`; muncul setelah publish; hilang setelah unpublish.
- `show` belum terbit → 404. Publish tanpa `verdict_explanation` → 422. Status `"abc"` → 422.
- `reporter_note` tidak ada di response publik.
- Report tanpa key `catatan` tidak 500. Link bukan URL → 422.
- Link sama dua kali (beda `utm_*`) → `report_count = 2`, record tetap satu.
- Kata kasar termasuk `4nj1ng` dan `a n j i n g` → 422; setelah diubah sopan → 201.
- Domain di `blocked_domains` → 422. Host `slot-gacor-777.xyz` → 422.
- Berita dengan `judi-online` hanya di path (host wajar) → diterima, `SUSPICIOUS`.
- IP literal / `user:pass@` / skema tidak valid → 422.
- Safe Browsing mendeteksi (`Http::fake`) → 422 + domain tercatat; timeout → 201 `UNVERIFIED`.
- AI: confidence tinggi → 422; sedang → 201 + flagged; error → 201 (fail-open).
- Catatan berisi no HP → 422. 5 blokir beruntun → 429.
- `precheck` tidak membuat record. `moderation_logs` tidak menyimpan teks lengkap.
- Tidak ada request HTTP keluar ke URL yang dilaporkan (`Http::assertNotSent`).
- Email masuk queue. Endpoint admin tanpa autentikasi ditolak.

## 12. Cara AI Bekerja di Proyek Ini

1. Baca file yang relevan dulu (controller, model, routes), baru ubah.
2. Kerjakan bertahap dan berurutan. Setelah selesai jalankan `php artisan migrate`, `php artisan test`, lalu ringkas perubahan dan hal yang perlu dicek manual (env, queue worker).
3. Jangan menambah dependency besar tanpa alasan. Jelaskan jika perlu.
4. Jika ada asumsi yang tidak jelas, tanyakan atau cek kode. Jangan mengarang nama class, kolom, atau route.
5. Jangan menyentuh fitur di luar lingkup tugas.

## 13. Di Luar Lingkup Saat Ini

- **Sistem lapor bullying** (akun khusus guru BK, identitas pelapor dirahasiakan, triage prioritas MENDESAK/SEDANG/RENDAH, notifikasi ke BK) adalah fitur terpisah yang belum dibangun. Tabel dan controllernya harus **terpisah total** dari `fact_checks`. Jangan memakai ulang tabel atau logika `fact_checks` untuk bullying.
- Frontend (form lapor + precheck) belum termasuk dokumen ini.
