@extends('layouts.app')
@section('title', '{{ \App\Support\Bahasa::t('reg.title') }}')
@section('content')
<style>
.auth-shell{display:grid;grid-template-columns:1fr;gap:22px;max-width:980px;margin:8px auto 0;align-items:stretch}
.auth-shell .auth-card{width:100%;text-align:left}
.auth-shell .auth-card h1{font-size:clamp(1.55rem,4vw,1.9rem);margin-bottom:6px}
.auth-top{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px}
.auth-top .auth-logo{margin-bottom:0}
.auth-back{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:8px 16px 8px 12px;border-radius:999px;background:var(--surface);border:1.5px solid var(--zamrud-800);font-weight:800;color:var(--zamrud-900);white-space:nowrap;box-shadow:var(--bayang)}.auth-back .ikon{width:18px;height:18px}
.auth-back:hover{text-decoration:none;color:var(--zamrud-800)}
.auth-benefits{position:relative;overflow:hidden;border-radius:24px;color:#fff;padding:clamp(26px,4.5vw,40px);
  background:linear-gradient(150deg,var(--zamrud-950),var(--zamrud-900) 55%,var(--zamrud-800));
  box-shadow:var(--bayang-hover)}
.auth-benefits h2{color:#fff;font-size:clamp(1.3rem,3.4vw,1.65rem);font-weight:800;max-width:15em;position:relative;z-index:1}
.auth-benefits>p{color:#cfe3d5;position:relative;z-index:1}
.auth-benefit-list{list-style:none;margin:22px 0 0;padding:0;display:grid;gap:16px;position:relative;z-index:1}
.auth-benefit-list li{display:flex;gap:13px;align-items:flex-start}
.auth-benefit-ikon{flex:none;width:42px;height:42px;border-radius:12px;display:grid;place-items:center;
  background:rgba(242,201,76,.14);border:1px solid rgba(242,201,76,.45);color:var(--emas-300)}
.auth-benefit-ikon .ikon{width:22px;height:22px}
.auth-benefit-list strong{display:block;color:#fff;line-height:1.35}
.auth-benefit-list span{color:#b9d8c5;font-size:.93rem;line-height:1.55}
.auth-status{display:flex;gap:12px;align-items:flex-start;text-align:left}
.auth-status .auth-status-dot{flex:none;width:10px;height:10px;border-radius:50%;background:var(--emas-500);margin-top:8px}
.auth-submit{min-height:56px;font-size:1.05rem}
.auth-shell .auth-switch{text-align:center}
.auth-note{margin:14px 0 0;text-align:center;color:var(--muted);font-size:.9rem}
@media (min-width:900px){
  .auth-shell{grid-template-columns:1.05fr .95fr}
  .auth-benefits{order:-1}
}
</style>

<div class="auth-shell">
  <section class="auth-card" aria-labelledby="auth-judul">
    <div class="auth-top">
      <img class="auth-logo" src="{{ asset('logo.svg') }}" alt="{{ \App\Support\Bahasa::t('logo.alt') }}" width="64" height="64">
      <a class="auth-back" href="{{ route('home') }}"><span>{{ \App\Support\Bahasa::t('nav.home') }}</span></a>
    </div>
    <h1 id="auth-judul">{{ \App\Support\Bahasa::t('reg.h1') }}</h1>
    <p class="auth-sub">{{ \App\Support\Bahasa::t('reg.sub') }}</p>
    @unless($mailReady ?? false)
        <div class="alert" role="status" style="background:#fdf6e0;border:1px solid #e3cf8a;border-radius:14px;padding:14px 16px;margin:0 0 16px;line-height:1.6">
            {{ \App\Support\Bahasa::t('reg.mail_wait') }}
        </div>
    @endunless

    @if($errors->any())
        <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="post" action="{{ route('register') }}" class="form">
        @csrf
        <label>{{ \App\Support\Bahasa::t('reg.name') }}
            <input type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="{{ \App\Support\Bahasa::t('reg.name_ph') }}">
        </label>
        <label>{{ \App\Support\Bahasa::t('auth.email') }}
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
            <small>{{ \App\Support\Bahasa::t('reg.email_help') }}</small>
        </label>
        <label>{{ \App\Support\Bahasa::t('auth.password') }}
            <input type="password" name="password" required autocomplete="new-password" placeholder="{{ \App\Support\Bahasa::t('reg.pass_ph') }}">
            <small>{{ \App\Support\Bahasa::t('reg.pass_help') }}</small>
        </label>
        <label>{{ \App\Support\Bahasa::t('reg.pass2') }}
            <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="{{ \App\Support\Bahasa::t('reg.pass2_ph') }}">
        </label>
        <label>{{ \App\Support\Bahasa::t('reg.captcha', ['q' => $captchaQuestion ?? '']) }}
            <input type="number" name="captcha" required inputmode="numeric" autocomplete="off" placeholder="{{ \App\Support\Bahasa::t('reg.answer_ph') }}">
            <small>{{ \App\Support\Bahasa::t('reg.captcha_help') }}</small>
        </label>
        <div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">
            <label>{{ \App\Support\Bahasa::t('reg.dont_fill') }}<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>
        <button class="btn btn-gold btn-block auth-submit" type="submit">{{ \App\Support\Bahasa::t('reg.submit') }}</button>
    </form>

    <p class="auth-switch">{{ \App\Support\Bahasa::t('reg.have') }} <a href="{{ route('login') }}"><strong>{{ \App\Support\Bahasa::t('auth.login') }}</strong></a></p>
    <p class="auth-note">{{ \App\Support\Bahasa::t('reg.note') }}</p>
  </section>

  <aside class="auth-benefits" aria-label="{{ \App\Support\Bahasa::t('auth.benefits_aria') }}">
    <p class="hero-eyebrow">{{ \App\Support\Bahasa::t('auth.eyebrow') }}</p>
    <h2>{{ \App\Support\Bahasa::t('reg.benefit_h') }}</h2>
    <p>{{ \App\Support\Bahasa::t('reg.benefit_p') }}</p>
    <ul class="auth-benefit-list">
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'kalkulator'])</span>
        <span><strong>{{ \App\Support\Bahasa::t('ben1t') }}</strong>
        <span>{{ \App\Support\Bahasa::t('ben1') }}</span></span>
      </li>
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'akun'])</span>
        <span><strong>{{ \App\Support\Bahasa::t('ben2t') }}</strong>
        <span>{{ \App\Support\Bahasa::t('ben2r') }}</span></span>
      </li>
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'ziswaf'])</span>
        <span><strong>{{ \App\Support\Bahasa::t('ben3t') }}</strong>
        <span>{{ \App\Support\Bahasa::t('ben3') }}</span></span>
      </li>
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'beranda'])</span>
        <span><strong>{{ \App\Support\Bahasa::t('ben4t') }}</strong>
        <span>{{ \App\Support\Bahasa::t('ben4') }}</span></span>
      </li>
    </ul>
  </aside>
</div>
@endsection
