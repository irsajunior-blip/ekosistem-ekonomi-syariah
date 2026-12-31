@extends('layouts.app')
@section('title', \App\Support\Bahasa::t('home.title'))
@section('content')
<section class="hero hero-home" aria-labelledby="judul-beranda">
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

<section class="panel home-about" aria-labelledby="judul-tentang">
    <h2 id="judul-tentang">{{ \App\Support\Bahasa::t('home.about_t') }}</h2>
    <p>{{ \App\Support\Bahasa::t('home.about_1') }}</p>
    <p>{{ \App\Support\Bahasa::t('home.about_2') }}</p>
    <p>{{ \App\Support\Bahasa::t('home.about_3') }}</p>
    <p>{{ \App\Support\Bahasa::t('home.about_4') }}</p>
</section>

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

@include('partials.sponsor')

<section class="panel home-prinsip" aria-labelledby="judul-prinsip">
    <h2 id="judul-prinsip">{{ \App\Support\Bahasa::t('home.principles') }}</h2>
    <div class="grid grid-3">
        <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('home.p1t') }}</h3><p>{{ \App\Support\Bahasa::t('home.p1') }}</p></div>
        <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('home.p2t') }}</h3><p>{{ \App\Support\Bahasa::t('home.p2') }}</p></div>
        <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('home.p3t') }}</h3><p>{{ \App\Support\Bahasa::t('home.p3') }}</p></div>
    </div>
</section>
@endsection
