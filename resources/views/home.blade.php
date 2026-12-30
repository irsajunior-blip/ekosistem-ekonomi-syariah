@extends('layouts.app')
@section('title', \App\Support\Bahasa::t('home.title'))
@section('content')
<section class="hero hero-home" aria-labelledby="judul-beranda">
    <div class="hero-top">
        <img class="hero-logo" src="{{ asset('logo.svg') }}" alt="{{ \App\Support\Bahasa::t('logo.alt') }}" width="40" height="40">
        <p class="hero-eyebrow">{{ \App\Support\Bahasa::t('home.eyebrow') }}</p>
    </div>
    <h1 id="judul-beranda">{{ \App\Support\Bahasa::t('home.h1') }}</h1>
    <p class="hero-lead">{{ \App\Support\Bahasa::t('home.lead') }}</p>
    <div class="hero-actions">
        <a class="btn btn-gold" href="{{ route('lembaga.index') }}">{{ \App\Support\Bahasa::t('home.explore', ['count' => $totalLembaga]) }}</a>
        <a class="btn btn-outline" href="{{ route('zakat.index') }}">{{ \App\Support\Bahasa::t('home.zakat') }}</a>
    </div>
    <div class="hero-stats" aria-label="{{ \App\Support\Bahasa::t('home.today') }}">
        <div class="hero-stat"><b>{{ $totalLembaga }}</b><span>{{ \App\Support\Bahasa::t('home.stat_institutions') }}</span></div>
        <div class="hero-stat"><b>{{ \App\Data\Harian::hargaEmasTeks() ?? '—' }}</b><span>{{ \App\Support\Bahasa::t('home.stat_gold') }} @if(\App\Data\Harian::tanggalHargaSingkat()) · {{ \App\Support\Bahasa::t('home.stat_gold_date', ['date' => \App\Data\Harian::tanggalHargaSingkat()]) }}@endif</span></div>
        <div class="hero-stat"><b>{{ \App\Support\Bahasa::tanggalHijriah() }}</b><span>{{ \App\Support\Bahasa::t('home.stat_hijri') }}</span></div>
        <div class="hero-stat"><b>{{ count(\App\Data\JejakLokal::all()) }}</b><span>{{ \App\Support\Bahasa::t('home.stat_local') }}</span></div>
    </div>
    <p class="hero-note">{{ \App\Support\Bahasa::t('home.note', ['date' => $tanggalAkses]) }}</p>
</section>

<section class="section" aria-labelledby="judul-lembaga-ekosistem">
<h2 class="section-title" id="judul-lembaga-ekosistem">{{ \App\Support\Bahasa::t('home.institutions') }}</h2>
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
<h2 class="section-title" id="judul-fitur-unggulan">{{ \App\Support\Bahasa::t('home.features') }}</h2>
<div class="grid grid-fitur">
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</div>
        <h3>{{ \App\Support\Bahasa::t('f1t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f1') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f1b') }}</p>
        <a class="card-link" href="{{ route('skor.index') }}">{{ \App\Support\Bahasa::t('f1c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'edukasi'])</div>
        <h3>{{ \App\Support\Bahasa::t('f2t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f2') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f2b') }}</p>
        <a class="card-link" href="{{ route('radar.index') }}">{{ \App\Support\Bahasa::t('f2c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'lembaga'])</div>
        <h3>Jejak Ponorogo–Madiun</h3>
        <p>{{ \App\Support\Bahasa::t('f3', ['count' => count(\App\Data\JejakLokal::all())]) }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f3b') }}</p>
        <a class="card-link" href="{{ route('jejak.index') }}">{{ \App\Support\Bahasa::t('f3c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'keuangan'])</div>
        <h3>{{ \App\Support\Bahasa::t('f4t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f4') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f4b') }}</p>
        <a class="card-link" href="{{ route('simulasi.index') }}">{{ \App\Support\Bahasa::t('f4c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'ziswaf'])</div>
        <h3>{{ \App\Support\Bahasa::t('f5t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f5') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f5b') }}</p>
        <a class="card-link" href="{{ route('tanya.index') }}">{{ \App\Support\Bahasa::t('f5c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</div>
        <h3>{{ \App\Support\Bahasa::t('f6t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f6') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f6b') }}</p>
        <a class="card-link" href="{{ route('faraid.index') }}">{{ \App\Support\Bahasa::t('f6c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'edukasi'])</div>
        <h3>{{ \App\Support\Bahasa::t('f7t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f7') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f7b') }}</p>
        <a class="card-link" href="{{ route('kalender.index') }}">{{ \App\Support\Bahasa::t('f7c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'pasar'])</div>
        <h3>{{ \App\Support\Bahasa::t('f8t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f8') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f8b') }}</p>
        <a class="card-link" href="{{ route('halal.panduan') }}">{{ \App\Support\Bahasa::t('f8c') }}</a>
    </article>
    <article class="card">
        <div class="card-icon">@include('partials.ikon', ['nama' => 'pasar'])</div>
        <h3>{{ \App\Support\Bahasa::t('f9t') }}</h3>
        <p>{{ \App\Support\Bahasa::t('f9') }}</p>
        <p class="badge">{{ \App\Support\Bahasa::t('f9b') }}</p>
        <a class="card-link" href="{{ route('umkm-halal.index') }}">{{ \App\Support\Bahasa::t('f9c') }}</a>
    </article>
</div>
</section>

@include('partials.sponsor')

<section class="section" aria-labelledby="judul-pilar">
<h2 class="section-title" id="judul-pilar">{{ \App\Support\Bahasa::t('home.pillars') }}</h2>
<div class="grid grid-fitur">
    @foreach($pilar as $p)
        <article class="card">
            <div class="card-icon">@include('partials.ikon', ['nama' => $p['ikon']])</div>
            <h3>{{ \App\Support\Bahasa::t('pillar.'.$p['route'].'.t') }}</h3>
            <p>{{ \App\Support\Bahasa::t('pillar.'.$p['route'].'.d') }}</p>
            <p class="badge">{{ \App\Support\Bahasa::t('pillar.'.$p['route'].'.b', ['count' => $totalLembaga]) }}</p>
            <a class="card-link" href="{{ route($p['route']) }}">{{ \App\Support\Bahasa::t('home.explore_btn') }}</a>
        </article>
    @endforeach
</div>
</section>

<section class="section" aria-labelledby="judul-lembaga-unggulan">
<h2 class="section-title" id="judul-lembaga-unggulan">{{ \App\Support\Bahasa::t('home.featured') }}</h2>
<div class="grid">
    @foreach($unggulan as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
    @endforeach
</div>
</section>

<section class="panel home-prinsip" aria-labelledby="judul-prinsip">
    <h2 id="judul-prinsip">{{ \App\Support\Bahasa::t('home.principles') }}</h2>
    <div class="grid grid-3">
        <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('home.p1t') }}</h3><p>{{ \App\Support\Bahasa::t('home.p1') }}</p></div>
        <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('home.p2t') }}</h3><p>{{ \App\Support\Bahasa::t('home.p2') }}</p></div>
        <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('home.p3t') }}</h3><p>{{ \App\Support\Bahasa::t('home.p3') }}</p></div>
    </div>
</section>
@endsection
