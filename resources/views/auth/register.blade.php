@extends('layouts.app')
@section('title', 'Daftar — Ekosistem Ekonomi Syariah')
@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <img class="auth-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="76" height="76">
    <h1>Buat Akun Gratis</h1>
    <p class="auth-sub">Satu akun untuk dashboard pribadi, riwayat hitungan zakat, dan akses cepat ke lembaga syariah.</p>

    @unless($dbReady)
        <div class="alert alert-info"><strong>Login sedang disiapkan.</strong>
        Akun pengguna membutuhkan database, dan database gratisnya (Neon/Supabase) belum terhubung ke situs ini.
        Halaman ini sudah siap dipakai begitu database terhubung — tidak ada akun contoh dan tidak ada data yang disimpan diam-diam.</div>
    @endunless

    @if($errors->any())
        <div class="alert alert-error"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('register') }}" class="form">
        @csrf
        <label>Nama Lengkap
            <input type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama Anda">
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
        </label>
        <label>Kata Sandi
            <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
        </label>
        <label>Ulangi Kata Sandi
            <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
        </label>
        <button class="btn btn-gold btn-block" type="submit">Daftar Sekarang</button>
    </form>
    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}"><strong>Masuk</strong></a></p>
  </div>
</div>
@endsection
