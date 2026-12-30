@extends('layouts.app')
@section('title', 'Radar Syariah Harian — Ekosistem Ekonomi Syariah')
@section('content')
<section class="panel">
    <p class="hero-eyebrow" style="color:var(--zamrud-700)">Radar Syariah Harian</p>
    <h1 style="margin:.2em 0">Syariah Hari Ini, dalam Satu Pandangan</h1>
    <p>Harga emas, nisab zakat hari ini, penanggalan Hijriah, fatwa DSN-MUI terbaru, dan perkembangan sertifikasi halal — dirangkum dari sumber resmi dan diperbarui berkala.</p>
    <div class="hero-stats" style="margin-top:1rem">
        <div class="hero-stat"><b>{{ \App\Data\Harian::hargaEmasTeks() ?? '—' }}</b><span>Emas Antam 1 gram · {{ \App\Data\Harian::tanggalHargaTeks() }}</span></div>
        <div class="hero-stat"><b>{{ $nisab ? 'Rp' . number_format($nisab, 0, ',', '.') : '—' }}</b><span>Nisab zakat mal hari ini (85 gram emas)</span></div>
        <div class="hero-stat"><b>{{ \App\Data\Harian::tanggalHijriahTeks() ?? '—' }}</b><span>{{ \App\Data\Harian::tanggalMasehi() }}</span></div>
        <div class="hero-stat"><b>07.30 WIB</b><span>Data harian diperbarui otomatis setiap pagi</span></div>
    </div>
    <p class="muted" style="margin-top:.8rem">Sumber harga emas: <a href="{{ \App\Data\Harian::sumberEmas()['url'] }}" target="_blank" rel="noopener">{{ \App\Data\Harian::sumberEmas()['nama'] }}</a>@if(\App\Data\Harian::diperbaruiTeks()) · pembaruan terakhir {{ \App\Data\Harian::diperbaruiTeks() }}@endif. Tanggal Hijriah berdasarkan hisab tabular; penetapan resmi awal bulan mengikuti pemerintah.</p>
    <p><a class="btn btn-gold" href="{{ route('zakat.index') }}">Hitung Zakat dengan Nisab Hari Ini</a></p>
</section>

<h2 class="section-title">Fatwa DSN-MUI Terbaru</h2>
<section class="grid">
    @foreach($fatwa as $f)
        <article class="card">
            <p class="badge">Fatwa {{ $f['nomor'] }}</p>
            <h3>{{ $f['judul'] }}</h3>
            <p class="muted">{{ $f['tanggal'] }}</p>
            <p>{{ $f['ringkasan'] }}</p>
            <p class="muted">Sumber: {{ $f['sumber'] }}</p>
            <a class="card-link" href="{{ $f['url'] }}" target="_blank" rel="noopener">Baca di sumber resmi ↗</a>
        </article>
    @endforeach
</section>

<h2 class="section-title">Sertifikasi Halal Terkini</h2>
<section class="grid">
    @foreach($halal as $h)
        <article class="card">
            <p class="badge">BPJPH</p>
            <h3>{{ $h['judul'] }}</h3>
            <p class="muted">{{ $h['tanggal'] }}</p>
            <p>{{ $h['ringkasan'] }}</p>
            <p class="muted">Sumber: {{ $h['sumber'] }}</p>
            <a class="card-link" href="{{ $h['url'] }}" target="_blank" rel="noopener">Baca di sumber resmi ↗</a>
        </article>
    @endforeach
</section>

<section class="panel">
    <h2>Tentang Radar Ini</h2>
    <p>Harga emas, nisab, dan penanggalan diperbarui otomatis setiap hari pukul 07.30 WIB. Fatwa dan informasi halal ditinjau berkala dari publikasi resmi DSN-MUI, MUI, OJK, dan BPJPH; peninjauan terakhir {{ $tanggalAkses }}. Setiap item mencantumkan tanggal dan sumbernya agar dapat diverifikasi langsung.</p>
</section>
@endsection
