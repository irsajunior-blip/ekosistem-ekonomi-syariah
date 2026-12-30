@extends('layouts.app')
@section('title', 'Verifikasi Email — Ekosistem Ekonomi Syariah')
@section('content')
<style>
.verify-shell{max-width:640px;margin:8px auto 0}
.verify-card{background:#fff;border:1px solid var(--garis,#e4ddc8);border-radius:24px;padding:clamp(24px,4.5vw,38px);box-shadow:var(--bayang-hover)}
.verify-card h1{font-size:clamp(1.5rem,4vw,1.85rem);margin-bottom:8px}
.verify-email{display:inline-block;background:#f3efe0;border:1px solid #e3cf8a;border-radius:999px;padding:6px 14px;font-weight:700;color:var(--zamrud-800);word-break:break-all}
.verify-note{background:#fdf6e0;border:1px solid #e3cf8a;border-radius:14px;padding:14px 16px;line-height:1.65;margin:16px 0}
.verify-seksi{border-top:1px solid #ece5d2;margin-top:26px;padding-top:22px}
.verify-seksi h2{font-size:1.08rem;margin-bottom:6px}
.verify-submit{min-height:54px;font-size:1.02rem}
.verify-actions{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:18px}
</style>

<div class="verify-shell">
  <section class="verify-card" aria-labelledby="verify-judul">
    <img class="auth-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="64" height="64">
    <h1 id="verify-judul">Verifikasi Email Anda</h1>
    <p>Assalamu'alaikum {{ $user->name }}. Akun Anda sudah dibuat, tetapi dashboard pribadi baru aktif setelah alamat email berikut terverifikasi:</p>
    <p><span class="verify-email">{{ $user->email }}</span>@if($user->memberIdLabel()) <span class="akun-id">{{ $user->memberIdLabel() }}</span>@endif</p>

    @if($errors->any())
        <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @if($mailReady)
        <p>Kami mengirim tautan verifikasi ke alamat tersebut. Tekan tautan itu dalam 60 menit untuk mengaktifkan dashboard Anda. Bila belum tiba, periksa folder spam/promosi, lalu minta kiriman baru di bawah ini.</p>
    @else
        <div class="verify-note" role="status">
            Verifikasi email sedang disiapkan, sehingga tautan verifikasi belum dapat dikirim saat ini. Akun Anda tersimpan sebagai belum terverifikasi dan dashboard pribadi belum aktif. Pastikan alamat di atas adalah email aktif yang benar-benar Anda miliki, lalu kembali ke halaman ini untuk mengirim tautan begitu layanan email aktif.
        </div>
    @endif

    <form method="post" action="{{ route('verification.resend') }}" class="form">
        @csrf
        <button class="btn btn-gold btn-block verify-submit" type="submit">Kirim Ulang Tautan Verifikasi</button>
    </form>
    <p class="auth-note">Kirim ulang dibatasi demi keamanan: jeda satu menit dan maksimal lima kali sehari.</p>

    <div class="verify-seksi">
      <h2>Salah alamat atau email tidak aktif?</h2>
      <p>Ganti dengan email aktif yang benar-benar Anda miliki. Tautan verifikasi baru akan dikirim ke alamat pengganti.</p>
      <form method="post" action="{{ route('verification.change-email') }}" class="form">
          @csrf
          <label>Email Aktif Baru
              <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
          </label>
          <label>Kata Sandi Akun
              <input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi Anda">
          </label>
          <label>Hitungan Pengaman: berapa {{ $captchaQuestion ?? '' }}?
              <input type="number" name="captcha" required inputmode="numeric" autocomplete="off" placeholder="Jawaban Anda">
          </label>
          <div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">
              <label>Jangan diisi<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          </div>
          <button class="btn btn-primary btn-block verify-submit" type="submit">Ganti Email dan Kirim Tautan</button>
      </form>
    </div>

    <div class="verify-actions">
      <form method="post" action="{{ route('logout') }}">
          @csrf
          <button class="btn" type="submit">Keluar</button>
      </form>
      <a class="btn-kembali" href="{{ route('home') }}"><span class="btn-kembali-ikon">@include('partials.ikon', ['nama' => 'kembali'])</span><span>Beranda</span></a>
    </div>

    <div class="verify-seksi">
      <h2>Hapus akun belum terverifikasi</h2>
      <p>Bila akun ini dibuat dengan email yang salah dan Anda ingin mulai dari awal, hapus akun ini dengan kata sandi Anda. Akun belum terverifikasi yang dibiarkan juga dihapus otomatis setelah 14 hari sejak layanan email aktif.</p>
      <form method="post" action="{{ route('account.destroy') }}" class="form">
          @csrf
          <label>Kata Sandi Akun
              <input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi Anda">
          </label>
          <button class="btn btn-block" type="submit">Hapus Akun Ini</button>
      </form>
    </div>
  </section>
</div>
@endsection
