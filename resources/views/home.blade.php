@extends('layouts.app')
@section('title', 'Beranda — Ekosistem Ekonomi Syariah Indonesia')
@section('content')
<section class="hero">
    <img class="hero-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="84" height="84">
    <p class="hero-eyebrow">Ekosistem Ekonomi Syariah Indonesia</p>
    <h1>Menggerakkan Ekonomi Syariah Indonesia dalam Satu Ekosistem</h1>
    <p>Regulator dan fatwa, perbankan syariah, zakat dan wakaf, jaminan produk halal, pasar modal syariah, serta edukasi — terhubung dalam satu portal dengan profil lembaga dan akses langsung ke kanal resminya.</p>
    <div class="hero-actions">
        <a class="btn btn-gold" href="{{ route('lembaga.index') }}">Jelajahi {{ $totalLembaga }} Lembaga</a>
        <a class="btn btn-outline" href="{{ route('zakat.index') }}">Hitung Zakat</a>
    </div>
    <div class="hero-stats">
        <div class="hero-stat"><b>{{ $totalLembaga }} Lembaga</b><span>Profil &amp; kanal resmi</span></div>
        <div class="hero-stat"><b>{{ \App\Data\Harian::hargaEmasTeks() ?? '—' }}</b><span>Emas Antam 1 gram · {{ \App\Data\Harian::tanggalHargaTeks() }}</span></div>
        <div class="hero-stat"><b>{{ \App\Data\Harian::tanggalHijriahTeks() ?? '—' }}</b><span>{{ \App\Data\Harian::tanggalMasehi() }}</span></div>
        <div class="hero-stat"><b>Setiap Hari</b><span>Data diperbarui otomatis pukul 07.30 WIB</span></div>
    </div>
    <p class="hero-note">Profil lembaga ditinjau dari sumber resmi, terakhir {{ $tanggalAkses }}. Harga emas dan penanggalan Hijriah diperbarui otomatis setiap hari.</p>
</section>

<h2 class="section-title">Lembaga dalam Ekosistem</h2>
<section class="logo-strip">
    @foreach(\App\Data\Lembaga::all() as $l)
        <a href="{{ route('lembaga.show', $l['slug']) }}">
            @include('partials.logo-lembaga', ['l' => $l])
            <span>{{ $l['slug'] === 'dompet-dhuafa' ? $l['nama'] : $l['singkatan'] }}</span>
        </a>
    @endforeach
</section>

<h2 class="section-title">Pilar Ekosistem</h2>
<section class="grid">
    @foreach($pilar as $p)
        <article class="card">
            <div class="card-icon">@include('partials.ikon', ['nama' => $p['ikon']])</div>
            <h3>{{ $p['judul'] }}</h3>
            <p>{{ $p['deskripsi'] }}</p>
            <p class="badge">{{ $p['badge'] }}</p>
            <a class="card-link" href="{{ route($p['route']) }}">Jelajahi →</a>
        </article>
    @endforeach
</section>

<h2 class="section-title">Lembaga Unggulan</h2>
<section class="grid">
    @foreach($unggulan as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
    @endforeach
</section>

<section class="panel">
    <h2>Prinsip Ekonomi Syariah</h2>
    <div class="grid grid-3">
        <div><h3>Bebas Riba</h3><p>Keuntungan lahir dari aktivitas riil dan akad yang jelas, bukan bunga atas utang.</p></div>
        <div><h3>Adil &amp; Transparan</h3><p>Risiko dan hasil dibagi proporsional, syarat akad terbuka sejak awal, mengacu fatwa DSN-MUI.</p></div>
        <div><h3>Maslahat &amp; Berkelanjutan</h3><p>Zakat dan wakaf produktif melalui BAZNAS, LAZNAS, dan BWI menggerakkan pemerataan umat.</p></div>
    </div>
</section>
@endsection
