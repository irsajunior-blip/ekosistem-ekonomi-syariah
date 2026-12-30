@extends('layouts.app')
@section('title', 'Pengaturan Akun — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', [
    'jejak' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Akun', 'url' => route('dashboard')],
        ['label' => 'Pengaturan', 'url' => null],
    ],
    'kembali' => ['label' => 'Kembali ke Dashboard', 'url' => route('dashboard')],
])

<section class="panel akun-kepala">
  @include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar akun-avatar-besar'])
  <div class="akun-kepala-teks">
    <h1 class="page-title" style="margin:0">Pengaturan Akun</h1>
    @if($user->memberIdLabel())<p class="akun-id">{{ $user->memberIdLabel() }}</p>@endif
    <p class="muted akun-meta">
      <span>{{ $user->name }}</span>
      <span>{{ $user->email }}</span>
      <span>{{ $user->hasVerifiedEmail() ? 'Email terverifikasi' : 'Email belum terverifikasi' }}</span>
    </p>
  </div>
</section>

@include('partials.akun-nav')

@if($errors->any())
  <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<section class="panel">
  <h2 style="margin-bottom:4px">Ubah Kata Sandi</h2>
  <p class="muted">
    Demi keamanan, kata sandi dapat diubah maksimal {{ $passwordInfo['maks'] }} kali dalam {{ $passwordInfo['jendela_hari'] }} hari.
    Sisa kesempatan Anda: <strong>{{ $passwordInfo['sisa'] }} kali</strong>.
    @if(!empty($passwordInfo['terakhir_teks'])) Terakhir diubah {{ $passwordInfo['terakhir_teks'] }}.@endif
    @if(!empty($passwordInfo['boleh_lagi_teks'])) Anda dapat mengubahnya lagi mulai {{ $passwordInfo['boleh_lagi_teks'] }}.@endif
  </p>
  @if($passwordInfo['riwayat']->isNotEmpty())
    <ul class="akun-rincian" style="margin-bottom:18px">
      @foreach($passwordInfo['riwayat'] as $r)
        <li><span>Kata sandi diubah</span><strong>{{ $r->created_at?->translatedFormat('j F Y, H:i') }} WIB</strong></li>
      @endforeach
    </ul>
  @endif
  <form method="post" action="{{ route('akun.password.update') }}" class="form">
    @csrf
    <label>Kata Sandi Saat Ini
      <input type="password" name="current_password" required autocomplete="current-password" placeholder="Kata sandi Anda sekarang">
    </label>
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

<section class="panel">
  <h2 style="margin-bottom:4px">Alamat Email</h2>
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
    <button class="btn btn-primary" type="submit">Ganti Email dan Kirim Verifikasi</button>
  </form>
</section>

<section class="panel">
  <h2 style="margin-bottom:4px">Profil dan Insight</h2>
  <p class="muted">Ubah nama, bio, kota, dan foto profil, atau lihat ringkasan aktivitas akun Anda.</p>
  <div class="akun-aksi-baris">
    <a class="btn btn-primary" href="{{ route('akun.profil') }}">Ubah Profil</a>
    <a class="btn btn-outline-dark" href="{{ route('akun.insight') }}">Lihat Insight</a>
  </div>
</section>

<section class="panel" aria-label="Hapus akun">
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
@endsection
