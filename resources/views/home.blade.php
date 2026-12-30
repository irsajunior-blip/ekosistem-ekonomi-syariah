@extends('layouts.app')
@section('title', 'Beranda — Ekosistem Ekonomi Syariah Indonesia')
@section('content')
<section class="hero">
    <img class="hero-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="84" height="84">
    <p class="hero-eyebrow">Portal Informasi Ekonomi Syariah Indonesia</p>
    <h1>Satu Ekosistem, Lembaga Nyata: MUI, BSI, BAZNAS, BPJPH &amp; KNEKS</h1>
    <p>Menghubungkan regulator dan fatwa, perbankan syariah, zakat-wakaf, jaminan produk halal, pasar modal syariah, dan edukasi — dengan profil lembaga asli dan tautan ke situs resminya, bukan data contoh.</p>
    <div class="hero-actions">
        <a class="btn btn-gold" href="{{ route('lembaga.index') }}">Jelajahi {{ $totalLembaga }} Lembaga</a>
        <a class="btn btn-outline" href="{{ route('zakat.index') }}">Hitung Zakat</a>
    </div>
    <p class="hero-note">Data lembaga diperiksa dari sumber resmi pada {{ $tanggalAkses }}.</p>
</section>

<h2 class="section-title">Pilar Ekosistem</h2>
<section class="grid">
    @foreach($pilar as $p)
        <article class="card">
            <div class="card-icon">{{ $p['ikon'] }}</div>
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
    <h2>Prinsip yang Kami Pegang</h2>
    <div class="grid grid-3">
        <div><h3>Bebas Riba</h3><p>Keuntungan lahir dari aktivitas riil dan akad yang jelas, bukan bunga atas utang.</p></div>
        <div><h3>Adil &amp; Transparan</h3><p>Risiko dan hasil dibagi proporsional, syarat akad terbuka sejak awal, mengacu fatwa DSN-MUI.</p></div>
        <div><h3>Maslahat &amp; Berkelanjutan</h3><p>Zakat dan wakaf produktif melalui BAZNAS, LAZNAS, dan BWI menggerakkan pemerataan umat.</p></div>
    </div>
</section>
@endsection
