@extends('layouts.app')
@section('title', \App\Support\Bahasa::t('about.title'))
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => \App\Support\Bahasa::t('nav.home'), 'url' => route('home')], ['label' => \App\Support\Bahasa::t('nav.about'), 'url' => null]], 'kembali' => null])

<section class="hero" aria-labelledby="judul-tentang-kami">
  <p class="hero-eyebrow">{{ \App\Support\Bahasa::t('about.eyebrow') }}</p>
  <h1 id="judul-tentang-kami">{{ \App\Support\Bahasa::t('about.heading') }}</h1>
  <p>{{ \App\Support\Bahasa::t('about.lead') }}</p>
</section>

<section class="panel tentang-isi" aria-label="{{ \App\Support\Bahasa::t('about.eyebrow') }}">
  <p>{{ \App\Support\Bahasa::t('about.p1') }}</p>
  <p>{{ \App\Support\Bahasa::t('about.p2') }}</p>
  <p>{{ \App\Support\Bahasa::t('about.p3') }}</p>
  <p>{{ \App\Support\Bahasa::t('about.p4') }}</p>
</section>

<h2 class="section-title">{{ \App\Support\Bahasa::t('about.commit_t') }}</h2>
<div class="grid grid-3">
  <article class="card">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'tentang'])</div>
    <h3>{{ \App\Support\Bahasa::t('about.c1t') }}</h3>
    <p>{{ \App\Support\Bahasa::t('about.c1') }}</p>
  </article>
  <article class="card">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'radar'])</div>
    <h3>{{ \App\Support\Bahasa::t('about.c2t') }}</h3>
    <p>{{ \App\Support\Bahasa::t('about.c2') }}</p>
  </article>
  <article class="card">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'jejak'])</div>
    <h3>{{ \App\Support\Bahasa::t('about.c3t') }}</h3>
    <p>{{ \App\Support\Bahasa::t('about.c3') }}</p>
  </article>
</div>

<section class="panel tentang-cta" aria-labelledby="judul-bertumbuh">
  <h2 id="judul-bertumbuh">{{ \App\Support\Bahasa::t('about.cta_t') }}</h2>
  <p>{{ \App\Support\Bahasa::t('about.cta') }}</p>
  <div class="hero-actions">
    <a class="btn btn-gold" href="{{ route('lembaga.index') }}">{{ \App\Support\Bahasa::t('footer.directory') }}</a>
    <a class="btn btn-outline-dark" href="{{ route('kerja-sama.index') }}">{{ \App\Support\Bahasa::t('sponsor.cta') }}</a>
  </div>
</section>
@endsection
