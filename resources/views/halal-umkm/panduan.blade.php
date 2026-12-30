@extends('layouts.app')
@section('title', 'Panduan Sertifikasi Halal UMKM — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Panduan Sertifikasi Halal UMKM', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Panduan Sertifikasi Halal UMKM</h1>
<p class="lead">Jalur resmi sertifikasi halal bagi usaha mikro dan kecil melalui BPJPH: pernyataan halal (self declare) untuk produk berisiko rendah dan proses sederhana, serta jalur reguler dengan pemeriksaan Lembaga Pemeriksa Halal. Seluruh pengajuan dilakukan daring melalui SIHALAL.</p>

<div class="fb-aksi">
    <a class="btn btn-primary" href="https://ptsp.halal.go.id" target="_blank" rel="noopener">Daftar di SIHALAL (PTSP)</a>
    <a class="btn btn-outline-dark" href="https://bpjph.halal.go.id" target="_blank" rel="noopener">Cek Produk Halal BPJPH</a>
    <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Direktori UMKM Halal Ponorogo–Madiun</a>
</div>

<section class="panel">
    <h2>Jadwal Kewajiban Sertifikasi Halal</h2>
    <p>Berdasarkan PP Nomor 40 Tahun 2026, masa penahapan kewajiban sertifikasi halal untuk makanan, minuman, hasil sembelihan, dan jasa penyembelihan dari usaha mikro dan kecil disesuaikan <strong>sampai 17 Oktober 2028</strong>. Untuk usaha menengah dan besar pada kelompok yang sama, kewajiban tersebut telah berlaku sejak 18 Oktober 2024.</p>
    <p>Penyesuaian jadwal bukan penghapusan kewajiban. UMKM yang bersertifikat halal lebih awal memperoleh kepercayaan konsumen, akses pasar yang lebih luas, dan kesiapan penuh sebelum batas penahapan berakhir.</p>
    <div class="dalil-list">
        <blockquote class="dalil">QS Al-Baqarah [2]:168 — Wahai manusia, makanlah dari apa yang ada di bumi yang halal lagi baik.</blockquote>
        <blockquote class="dalil">UU Nomor 33 Tahun 2014 tentang Jaminan Produk Halal — produk yang masuk, beredar, dan diperdagangkan di Indonesia wajib bersertifikat halal, dilaksanakan secara bertahap.</blockquote>
    </div>
</section>

<h2 class="section-title">Pilih Jalur yang Sesuai</h2>
<section class="grid">
    <article class="card">
        <h3>Pernyataan Halal (Self Declare)</h3>
        <p>Untuk UMK dengan bahan yang sudah dipastikan kehalalannya dan proses produksi sederhana. Pelaku usaha menyatakan kehalalan produknya dan diverifikasi oleh Pendamping Proses Produk Halal (Pendamping PPH).</p>
        <p class="badge">Standar layanan 12 hari kerja</p>
        <p><strong>Biaya:</strong> gratis melalui fasilitasi/SEHATI bila kuota tersedia, atau Rp230.000 bila dibiayai sendiri secara sukarela.</p>
    </article>
    <article class="card">
        <h3>Jalur Reguler</h3>
        <p>Untuk produk atau proses yang tidak memenuhi kriteria self declare, atau pelaku usaha yang memilih pemeriksaan Lembaga Pemeriksa Halal (LPH) dan penetapan fatwa MUI.</p>
        <p class="badge">Pemeriksaan LPH paling lama 15 hari kerja</p>
        <p><strong>Biaya:</strong> tarif layanan BPJPH untuk UMK Rp300.000, ditambah biaya pemeriksaan LPH sesuai perhitungan resmi pada tagihan SIHALAL.</p>
    </article>
</section>

<section class="panel">
    <h2>Kriteria Self Declare</h2>
    <p>Menurut Keputusan Kepala BPJPH Nomor 146 Tahun 2025 dan Peraturan BPJPH Nomor 5 Tahun 2025, pelaku usaha yang dapat menempuh pernyataan halal antara lain:</p>
    <ul class="layanan">
        <li>Memiliki NIB skala usaha mikro atau kecil, hasil penjualan tahunan paling banyak Rp15 miliar.</li>
        <li>Paling banyak satu fasilitas produksi dan satu outlet, peralatan sederhana manual atau semi-otomatis, usaha rumahan bukan pabrik.</li>
        <li>Bahan dan proses produksi dipastikan kehalalannya, tidak bersinggungan dengan bahan haram, dan tidak memakai bahan berbahaya.</li>
        <li>Tidak mengandung unsur hewan hasil sembelihan, kecuali berasal dari produsen atau RPH/RPU bersertifikat halal.</li>
        <li>Pengawetan sederhana, tidak memakai kombinasi lebih dari satu metode pengawetan.</li>
        <li>Nama produk yang diajukan paling banyak 10 termasuk varian; warung tegal, warung Sunda, warmindo, dan sejenisnya paling banyak 30 menu.</li>
        <li>Bersedia melengkapi dokumen secara daring melalui SIHALAL dan diverifikasi Pendamping PPH.</li>
    </ul>
    <p>Produk atau proses di luar kriteria tersebut menempuh jalur reguler.</p>
</section>

<section class="panel">
    <h2>Alur Self Declare</h2>
    <ol class="steps">
        <li>Buat akun dan masuk ke SIHALAL di <a href="https://ptsp.halal.go.id" target="_blank" rel="noopener">ptsp.halal.go.id</a>.</li>
        <li>Buat dan ajukan permohonan pernyataan halal; masukkan kode fasilitasi bila memakai SEHATI atau fasilitator lain.</li>
        <li>BPJPH menerbitkan Surat Tanda Terima Dokumen (STTD). Pada jalur bayar sendiri, tagihan diterbitkan dan dibayar terlebih dahulu.</li>
        <li>Pendamping PPH melakukan pendampingan serta verifikasi dan validasi di lokasi usaha.</li>
        <li>BPJPH memverifikasi hasil pendampingan melalui sistem.</li>
        <li>Komite Fatwa Produk Halal bersidang dan menetapkan kehalalan produk.</li>
        <li>BPJPH menerbitkan sertifikat halal; pelaku usaha mengunduhnya di SIHALAL.</li>
    </ol>
    <p class="muted">Standar pelayanan BPJPH: 12 hari kerja. Program SEHATI (Sertifikasi Halal Gratis) dibuka berkala dengan kuota terbatas; ketersediaan kode fasilitasi dan kuota dicek langsung di SIHALAL dan pengumuman resmi BPJPH.</p>
</section>

<section class="panel">
    <h2>Alur Reguler</h2>
    <ol class="steps">
        <li>Ajukan permohonan secara daring di SIHALAL.</li>
        <li>BPJPH memeriksa kelengkapan dokumen dan menetapkan LPH, paling lama 2 hari kerja.</li>
        <li>LPH memeriksa dokumen dan menghitung biaya pemeriksaan; BPJPH menerbitkan tagihan di SIHALAL.</li>
        <li>Pelaku usaha membayar melalui virtual account paling lama 5 hari kerja, lalu BPJPH menerbitkan STTD.</li>
        <li>LPH melakukan pemeriksaan dan/atau pengujian kehalalan, paling lama 15 hari kerja.</li>
        <li>Sidang fatwa MUI menetapkan kehalalan produk, standar 3 hari kerja.</li>
        <li>BPJPH menerbitkan sertifikat halal paling lama 1 hari kerja sejak penetapan diterima; sertifikat diunduh di SIHALAL.</li>
    </ol>
</section>

<section class="panel">
    <h2>Tarif Layanan Resmi BPJPH</h2>
    <div class="fb-table-wrap">
        <table class="table">
            <thead><tr><th>Jalur</th><th>Tarif</th><th>Keterangan</th></tr></thead>
            <tbody>
                <tr><th>Self declare fasilitasi / SEHATI</th><td>Rp0 bagi UMK</td><td>Nilai fasilitasi Rp230.000 ditanggung program atau fasilitator, sesuai ketersediaan kuota.</td></tr>
                <tr><th>Self declare bayar sendiri</th><td>Rp230.000</td><td>Dibiayai sendiri secara sukarela oleh pelaku usaha.</td></tr>
                <tr><th>Reguler UMK</th><td>Rp300.000</td><td>Permohonan Rp200.000 dan sidang fatwa Rp100.000, belum termasuk biaya pemeriksaan LPH.</td></tr>
                <tr><th>Reguler menengah</th><td>Rp5.000.000</td><td>Belum termasuk biaya pemeriksaan LPH.</td></tr>
                <tr><th>Reguler besar / luar negeri</th><td>Rp12.500.000</td><td>Belum termasuk biaya pemeriksaan LPH.</td></tr>
            </tbody>
        </table>
    </div>
    <p class="muted">Tarif layanan Badan Layanan Umum BPJPH berdasarkan PMK Nomor 57/PMK.05/2021 dan keputusan Kepala BPJPH. Biaya pemeriksaan LPH jalur reguler dihitung resmi berdasarkan fasilitas produksi dan kebutuhan pemeriksaan, dan ditagihkan melalui SIHALAL.</p>
</section>

<section class="panel">
    <h2>Checklist Dokumen Siap Salin</h2>
    <div class="fb-copy-box">
        <h3>Self Declare</h3>
        <textarea class="fb-copy-text" id="cek-self-declare" readonly rows="10">Checklist Sertifikasi Halal Self Declare (UMK)
[ ] NIB skala mikro/kecil
[ ] Akun SIHALAL di ptsp.halal.go.id
[ ] Kode fasilitasi (bila memakai SEHATI/fasilitator)
[ ] Penyelia halal: SK penetapan dan salinan KTP
[ ] Nama dan jenis produk (maksimal 10 nama termasuk varian)
[ ] Foto produk
[ ] Daftar bahan yang digunakan
[ ] Penjelasan proses pengolahan (Proses Produk Halal)
Catatan: surat permohonan, ikrar pernyataan kehalalan, manual SJPH, dan laporan pendampingan diterbitkan otomatis oleh SIHALAL berdasarkan data yang diisi.</textarea>
        <div class="fb-copy-row">
            <button class="btn btn-primary" type="button" data-copy-target="cek-self-declare">Salin Checklist Self Declare</button>
            <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
        </div>
    </div>
    <div class="fb-copy-box">
        <h3>Reguler</h3>
        <textarea class="fb-copy-text" id="cek-reguler" readonly rows="10">Checklist Sertifikasi Halal Reguler
[ ] Surat permohonan berbahasa Indonesia kepada BPJPH
[ ] NIB / dokumen perizinan berusaha berbasis risiko
[ ] Data pelaku usaha, jenis layanan, dan jenis produk
[ ] Penyelia halal: KTP, daftar riwayat hidup, SK penetapan
[ ] Sertifikat pelatihan dan/atau kompetensi penyelia halal
[ ] Daftar nama produk dan bahan yang digunakan
[ ] Dokumen proses pengolahan produk
[ ] Dokumen Sistem Jaminan Produk Halal (SJPH)
Pengajuan daring melalui SIHALAL di ptsp.halal.go.id.</textarea>
        <div class="fb-copy-row">
            <button class="btn btn-primary" type="button" data-copy-target="cek-reguler">Salin Checklist Reguler</button>
            <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
        </div>
    </div>
</section>

<section class="panel">
    <h2>Sumber Resmi</h2>
    <p class="muted">Panduan ini disusun dari publikasi resmi BPJPH dan dicek pada 31 Desember 2026. Tarif, kuota SEHATI, dan jadwal dapat berubah; keputusan akhir mengikuti SIHALAL dan pengumuman BPJPH.</p>
    <style>.ux-panduan-sumber a{display:inline-flex;align-items:center;min-height:48px;padding:4px 2px}</style>
    <ul class="layanan ux-panduan-sumber">
        <li><a href="https://bpjph.halal.go.id/read/penyesuaian-penahapan-kewajiban-sertifikasi-halal-diatur-dalam-pp-40-tahun-2026-begini-rinciannya" target="_blank" rel="noopener">BPJPH — Penyesuaian penahapan kewajiban sertifikasi halal PP 40 Tahun 2026</a></li>
        <li><a href="https://ptsp.halal.go.id" target="_blank" rel="noopener">SIHALAL / PTSP BPJPH — pendaftaran sertifikasi halal</a></li>
        <li><a href="https://bpjph.halal.go.id" target="_blank" rel="noopener">BPJPH — cek produk halal dan informasi layanan</a></li>
    </ul>
</section>

<nav class="fb-aksi" aria-label="Langkah berikutnya">
    <a class="btn btn-primary" href="{{ route('umkm-halal.index') }}">Lihat Direktori UMKM Halal</a>
    <a class="btn btn-outline-dark" href="{{ route('pasar.index') }}">Kembali ke Pasar Halal &amp; UMKM</a>
</nav>
@endsection
