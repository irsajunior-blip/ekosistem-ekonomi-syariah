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

<section class="panel pendiri" aria-labelledby="judul-pendiri">
  <div class="pendiri-grid">
    <figure class="pendiri-figura">
      <img class="pendiri-foto" src="{{ \App\Data\FotoPendiri::uri() }}" alt="{{ \App\Support\Bahasa::t('about.founder_alt') }}" width="720" height="1245">
      <figcaption>
        <strong>M. IRSA PERMANA</strong>
        <span>{{ \App\Support\Bahasa::t('about.founder_role') }}</span>
      </figcaption>
    </figure>
    <div class="pendiri-isi">
      <p class="pendiri-eyebrow">{{ \App\Support\Bahasa::t('about.founder_eyebrow') }}</p>
      <h2 id="judul-pendiri">M. IRSA PERMANA</h2>
      <p class="pendiri-peran">{{ \App\Support\Bahasa::t('about.founder_role') }}</p>
      <p>{{ \App\Support\Bahasa::t('about.founder_p1') }}</p>
      <p>{{ \App\Support\Bahasa::t('about.founder_p2') }}</p>
      <blockquote class="pendiri-kutipan">{{ \App\Support\Bahasa::t('about.founder_quote') }}</blockquote>
      <p class="pendiri-ig">
        <span>{{ \App\Support\Bahasa::t('about.founder_ig') }}</span>
        <a href="https://www.instagram.com/irsa.permana/" target="_blank" rel="noopener noreferrer" aria-label="Instagram @irsa.permana">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="0.6" fill="currentColor" stroke="none"/></svg>
          <span dir="ltr">@irsa.permana</span>
        </a>
      </p>
    </div>
  </div>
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
