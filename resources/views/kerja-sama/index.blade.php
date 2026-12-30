@extends('layouts.app')
@section('title', '{{ \App\Support\Bahasa::t('ks.title') }}')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => \App\Support\Bahasa::t('nav.home'), 'url' => route('home')], ['label' => '{{ \App\Support\Bahasa::t('ks.crumb') }}', 'url' => null]], 'kembali' => null])

<section class="hero" aria-labelledby="judul-kerja-sama">
  <p class="hero-eyebrow">{{ \App\Support\Bahasa::t('ks.eyebrow') }}</p>
  <h1 id="judul-kerja-sama">{{ \App\Support\Bahasa::t('ks.h1') }}</h1>
  <p>{{ \App\Support\Bahasa::t('ks.lead') }}</p>
  <div class="hero-actions">
    <a class="btn btn-gold" href="#ajukan">{{ \App\Support\Bahasa::t('ks.apply') }}</a>
    <a class="btn btn-outline" href="#kontak">{{ \App\Support\Bahasa::t('ks.contact') }}</a>
  </div>
</section>

<h2 class="section-title">{{ \App\Support\Bahasa::t('ks.why') }}</h2>
<div class="grid grid-3">
  <article class="card"><h3>{{ \App\Support\Bahasa::t('ks.w1t') }}</h3><p>{{ \App\Support\Bahasa::t('ks.w1') }}</p></article>
  <article class="card"><h3>{{ \App\Support\Bahasa::t('ks.w2t') }}</h3><p>{{ \App\Support\Bahasa::t('ks.w2') }}</p></article>
  <article class="card"><h3>{{ \App\Support\Bahasa::t('ks.w3t') }}</h3><p>{{ \App\Support\Bahasa::t('ks.w3') }}</p></article>
</div>

<h2 class="section-title">{{ \App\Support\Bahasa::t('ks.forms') }}</h2>
<div class="grid grid-3">
  <article class="card">
    <span class="badge">{{ \App\Support\Bahasa::t('ks.f1b') }}</span>
    <h3>{{ \App\Support\Bahasa::t('ks.f1t') }}</h3>
    <p>{{ \App\Support\Bahasa::t('ks.f1') }}</p>
  </article>
  <article class="card">
    <span class="badge">{{ \App\Support\Bahasa::t('ks.f2b') }}</span>
    <h3>{{ \App\Support\Bahasa::t('ks.f2t') }}</h3>
    <p>{{ \App\Support\Bahasa::t('ks.f2') }}</p>
  </article>
  <article class="card">
    <span class="badge">{{ \App\Support\Bahasa::t('ks.f3b') }}</span>
    <h3>{{ \App\Support\Bahasa::t('ks.f3t') }}</h3>
    <p>{{ \App\Support\Bahasa::t('ks.f3') }}</p>
  </article>
</div>

<section class="panel" aria-labelledby="judul-kemitraan-berbayar">
  <h2 id="judul-kemitraan-berbayar">{{ \App\Support\Bahasa::t('ks.paid') }}</h2>
  <p>{{ \App\Support\Bahasa::t('ks.paid1') }}</p>
  <p>{{ \App\Support\Bahasa::t('ks.paid2') }}</p>
</section>

<section class="panel" aria-labelledby="judul-kebijakan">
  <h2 id="judul-kebijakan">{{ \App\Support\Bahasa::t('ks.policy') }}</h2>
  <div class="grid grid-3">
    <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('ks.accept_t') }}</h3><p>{{ \App\Support\Bahasa::t('ks.accept') }}</p></div>
    <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('ks.reject_t') }}</h3><p>{{ \App\Support\Bahasa::t('ks.reject') }}</p></div>
    <div class="prinsip-item"><h3>{{ \App\Support\Bahasa::t('ks.label_t') }}</h3><p>{{ \App\Support\Bahasa::t('ks.label') }}</p></div>
  </div>
</section>

<section class="panel" id="kontak" aria-labelledby="judul-kontak">
  <h2 id="judul-kontak">{{ \App\Support\Bahasa::t('ks.contact') }}</h2>
  @if($kontakEmail || $kontakWhatsappUrl)
    <p class="muted">{{ \App\Support\Bahasa::t('ks.contact_p') }}</p>
    <div class="hero-actions">
      @if($kontakEmail)
        <a class="btn btn-primary" href="mailto:{{ $kontakEmail }}?subject={{ rawurlencode('{{ \App\Support\Bahasa::t('ks.email_subject') }}') }}">Email: {{ $kontakEmail }}</a>
      @endif
      @if($kontakWhatsappUrl)
        <a class="btn btn-gold" href="{{ $kontakWhatsappUrl }}" target="_blank" rel="noopener">WhatsApp: {{ $kontakWhatsapp }}</a>
      @endif
    </div>
  @else
    <p class="muted">{{ \App\Support\Bahasa::t('ks.contact_none') }}</p>
  @endif
</section>

<section class="panel" id="ajukan" aria-labelledby="judul-ajukan">
  <h2 id="judul-ajukan">{{ \App\Support\Bahasa::t('ks.apply') }}</h2>
  <p class="muted">{{ \App\Support\Bahasa::t('ks.form_p') }}</p>
  @if($errors->any())
    <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  <form method="post" action="{{ route('kerja-sama.store') }}" class="form akun-form">
    @csrf
    <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
    <div class="akun-form-grid">
      <label>{{ \App\Support\Bahasa::t('ks.name') }}
        <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100" autocomplete="name" placeholder="{{ \App\Support\Bahasa::t('ks.name_ph') }}">
      </label>
      <label>{{ \App\Support\Bahasa::t('ks.business') }}
        <input type="text" name="usaha" value="{{ old('usaha') }}" required maxlength="150" placeholder="{{ \App\Support\Bahasa::t('ks.business_ph') }}">
      </label>
    </div>
    <div class="akun-form-grid">
      <label>{{ \App\Support\Bahasa::t('ks.contact_field') }}
        <input type="text" name="kontak" value="{{ old('kontak') }}" required maxlength="150" placeholder="{{ \App\Support\Bahasa::t('ks.contact_ph') }}">
      </label>
      <label>{{ \App\Support\Bahasa::t('ks.type') }}
        <select name="jenis" required>
          @foreach($jenisKerjaSama as $i => $jenis)
            <option value="{{ $jenis }}" @selected(old('jenis') === $jenis)>{{ \App\Support\Bahasa::t('ks.type.'.$i) }}</option>
          @endforeach
        </select>
      </label>
    </div>
    <label>{{ \App\Support\Bahasa::t('ks.message') }}
      <textarea name="pesan" maxlength="1000" placeholder="{{ \App\Support\Bahasa::t('ks.message_ph') }}">{{ old('pesan') }}</textarea>
    </label>
    <label class="check">
      <input type="checkbox" name="setuju" value="1" required>
      <span>{{ \App\Support\Bahasa::t('ks.agree') }}</span>
    </label>
    <button class="btn btn-primary" type="submit">{{ \App\Support\Bahasa::t('ks.submit') }}</button>
  </form>
</section>
@endsection
