# Ekosistem Ekonomi Syariah

Aplikasi web **Laravel 11** untuk ekosistem ekonomi syariah yang holistik:
keuangan syariah, zakat-infaq-sedekah-wakaf (ZISWAF), pasar halal, UMKM
syariah, dan edukasi literasi, dalam Bahasa Indonesia.

Live di **https://ekosistem-syariah.my.id**, di-deploy ke
**Vercel** memakai runtime PHP komunitas
[`vercel-php`](https://github.com/vercel-community/php) dari repo GitHub
`irsajunior-blip/ekosistem-ekonomi-syariah` (push ke `main` auto-deploy).

> **Sumber data:** direktori memuat profil lembaga ekosistem ekonomi
> syariah Indonesia (MUI, DSN-MUI, KNEKS, OJK, Bank Indonesia, BSI, Bank
> Muamalat, BMT Hasanah Ponorogo, Pegadaian Syariah, BAZNAS, Dompet Dhuafa,
> Lazismu, BWI, BPJPH, LPPOM MUI, IDX Islamic, fintech syariah berizin OJK,
> Takaful Keluarga, BPKH), disusun dari situs resmi masing-masing lembaga
> dan regulasi terkait, ditinjau 30 Desember 2026, di
> `app/Data/Lembaga.php`. Nama dan logo lembaga merupakan milik
> masing-masing lembaga dan ditampilkan untuk keperluan identifikasi;
> transaksi dan layanan dilakukan melalui kanal resmi lembaga terkait.

## Aturan penulisan

Jangan gunakan em dash (U+2014) dan en dash (U+2013) di teks web, judul,
deskripsi meta, materi, data, email, maupun dokumen proyek. Pemilik menilai
tanda itu identik tulisan AI. Pakai koma, titik, titik dua, atau kata
penghubung yang manusiawi. Rentang angka ditulis dengan kata "sampai",
misalnya "Hari 1 sampai 7". Penanda data kosong memakai tanda hubung biasa.

## Fitur / Modul

1. **Beranda** (`/`), pilar ekosistem + lembaga unggulan.
2. **Kalkulator Zakat** (`/kalkulator-zakat`), zakat mal, zakat
   penghasilan/profesi, dan zakat perdagangan. Nisab setara **85 gram emas**,
   kadar **2,5%**, harga emas per gram bisa diubah pengguna. Perhitungan
   dilakukan di sisi server (POST).
3. **Direktori Lembaga** (`/lembaga`, `/lembaga/{slug}`), pencarian dan
   filter kategori lembaga + halaman profil tiap lembaga.
4. **ZISWAF** (`/ziswaf`), BAZNAS, Dompet Dhuafa, Lazismu, dan BWI dengan
   tautan kanal resmi (tanpa angka penggalangan).
5. **Keuangan Syariah** (`/keuangan-syariah`), bank syariah, BMT/koperasi,
   gadai, fintech, asuransi, dan pasar modal syariah +
   **simulasi angsuran murabahah** di sisi server.
6. **Pasar Halal & UMKM** (`/pasar-halal-umkm`), BPJPH, LPPOM MUI, cara cek
   produk halal, dan sertifikasi halal untuk UMKM.
7. **Akun Pengguna** (`/masuk`, `/daftar`, `/dashboard`), login, daftar,
   keluar, dashboard pribadi, dan riwayat hitungan zakat tersimpan.
   Berfungsi penuh setelah database eksternal terhubung (lihat di bawah);
   sebelum itu halaman masuk/daftar menampilkan pemberitahuan status layanan.
8. **Edukasi & Literasi** (`/edukasi`, `/edukasi/{slug}`), materi dasar,
   daftar fatwa DSN-MUI rujukan akad, dan glosarium istilah.

Logo orisinal `public/logo.svg` (kubah/arch emas + bintang delapan sudut di
atas fondasi, hijau zamrud + emas) dipakai di header, hero, halaman
masuk/daftar, footer, dan favicon `public/favicon.svg`.

Desain v5: hijau zamrud + emas premium, hero bergradasi
dengan statistik data harian, strip data harian di bawah header, strip logo
lembaga di beranda, kartu lembaga berlogo resmi, navigasi bawah melayang di
HP, ikon garis SVG orisinal (`resources/views/partials/ikon.blade.php`),
CSS ditulis sendiri di `public/css/app.css` (tanpa build step).

## Data terupdate setiap hari

Vital: data yang berubah harian **diperbarui otomatis setiap hari**, bukan
manual.

- **Mekanisme:** jadwal Muse setiap pagi menjalankan
  `scripts/update-harian.py`, lalu hasilnya **wajib di-push ke GitHub
  `main`** (`app/Data/harian.json`) sehingga Vercel auto-deploy, dan
  **wajib dibuktikan tampil di situs live** dengan
  `python3 scripts/update-harian.py --verifikasi-live` (harga yang sama
  harus muncul di beranda dan kalkulator zakat live). Update yang hanya
  berhenti di workspace dianggap gagal. Workflow GitHub Actions di
  `.github/workflows/update-harian.yml` belum ter-push karena izin
  workflows, jadi jangan mengandalkannya.
- **Yang diperbarui:** harga dasar emas batangan Antam 1 gram dari laman
  resmi [Logam Mulia](https://www.logammulia.com/id/harga-emas-hari-ini)
  (nilai awal kalkulator zakat), tanggal Masehi + Hijriah hari berjalan,
  dan stempel "data diperbarui terakhir" yang tampil di strip atas web,
  hero beranda, dan footer. Hasilnya tersimpan di `app/Data/harian.json`,
  dibaca lewat `app/Data/Harian.php`.
- **Gagal aman:** bila laman Logam Mulia tidak terjangkau, harga terakhir
  yang terverifikasi dipertahankan beserta tanggalnya dan kegagalan dicatat
  di `status_pembaruan_terakhir`, nilai terakhir yang terverifikasi tetap ditampilkan beserta tanggalnya.
- **Tanggal Hijriah** adalah perhitungan kalender tabular (hisab);
  penetapan resmi awal bulan mengikuti keputusan pemerintah/Kemenag.
- **Profil lembaga** tidak berubah harian; ditinjau manual berkala dari
  situs resmi masing-masing, tanggal pemeriksaan terakhir tercantum per
  lembaga (`diperiksa` di `app/Data/Lembaga.php`).

## Logo lembaga

Kartu dan profil lembaga menampilkan logo resmi masing-masing dari domain
resmi lembaga (`app/Data/LogoLembaga.php`, URL terverifikasi hidup saat
riset 30 Desember 2026), dengan fallback monogram otomatis bila logo belum
terverifikasi atau gambar gagal dimuat. Nama dan logo lembaga merupakan
milik masing-masing lembaga dan ditampilkan untuk keperluan identifikasi.

## Struktur

```
app/Data/Lembaga.php    Direktori lembaga + fatwa DSN-MUI
app/Data/LogoLembaga.php URL logo resmi lembaga (domain resmi, terverifikasi)
app/Data/Harian.php     Pembaca data harian (harga emas, tanggal, stempel)
app/Data/harian.json    Data harian hasil pembaruan otomatis
scripts/update-harian.py Skrip pembaruan data harian
.github/workflows/update-harian.yml  Jadwal harian 07.30 WIB
app/Http/Controllers/   Home, Lembaga, Zakat, Ziswaf, Keuangan, Pasar, Edukasi
app/Models/User.php     Model akun pengguna
bootstrap/app.php       Konfigurasi aplikasi Laravel 11
config/                 Konfigurasi standar (app, database, session, cache, ...)
database/               Migrasi users + seeder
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
(data lembaga terverifikasi, session cookie, cache array). Migrasi users tersedia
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
   | `APP_URL` | https://ekosistem-syariah.my.id (domain resmi) |
   | `SESSION_DRIVER` | `cookie` |
   | `CACHE_STORE` | `array` |
   | `LOG_CHANNEL` | `stderr` |

4. Klik **Deploy**, lalu buka URL deployment-nya.

### Batasan Laravel di Vercel (penting)

Vercel adalah platform serverless untuk JavaScript; PHP berjalan lewat
runtime komunitas `vercel-php`. Konsekuensinya:

- **Filesystem tidak persisten**, file yang ditulis saat runtime (upload,
  log file, cache file, session file) akan hilang. Gunakan
  `SESSION_DRIVER=cookie`, `CACHE_STORE=array` (atau Redis eksternal), dan
  simpan upload ke object storage (S3/Cloudflare R2/Supabase Storage).
- **Database harus eksternal**, tidak ada MySQL/SQLite persisten di Vercel.
  Gunakan Neon/Supabase (PostgreSQL) atau MySQL cloud, lalu isi
  `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
  (atau `DB_URL`) di environment variable Vercel.
- **APP_KEY wajib** di environment variable; tanpa itu enkripsi session/cookie
  gagal.
- **Queue/scheduler** tidak berjalan sebagai proses latar; gunakan
  `QUEUE_CONNECTION=sync` untuk sekarang, atau layanan eksternal nanti.
- Cold start dan batas waktu eksekusi serverless berlaku.

Bila nanti aplikasi tumbuh (auth penuh, pembayaran, upload banyak), pertimbangkan
hosting PHP konvensional (VPS, Railway, Render, Laravel Forge/Cloud), kode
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


## Verifikasi Email dan Anti Akun Bodong

Pendaftaran tidak langsung mengaktifkan dashboard. Skemanya:

1. Setelah daftar, akun berstatus **belum terverifikasi**. Pengguna hanya
   dapat membuka halaman `/verifikasi-email`, mengirim ulang tautan,
   mengganti alamat email, keluar, atau menghapus akun. Dashboard dan
   penyimpanan data personal (riwayat zakat, skor kesiapan, pengingat
   haul) terkunci middleware `verified` sampai email terverifikasi.
2. Tautan verifikasi **bertanda tangan dan kedaluwarsa dalam 60 menit**
   (`/verifikasi-email/{id}/{hash}`, middleware `signed`). Kirim ulang
   dibatasi jeda 1 menit dan maksimal 5 kali per hari per akun, dicatat
   di tabel `email_verification_sends`.
3. Pendaftaran dilindungi berlapis: captcha hitungan sederhana,
   honeypot, waktu isi minimum 3 detik, blokir domain email sekali
   pakai (disposable), kata sandi minimal 10 karakter dengan huruf
   besar, huruf kecil, dan angka, serta batas laju berbasis basis data
   (maksimal 5 pendaftaran per IP per jam dan 3 per email per hari,
   tabel `auth_attempts`, cache serverless tidak persisten, jadi batas
   laju tidak mengandalkan cache).
4. Akun belum terverifikasi **dihapus otomatis setelah 14 hari** beserta
   data pribadinya, secara idempoten dari `DatabaseSetup::cleanup()`.
   Penghapusan hanya berjalan setelah layanan email aktif, agar pengguna
   yang mendaftar sebelum email dapat dikirim tidak kehilangan akun
   sebelum sempat memverifikasi.
5. Bila layanan email belum dikonfigurasi, halaman daftar dan halaman
   verifikasi menyatakannya secara jujur: akun tersimpan sebagai belum
   terverifikasi dan tautan belum dapat dikirim. Tidak ada klaim email
   terkirim.

### Mengaktifkan pengiriman email gratis (Resend, disarankan)

Sekali saja, oleh pemilik akun. Jangan kirim kunci API lewat chat dan
jangan commit ke repo.

1. Buat akun gratis di [resend.com](https://resend.com).
2. Untuk mengirim ke semua pengguna, tambahkan dan verifikasi domain
   Anda di Resend (Domains → Add Domain), lalu pasang catatan DNS
   SPF/DKIM yang diberikan Resend pada domain tersebut. Tanpa domain
   terverifikasi, alamat pengirim bawaan `onboarding@resend.dev` hanya
   dapat mengirim ke alamat email pemilik akun Resend, cukup untuk
   uji coba, belum cukup untuk pengguna umum.
3. Buat API key di Resend (API Keys → Create API Key).
4. Di Vercel → project `ekosistem-ekonomi-syariah` → **Settings →
   Environment Variables** (Production), isi:
   - `RESEND_API_KEY` = API key dari Resend (tipe Secret).
   - `MAIL_FROM_ADDRESS` = alamat pengirim pada domain terverifikasi,
     misalnya `halo@domain-anda.id`.
   - `MAIL_FROM_NAME` = `Ekosistem Ekonomi Syariah`.
5. Redeploy di Vercel. Setelah itu pendaftaran dan tombol kirim ulang
   benar-benar mengirim tautan verifikasi.

Alternatif SMTP: isi `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`
(umumnya 587), `MAIL_USERNAME`, `MAIL_PASSWORD`, dan
`MAIL_FROM_ADDRESS` dari penyedia email Anda di Environment Variables
Vercel, lalu redeploy.

### Mengaktifkan Masuk dengan Google

Tombol Masuk dengan Google sudah terpasang di halaman masuk dan daftar.
Akun hanya dibuat atau ditautkan bila Google menyatakan email pengguna
terverifikasi; akun baru langsung aktif dan menerima ID Unique berikutnya.
Sekali saja, oleh pemilik akun:

1. Buka Google Cloud Console, buat atau pilih project, lalu buka
   **APIs & Services → OAuth consent screen**: tipe **External**, nama
   aplikasi `Ekosistem Ekonomi Syariah`, email dukungan dan kontak
   pengembang memakai email pemilik, lalu publikasikan (Publish app).
2. Buka **APIs & Services → Credentials → Create Credentials → OAuth
   client ID**, tipe **Web application**, nama `Ekosistem Ekonomi Syariah`.
3. **Authorized JavaScript origins**: `https://ekosistem-syariah.my.id`
4. **Authorized redirect URIs** (persis, tanpa garis miring di akhir):
   `https://ekosistem-syariah.my.id/auth/google/callback`
5. Di Vercel → project `ekosistem-ekonomi-syariah` → **Settings →
   Environment Variables** (Production), isi `GOOGLE_CLIENT_ID` dan
   `GOOGLE_CLIENT_SECRET` dari client tersebut (tipe Secret). Jangan kirim
   client secret lewat chat dan jangan commit ke repo.
6. Redeploy di Vercel, lalu uji tombol Masuk dengan Google sampai masuk
   ke dashboard.

Selama kedua environment variable itu kosong, tombol tetap tampil dengan
keterangan jujur bahwa masuk dengan Google sedang disiapkan, dan menekan
tombolnya mengembalikan pengguna ke halaman masuk dengan pesan yang sama.

## Kemitraan Berbayar dan Kontak Sponsor

Halaman `/kerja-sama` membuka kemitraan berbayar tanpa paket dan harga
yang seragam. Bentuk kerja sama, penempatan, jadwal, serta nilai
kemitraan dibahas langsung berdasarkan pengajuan dan disepakati bersama
antara pengaju dan pemilik portal sebelum kerja sama dimulai. Kebijakan
iklan halal tetap berlaku: hanya produk dan layanan halal, tanpa judi,
pinjaman ribawi, produk tidak halal, investasi bodong, atau klaim
keuntungan pasti.

Untuk menampilkan kontak langsung di halaman tersebut, pemilik mengisi
Environment Variables berikut di Vercel → project
`ekosistem-ekonomi-syariah` → **Settings → Environment Variables**
(Production), lalu redeploy:

- `SPONSOR_CONTACT_EMAIL`, alamat email pemilik/portal untuk pengajuan
  kemitraan. Ditampilkan sebagai tautan email.
- `SPONSOR_CONTACT_WHATSAPP`, nomor WhatsApp pemilik, misalnya format
  internasional `+62...` atau format lokal `08...`. Ditampilkan sebagai
  tautan `wa.me`.

Bila keduanya belum diisi, halaman tidak mengarang kontak: pengajuan
tetap dapat dikirim melalui formulir resmi di `/kerja-sama`, dan halaman
menyatakan kontak langsung akan ditampilkan setelah diatur pemilik.

Setiap pengajuan yang masuk tersimpan dan tampil di dashboard pemilik
(ID Unique : 1). Aplikasi juga mengirim pemberitahuan email kepada
pemilik ID Unique : 1 melalui pengirim Resend/SMTP yang sudah
dikonfigurasi. Bila pengiriman email gagal, pengajuan tetap tersimpan
dan tetap tampil di dashboard.

## Keamanan, Cadangan, dan Search Engine

Standar operasi portal sejak 31 Desember 2026:

1. Seluruh halaman web mengirim header keamanan melalui
   `app/Http/Middleware/SecurityHeaders.php`: kebijakan sumber daya,
   larangan dibingkai situs lain, perlindungan MIME sniffing, kebijakan
   referrer, pembatasan izin peramban, dan HSTS pada produksi. Versi PHP
   tidak diumumkan lewat header.
2. Formulir masuk, daftar, verifikasi email, akun, kerja sama, dan
   kalkulator dibatasi laju permintaannya. CSRF Laravel tetap aktif pada
   formulir POST, kata sandi di-hash, tautan verifikasi bertanda tangan,
   dan masuk Google memeriksa status email terverifikasi dari Google.
3. Batas jujur saat ini: cache produksi masih array per instans
   serverless, jadi pembatasan laju adalah lapisan pertahanan, bukan
   pagar global yang sempurna. Kebijakan sumber daya masih mengizinkan
   gaya dan skrip sebaris antarmuka. Tahap berikutnya adalah cache
   bersama yang persisten dan pemindahan skrip sebaris ke berkas
   terpisah agar kebijakan dapat diperketat.
4. Rahasia hanya tinggal di environment variable Vercel dan penyedia
   terkait. Rahasia yang pernah terkirim lewat chat wajib diganti di
   penyedia, lalu nilai barunya ditempel langsung oleh pemilik ke
   Vercel. Akun Google, GitHub, Vercel, Cloudflare, Neon, dan Resend
   wajib memakai verifikasi dua langkah.
5. Cadangan: kode dan data terkurasi terpelihara di GitHub, sedangkan
   data anggota tinggal di Neon. Pemilik perlu memeriksa berkala fitur
   pemulihan titik waktu Neon dan menyimpan ekspor basis data di tempat
   pribadi yang aman sebelum perubahan besar. Jangan menaruh ekspor atau
   kredensial di repo.
6. Dependensi Laravel dan runtime PHP ditinjau berkala. Perbarui hanya
   setelah membaca catatan rilis, lalu uji halaman kunci dan alur akun
   pada situs live sebelum menyatakan selesai.
7. Search engine: nama brand utama adalah Ekosistem Syariah, dengan
   nama alternatif Ekosistem Ekonomi Syariah dan Ekosistem Syariah
   Indonesia pada data terstruktur. Sitemap, canonical, robots, dan
   deskripsi per halaman dipelihara dari kode. Peringkat tidak dapat
   dijanjikan; yang dikerjakan adalah sinyal brand yang konsisten,
   konten berbobot dari sumber resmi, tautan internal, kecepatan, dan
   pemantauan Search Console serta Bing Webmaster Tools.
8. Laporan keamanan diarahkan melalui `/.well-known/security.txt`.

## Langkah Berikutnya

1. **Database eksternal** (Neon/Supabase/MySQL cloud) + model & migrasi untuk
   program ZISWAF, produk, UMKM, artikel (melengkapi data lembaga).
2. **Autentikasi** (Laravel Breeze/Fortify) untuk muzakki, UMKM, dan admin.
3. **Pembayaran** zakat/infaq/wakaf via payment gateway syariah/umum
   (mis. Midtrans/Xendit) + pencatatan transaksi dan laporan penyaluran.
4. **Panel admin** untuk mengelola program, katalog, dan materi edukasi.
5. Sertifikasi halal & verifikasi UMKM, notifikasi WhatsApp/email.

## Lisensi

MIT, bebas dikembangkan untuk pembelajaran dan kemaslahatan.
