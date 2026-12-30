@extends('layouts.app')
@section('title', 'Beranda — Ekosistem Ekonomi Syariah Indonesia')
@section('content')
<section class="hero hero-home" aria-labelledby="judul-beranda">
    <div class="hero-top">
        <img class="hero-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="40" height="40">
        <p class="hero-eyebrow">Ekosistem Ekonomi Syariah Indonesia</p>
    </div>
    <h1 id="judul-beranda">Menggerakkan Ekonomi Syariah Indonesia dalam Satu Ekosistem</h1>
    <p class="hero-lead">Regulator, perbankan, zakat dan wakaf, halal, pasar modal, dan edukasi syariah dalam satu portal.</p>
    <div class="hero-actions">
        <a class="btn btn-gold" href="{{ route('lembaga.index') }}">Jelajahi {{ $totalLembaga }} Lembaga</a>
        <a class="btn btn-outline" href="{{ route('zakat.index') }}">Hitung Zakat</a>
    </div>
    <div class="hero-stats" aria-label="Data hari ini">
        <div class="hero-stat"><b>{{ $totalLembaga }}</b><span>Lembaga ekosistem</span></div>
        <div class="hero-stat"><b>{{ \App\Data\Harian::hargaEmasTeks() ?? '—' }}</b><span>Emas Antam / gram @if(\App\Data\Harian::tanggalHargaSingkat()) · per {{ \App\Data\Harian::tanggalHargaSingkat() }}@endif</span></div>
        <div class="hero-stat"><b>{{ \App\Data\Harian::tanggalHijriahTeks() ?? '—' }}</b><span>Tanggal Hijriah</span></div>
        <div class="hero-stat"><b>{{ count(\App\Data\JejakLokal::all()) }}</b><span>Titik lokal Ponorogo–Madiun</span></div>
    </div>
    <p class="hero-note">Profil lembaga ditinjau dari publikasi resmi, terakhir {{ $tanggalAkses }}. Tanggal mengikuti waktu Asia/Jakarta; harga emas Antam diperbarui otomatis setiap pagi.</p>
</section>

<section class="section" aria-labelledby="judul-lembaga-ekosistem">
<h2 class="section-title" id="judul-lembaga-ekosistem">Lembaga dalam Ekosistem</h2>
<div class="logo-strip">
    @foreach(\App\Data\Lembaga::all() as $l)
        <a href="{{ route('lembaga.show', $l['slug']) }}">
            @include('partials.logo-lembaga', ['l' => $l])
            <span>{{ $l['slug'] === 'dompet-dhuafa' ? $l['nama'] : $l['singkatan'] }}</span>
        </a>
    @endforeach
</div>
</section>

