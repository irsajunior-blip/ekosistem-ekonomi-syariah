@extends('layouts.app')
@section('title', 'Pengaturan Akun — Ekosistem Ekonomi Syariah')
@section('content')

<div class="akun-shell">
@include('partials.akun-side')
<div class="akun-utama">
  <header class="akun-judul">
    <h1 class="page-title">Pengaturan</h1>
    <p class="lead">Ubah kata sandi dan email, atau hapus akun Anda di sini.</p>
  </header>

@if($errors->any())
  <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<section class="panel akun-panel">
  <h2 style="margin-bottom:4px">Ubah Kata Sandi</h2>
  <p class="muted">
    Demi keamanan, kata sandi dapat diubah maksimal {{ $passwordInfo['maks'] }} kali dalam {{ $passwordInfo['jendela_hari'] }} hari.
    Sisa kesempatan Anda: <strong>{{ $passwordInfo['sisa'] }} kali</strong>.
    @if(!empty($passwordInfo['terakhir_teks'])) Terakhir diubah {{ $passwordInfo['terakhir_teks'] }}.@endif
    @if(!empty($passwordInfo['boleh_lagi_teks'])) Anda dapat mengubahnya lagi mulai {{ $passwordInfo['boleh_lagi_teks'] }}.@endif
  </p>
  <form method="post" action="{{ route('akun.password.update') }}" class="form">
    @csrf
    @if($viaGoogle ?? false)
      <p class="muted">Anda masuk dengan Google, jadi kata sandi lama tidak diperlukan. Atur kata sandi di sini bila ingin juga dapat masuk dengan email dan kata sandi.</p>
    @else
    <label>Kata Sandi Saat Ini
      <input type="password" name="current_password" required autocomplete="current-password" placeholder="Kata sandi Anda sekarang">
    </label>
    @endif
    <label>Kata Sandi Baru
      <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 10 karakter, huruf besar, kecil, dan angka">
      <small>Minimal 10 karakter, memadukan huruf besar, huruf kecil, dan angka, serta berbeda dari kata sandi saat ini.</small>
    </label>
    <label>Konfirmasi Kata Sandi Baru
      <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi baru">
    </label>
    <button class="btn btn-primary" type="submit" @disabled($passwordInfo['sisa'] <= 0)>Ubah Kata Sandi</button>
    @if($passwordInfo['sisa'] <= 0)
      <small>Batas ubah kata sandi tercapai. Anda dapat mengubahnya lagi mulai {{ $passwordInfo['boleh_lagi_teks'] }}.</small>
    @endif
  </form>
</section>

<section class="panel akun-panel">
  <h2 style="margin-bottom:4px">Email</h2>
  <p class="muted">
    Email saat ini: <strong>{{ $user->email }}</strong>
    ({{ $user->hasVerifiedEmail() ? 'terverifikasi' : 'belum terverifikasi' }}).
    Mengganti email selalu melalui verifikasi: tautan dikirim ke alamat baru dan dashboard aktif kembali setelah alamat baru terverifikasi.
  </p>
  <form method="post" action="{{ route('akun.email.update') }}" class="form">
    @csrf
    <label>Email Baru
      <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
    </label>
    <label>Kata Sandi Akun
      <input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi Anda">
    </label>
    <button class="btn btn-primary" type="submit">Ganti Email</button>
  </form>
</section>

<section class="panel akun-panel akun-bahaya" aria-label="Hapus akun">
  <h2 style="margin-bottom:4px">Hapus Akun</h2>
  <p class="muted">Menghapus akun akan menghapus data pribadi Anda di portal ini, termasuk profil, riwayat zakat, skor kesiapan, dan pengingat haul. Tindakan ini tidak dapat dibatalkan.</p>
  <form method="post" action="{{ route('account.destroy') }}" class="form" onsubmit="return confirm('Hapus akun beserta seluruh data pribadi Anda?');">
    @csrf
    <label>Konfirmasi kata sandi
      <input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi Anda">
    </label>
    <button class="btn btn-outline-dark" type="submit">Hapus Akun Saya</button>
  </form>
</section>
</div>
</div>
@endsection
