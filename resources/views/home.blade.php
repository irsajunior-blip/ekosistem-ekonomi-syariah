@extends('layouts.app')
@section('title', 'Beranda — Ekosistem Ekonomi Syariah')
@section('content')
<section class="hero">
    <h1>Ekosistem Ekonomi Syariah yang Holistik</h1>
    <p>Menghubungkan keuangan syariah, zakat-infaq-sedekah-wakaf, pasar halal, UMKM, dan edukasi literasi dalam satu platform yang adil, transparan, dan membawa maslahat.</p>
    <div class="hero-actions">
        <a class="btn btn-gold" href="{{ route('zakat.index') }}">Hitung Zakat</a>
        <a class="btn btn-outline" href="{{ route('edukasi.index') }}">Mulai Belajar</a>
    </div>
</section>

<section class="stats">
    @foreach($statistik as $s)
        <div class="stat-card"><div class="stat-value">{{ $s['nilai'] }}</div><div class="stat-label">{{ $s['label'] }}</div></div>
    @endforeach
</section>

<h2 class="section-title">Pilar Ekosistem</h2>
<section class="grid">
    @foreach($pilar as $p)
        <article class="card">
            <div class="card-icon">{{ $p['ikon'] }}</div>
            <h3>{{ $p['judul'] }}</h3>
            <p>{{ $p['deskripsi'] }}</p>
            <p class="badge">{{ $p['statistik'] }}</p>
            <a class="card-link" href="{{ route($p['route']) }}">Jelajahi →</a>
        </article>
    @endforeach
</section>

<section class="panel">
    <h2>Prinsip yang Kami Pegang</h2>
    <div class="grid grid-3">
        <div><h3>Bebas Riba</h3><p>Keuntungan lahir dari aktivitas riil dan akad yang jelas, bukan bunga atas utang.</p></div>
        <div><h3>Adil &amp; Transparan</h3><p>Risiko dan hasil dibagi secara proporsional, syarat akad terbuka sejak awal.</p></div>
        <div><h3>Maslahat &amp; Berkelanjutan</h3><p>ZISWAF dan wakaf produktif menggerakkan pemerataan dan kemandirian umat.</p></div>
    </div>
</section>
@endsection