<section class="section" aria-labelledby="judul-fitur-unggulan">
<h2 class="section-title" id="judul-fitur-unggulan">Fitur Unggulan Ekosistem</h2>
<div class="grid grid-fitur">
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</div>
        <h3>Skor Kesiapan Syariah</h3>
        <p>Ukur kesiapan keuangan syariah Anda dalam sepuluh aspek, lalu terima peta jalan personal beserta rekomendasi lembaga dan materi.</p>
        <p class="badge">Personal · 2 menit</p>
        <a class="card-link" href="{{ route('skor.index') }}">Mulai pengukuran @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'edukasi'])</div>
        <h3>Radar Syariah Harian</h3>
        <p>Harga emas terbaru, nisab zakat, tanggal Hijriah hari ini, fatwa DSN-MUI terbaru, dan perkembangan sertifikasi halal dalam satu pandangan.</p>
        <p class="badge">Diperbarui setiap hari</p>
        <a class="card-link" href="{{ route('radar.index') }}">Lihat radar hari ini @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'lembaga'])</div>
        <h3>Jejak Ponorogo–Madiun</h3>
        <p>{{ count(\App\Data\JejakLokal::all()) }} lembaga dan titik ekonomi syariah di Ponorogo dan Madiun: BMT, perbankan syariah, zakat, kampung halal, pesantren, dan kampus.</p>
        <p class="badge">Ciri khas lokal</p>
        <a class="card-link" href="{{ route('jejak.index') }}">Jelajahi jejak lokal @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'keuangan'])</div>
        <h3>Simulasi Akad Interaktif</h3>
        <p>Bandingkan murabahah dengan kredit konvensional serta wadiah dengan mudharabah, lengkap dengan penjelasan akad dan dalilnya.</p>
        <p class="badge">Murabahah · Wadiah · Mudharabah</p>
        <a class="card-link" href="{{ route('simulasi.index') }}">Coba simulasi @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'ziswaf'])</div>
        <h3>Tanya Syariah Berdalil</h3>
        <p>Ajukan pertanyaan ekonomi syariah dan terima jawaban dari materi terkurasi, wajib disertai dalil ayat, hadis, atau fatwa beserta sumbernya.</p>
        <p class="badge">Setiap jawaban berdalil</p>
        <a class="card-link" href="{{ route('tanya.index') }}">Bertanya sekarang @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</div>
        <h3>Kalkulator Faraid</h3>
        <p>Pembagian waris Islam untuk ahli waris inti setelah utang dan wasiat, lengkap kaidah, dalil QS An-Nisa, dan ringkasan siap salin untuk keluarga.</p>
        <p class="badge">Waris Islam berdalil</p>
        <a class="card-link" href="{{ route('faraid.index') }}">Hitung pembagian waris @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'edukasi'])</div>
        <h3>Kalender dan Pengingat Syariah</h3>
        <p>Tanggal Hijriah hari ini, hitung mundur Ramadan dan hari raya, hari penting Islam, serta pengingat jatuh tempo haul zakat dari nisab terkini.</p>
        <p class="badge">Hijriah · Haul zakat</p>
        <a class="card-link" href="{{ route('kalender.index') }}">Lihat kalender syariah @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'pasar'])</div>
        <h3>Panduan Sertifikasi Halal UMKM</h3>
        <p>Alur self declare dan reguler BPJPH, kriteria, tarif layanan resmi, jadwal penahapan sampai 2028, dan checklist dokumen siap salin.</p>
        <p class="badge">SIHALAL · SEHATI · BPJPH</p>
        <a class="card-link" href="{{ route('halal.panduan') }}">Baca panduan halal @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'pasar'])</div>
        <h3>UMKM Halal Ponorogo–Madiun</h3>
        <p>Direktori UMKM dan produk halal lokal Ponorogo dan Madiun dari sumber publik resmi, lengkap status halal dan sumber verifikasi per entri.</p>
        <p class="badge">Produk halal lokal</p>
        <a class="card-link" href="{{ route('umkm-halal.index') }}">Jelajahi UMKM halal lokal @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
    </article>
</div>
</section>

@include('partials.sponsor')

<section class="section" aria-labelledby="judul-pilar">
<h2 class="section-title" id="judul-pilar">Pilar Ekosistem</h2>
<div class="grid grid-fitur">
    @foreach($pilar as $p)
        <article class="card">
            <div class="card-icon">@include('partials.ikon', ['nama' => $p['ikon']])</div>
            <h3>{{ $p['judul'] }}</h3>
            <p>{{ $p['deskripsi'] }}</p>
            <p class="badge">{{ $p['badge'] }}</p>
            <a class="card-link" href="{{ route($p['route']) }}">Jelajahi @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
        </article>
    @endforeach
</div>
</section>

<section class="section" aria-labelledby="judul-lembaga-unggulan">
<h2 class="section-title" id="judul-lembaga-unggulan">Lembaga Unggulan</h2>
<div class="grid">
    @foreach($unggulan as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
    @endforeach
</div>
</section>

<section class="panel home-prinsip" aria-labelledby="judul-prinsip">
    <h2 id="judul-prinsip">Prinsip Ekonomi Syariah</h2>
    <div class="grid grid-3">
        <div class="prinsip-item"><h3>Bebas Riba</h3><p>Keuntungan lahir dari aktivitas riil dan akad yang jelas, bukan bunga atas utang.</p></div>
        <div class="prinsip-item"><h3>Adil &amp; Transparan</h3><p>Risiko dan hasil dibagi proporsional, syarat akad terbuka sejak awal, mengacu fatwa DSN-MUI.</p></div>
        <div class="prinsip-item"><h3>Maslahat &amp; Berkelanjutan</h3><p>Zakat dan wakaf produktif melalui BAZNAS, LAZNAS, dan BWI menggerakkan pemerataan umat.</p></div>
    </div>
</section>
@endsection
