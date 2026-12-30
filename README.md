# Ekosistem Ekonomi Syariah

Aplikasi web **Laravel 11** untuk ekosistem ekonomi syariah yang holistik:
keuangan syariah, zakat-infaq-sedekah-wakaf (ZISWAF), pasar halal, UMKM
syariah, dan edukasi literasi — dalam Bahasa Indonesia.

Live di **https://ekosistem-ekonomi-syariah.vercel.app**, di-deploy ke
**Vercel** memakai runtime PHP komunitas
[`vercel-php`](https://github.com/vercel-community/php) dari repo GitHub
`irsajunior-blip/ekosistem-ekonomi-syariah` (push ke `main` auto-deploy).

> **Catatan data:** direktori berisi **lembaga nyata** ekosistem ekonomi
> syariah Indonesia (MUI, DSN-MUI, KNEKS, OJK, Bank Indonesia, BSI, Bank
> Muamalat, BMT Hasanah Ponorogo, Pegadaian Syariah, BAZNAS, Dompet Dhuafa,
> Lazismu, BWI, BPJPH, LPPOM MUI, IDX Islamic, fintech syariah berizin OJK,
> Takaful Keluarga, BPKH) yang dirangkum dari situs resmi masing-masing
> lembaga dan regulasi terkait, diperiksa 30 Desember 2026, di
> `app/Data/Lembaga.php`. Statistik, angka penggalangan, dan harga produk
> yang berubah-ubah sengaja tidak ditampilkan. Situs ini portal informasi
> independen, bukan situs resmi lembaga mana pun.

## Fitur / Modul

1. **Beranda** (`/`) — pilar ekosistem + lembaga unggulan nyata.
2. **Kalkulator Zakat** (`/kalkulator-zakat`) — zakat mal, zakat
   penghasilan/profesi, dan zakat perdagangan. Nisab setara **85 gram emas**,
   kadar **2,5%**, harga emas per gram bisa diubah pengguna. Perhitungan
   dilakukan di sisi server (POST).
3. **Direktori Lembaga** (`/lembaga`, `/lembaga/{slug}`) — pencarian dan
   filter kategori lembaga nyata + halaman profil tiap lembaga.
4. **ZISWAF** (`/ziswaf`) — BAZNAS, Dompet Dhuafa, Lazismu, dan BWI dengan
   tautan kanal resmi (tanpa angka penggalangan).
5. **Keuangan Syariah** (`/keuangan-syariah`) — bank syariah, BMT/koperasi,
   gadai, fintech, asuransi, dan pasar modal syariah nyata +
   **simulasi angsuran murabahah** di sisi server.
6. **Pasar Halal & UMKM** (`/pasar-halal-umkm`) — BPJPH, LPPOM MUI, cara cek
   produk halal, dan sertifikasi halal untuk UMKM.
7. **Akun Pengguna** (`/masuk`, `/daftar`, `/dashboard`) — login, daftar,
   keluar, dashboard pribadi, dan riwayat hitungan zakat tersimpan.
   Berfungsi penuh setelah database eksternal terhubung (lihat di bawah);
   sebelum itu halaman masuk/daftar tampil dengan pemberitahuan jujur.
8. **Edukasi & Literasi** (`/edukasi`, `/edukasi/{slug}`) — materi dasar,
   daftar fatwa DSN-MUI rujukan akad, dan glosarium istilah.

Logo orisinal `public/logo.svg` (kubah/arch emas + bintang delapan sudut di
atas fondasi, hijau zamrud + emas) dipakai di header, hero, halaman
masuk/daftar, footer, dan favicon `public/favicon.svg`.

Desain v4 (rombak total): hijau zamrud + emas premium, hero bergradasi
dengan statistik data harian, strip data harian di bawah header, strip logo
lembaga di beranda, kartu lembaga berlogo resmi, navigasi bawah melayang di
HP, CSS ditulis sendiri di `public/css/app.css` (tanpa build step).

## Data terupdate setiap hari

Vital: data yang berubah harian **diperbarui otomatis setiap hari**, bukan
manual.

- **Mekanisme:** GitHub Actions terjadwal
  (`.github/workflows/update-harian.yml`, cron 00.30 UTC = **07.30 WIB**)
  menjalankan `scripts/update-harian.py`, lalu commit hasilnya ke `main`
  sehingga Vercel auto-deploy. Bisa juga dijalankan manual dari tab Actions
  (workflow_dispatch) atau lokal: `python3 scripts/update-harian.py`.
- **Yang diperbarui:** harga dasar emas batangan Antam 1 gram dari laman
  resmi [Logam Mulia](https://www.logammulia.com/id/harga-emas-hari-ini)
  (nilai awal kalkulator zakat), tanggal Masehi + Hijriah hari berjalan,
  dan stempel "data diperbarui terakhir" yang tampil di strip atas web,
  hero beranda, dan footer. Hasilnya tersimpan di `app/Data/harian.json`,
  dibaca lewat `app/Data/Harian.php`.
- **Gagal aman:** bila laman Logam Mulia tidak terjangkau, harga terakhir
  yang terverifikasi dipertahankan beserta tanggalnya dan kegagalan dicatat
  di `status_pembaruan_terakhir` — angka tidak pernah dikarang.
- **Tanggal Hijriah** adalah perhitungan kalender tabular (hisab);
  penetapan resmi awal bulan mengikuti keputusan pemerintah/Kemenag.
- **Profil lembaga** tidak berubah harian; ditinjau manual berkala dari
  situs resmi masing-masing, tanggal pemeriksaan terakhir tercantum per
  lembaga (`diperiksa` di `app/Data/Lembaga.php`).

## Logo lembaga

Kartu dan profil lembaga menampilkan logo resmi masing-masing dari domain
resmi lembaga (`app/Data/LogoLembaga.php`, URL terverifikasi hidup saat
riset 30 Desember 2026), dengan fallback monogram otomatis bila logo belum
terverifikasi atau gambar gagal dimuat. Logo dan nama lembaga adalah milik
lembaga masing-masing, ditampilkan semata untuk identifikasi; portal ini
independen dan bukan situs resmi lembaga mana pun.

## Struktur

```
app/Data/Lembaga.php    Direktori lembaga nyata + fatwa DSN-MUI
app/Data/LogoLembaga.php URL logo resmi lembaga (domain resmi, terverifikasi)
app/Data/Harian.php     Pembaca data harian (harga emas, tanggal, stempel)
app/Data/harian.json    Data harian hasil pembaruan otomatis
scripts/update-harian.py Skrip pembaruan data harian
.github/workflows/update-harian.yml  Jadwal harian 07.30 WIB
app/Http/Controllers/   Home, Lembaga, Zakat, Ziswaf, Keuangan, Pasar, Edukasi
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
(data lembaga statis terverifikasi, session cookie, cache array). Migrasi users tersedia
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

## Mengaktifkan Login (Database Gratis Neon/Supabase)

Vercel tidak punya database persisten, jadi akun pengguna disimpan di
database eksternal gratis. Langkah persisnya (sekali saja, oleh pemilik akun):

1. Buat akun gratis di [neon.tech](https://neon.tech) (atau
   [supabase.com](https://supabase.com)), buat project database baru,
   region terdekat (mis. Singapore).
2. Salin **connection string pooled**-nya (format
   `postgresql://user:password@host/dbname?sslmode=require`).
3. Di Vercel → project `ekosistem-ekonomi-syariah` → **Settings →
   Environment Variables**, tambahkan `DATABASE_URL` dengan nilai connection
   string itu untuk environment **Production**. Jangan kirim connection
   string lewat chat dan jangan commit ke repo.
4. Jalankan migrasi sekali dari komputer lokal yang punya PHP/Composer,
   memakai connection string yang sama:
   `DATABASE_URL="postgresql://..." php artisan migrate --force`
   (membuat tabel `users`, `password_reset_tokens`, `sessions`,
   `zakat_calculations`).
5. Redeploy di Vercel (Deployments → Redeploy, atau push commit baru).
   Setelah itu `/daftar` dan `/masuk` berfungsi penuh dan riwayat zakat
   pengguna tersimpan di dashboard.

## Langkah Berikutnya

1. **Database eksternal** (Neon/Supabase/MySQL cloud) + model & migrasi untuk
   program ZISWAF, produk, UMKM, artikel (melengkapi data lembaga statis).
2. **Autentikasi** (Laravel Breeze/Fortify) untuk muzakki, UMKM, dan admin.
3. **Pembayaran** zakat/infaq/wakaf via payment gateway syariah/umum
   (mis. Midtrans/Xendit) + pencatatan transaksi dan laporan penyaluran.
4. **Panel admin** untuk mengelola program, katalog, dan materi edukasi.
5. Sertifikasi halal & verifikasi UMKM, notifikasi WhatsApp/email.

## Lisensi

MIT — bebas dikembangkan untuk pembelajaran dan kemaslahatan.
