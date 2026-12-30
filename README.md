# Ekosistem Ekonomi Syariah

Aplikasi web **Laravel 11** untuk ekosistem ekonomi syariah yang holistik:
keuangan syariah, zakat-infaq-sedekah-wakaf (ZISWAF), pasar halal, UMKM
syariah, dan edukasi literasi — dalam Bahasa Indonesia.

Disiapkan untuk di-deploy ke **Vercel** memakai runtime PHP komunitas
[`vercel-php`](https://github.com/vercel-community/php). Belum terhubung ke
GitHub/Vercel mana pun; kode ini siap di-push dan di-import.

> **Catatan data:** seluruh angka, program, produk, dan direktori di aplikasi
> ini adalah **data contoh (dummy)** yang ditulis statis di controller untuk
> pengembangan tampilan dan logika. Bukan data lembaga nyata.

## Fitur / Modul

1. **Beranda** (`/`) — ringkasan 5 pilar ekosistem + statistik contoh.
2. **Kalkulator Zakat** (`/kalkulator-zakat`) — zakat mal, zakat
   penghasilan/profesi, dan zakat perdagangan. Nisab setara **85 gram emas**,
   kadar **2,5%**, harga emas per gram bisa diubah pengguna. Perhitungan
   dilakukan di sisi server (POST).
3. **ZISWAF** (`/ziswaf`) — program zakat, infaq, sedekah, dan wakaf
   (termasuk wakaf uang) dengan progres penggalangan contoh.
4. **Keuangan Syariah** (`/keuangan-syariah`) — katalog produk contoh
   BMT/koperasi syariah dan bank syariah (murabahah, mudharabah, musyarakah,
   ijarah, wadiah) + **simulasi angsuran murabahah** (harga pokok + margin,
   uang muka, tenor) di sisi server.
5. **Pasar Halal & UMKM** (`/pasar-halal-umkm`) — katalog produk halal contoh
   dan direktori UMKM syariah contoh.
6. **Edukasi & Literasi** (`/edukasi`, `/edukasi/{slug}`) — materi dasar
   (riba, gharar & maysir, akad-akad, ZISWAF) dan glosarium istilah.

Desain: hijau zamrud + aksen emas, responsif, CSS ditulis sendiri di
`public/css/app.css` (tanpa build step, supaya deploy Vercel sederhana).

## Struktur

```
app/Http/Controllers/   Home, Zakat, Ziswaf, Keuangan, Pasar, Edukasi
app/Models/User.php     Model user bawaan (untuk auth nanti)
bootstrap/app.php       Konfigurasi aplikasi Laravel 11
config/                 Konfigurasi standar (app, database, session, cache, ...)
database/               Migrasi users + seeder (placeholder)
public/                 index.php, css/app.css
resources/views/        Blade: layouts/app, home, zakat/, ziswaf/, keuangan/, pasar/, edukasi/
routes/web.php          Semua route web
api/index.php           Entry point Vercel → meneruskan ke public/index.php
vercel.json             Konfigurasi runtime vercel-php + routing
.env.example            Contoh environment variable (tanpa kredensial)
```

## Menjalankan Secara Lokal

Syarat: PHP ≥ 8.2 dan Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Buka http://localhost:8000

Aplikasi saat ini tidak membutuhkan database untuk halaman-halamannya
(data contoh statis, session cookie, cache array). Migrasi users tersedia
bila nanti auth diaktifkan:

```bash
touch database/database.sqlite   # bila memakai sqlite lokal
php artisan migrate
```

## Deploy ke Vercel

1. Push folder ini ke repository GitHub Anda.
2. Di [vercel.com](https://vercel.com) → **Add New → Project** → import repo
   tersebut. Framework preset: **Other**. Tidak perlu build command khusus;
   `vercel.json` sudah mengatur runtime `vercel-php` untuk `api/index.php`
   dan mengarahkan semua request ke sana.
3. Atur **Environment Variables** di Vercel (Project → Settings →
   Environment Variables), minimal:

   | Variable | Nilai |
   |---|---|
   | `APP_KEY` | hasil `php artisan key:generate --show` (wajib, jangan commit) |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_URL` | URL deployment Vercel Anda |
   | `SESSION_DRIVER` | `cookie` |
   | `CACHE_STORE` | `array` |
   | `LOG_CHANNEL` | `stderr` |

4. Klik **Deploy**, lalu buka URL deployment-nya.

### Batasan Laravel di Vercel (penting)

Vercel adalah platform serverless untuk JavaScript; PHP berjalan lewat
runtime komunitas `vercel-php`. Konsekuensinya:

- **Filesystem tidak persisten** — file yang ditulis saat runtime (upload,
  log file, cache file, session file) akan hilang. Gunakan
  `SESSION_DRIVER=cookie`, `CACHE_STORE=array` (atau Redis eksternal), dan
  simpan upload ke object storage (S3/Cloudflare R2/Supabase Storage).
- **Database harus eksternal** — tidak ada MySQL/SQLite persisten di Vercel.
  Gunakan Neon/Supabase (PostgreSQL) atau MySQL cloud, lalu isi
  `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
  (atau `DB_URL`) di environment variable Vercel.
- **APP_KEY wajib** di environment variable; tanpa itu enkripsi session/cookie
  gagal.
- **Queue/scheduler** tidak berjalan sebagai proses latar; gunakan
  `QUEUE_CONNECTION=sync` untuk sekarang, atau layanan eksternal nanti.
- Cold start dan batas waktu eksekusi serverless berlaku.

Bila nanti aplikasi tumbuh (auth penuh, pembayaran, upload banyak), pertimbangkan
hosting PHP konvensional (VPS, Railway, Render, Laravel Forge/Cloud) — kode
Laravel-nya sama, tinggal pindah.

## Langkah Berikutnya

1. **Database eksternal** (Neon/Supabase/MySQL cloud) + model & migrasi untuk
   program ZISWAF, produk, UMKM, artikel (menggantikan data contoh statis).
2. **Autentikasi** (Laravel Breeze/Fortify) untuk muzakki, UMKM, dan admin.
3. **Pembayaran** zakat/infaq/wakaf via payment gateway syariah/umum
   (mis. Midtrans/Xendit) + pencatatan transaksi dan laporan penyaluran.
4. **Panel admin** untuk mengelola program, katalog, dan materi edukasi.
5. Sertifikasi halal & verifikasi UMKM, notifikasi WhatsApp/email.

## Lisensi

MIT — bebas dikembangkan untuk pembelajaran dan kemaslahatan.
