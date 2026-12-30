@extends('layouts.app')
@section('title', 'Masuk — Ekosistem Ekonomi Syariah')
@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <img class="auth-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="76" height="76">
    <h1>Masuk ke Akun</h1>
    <p class="auth-sub">Lanjutkan perjalanan ekonomi syariah Anda: simpan hitungan zakat dan akses dashboard pribadi.</p>

    @unless($dbReady)
        <div class="alert alert-info"><strong>Login sedang disiapkan.</strong>
        Akun pengguna membutuhkan database, dan database gratisnya (Neon/Supabase) belum terhubung ke situs ini.
        Halaman ini sudah siap dipakai begitu database terhubung — tidak ada akun contoh dan tidak ada data yang disimpan diam-diam.</div>
    @endunless

    @if($errors->any())
        <div class="alert alert-error"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('login') }}" class="form">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
        </label>
        <label>Kata Sandi
            <input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi Anda">
        </label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
        <button class="btn btn-primary btn-block" type="submit">Masuk</button>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}"><strong>Daftar gratis</strong></a></p>
  </div>
</div>
@endsection
