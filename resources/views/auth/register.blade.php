@extends('layouts.app')
@section('title', 'Daftar — Ekosistem Ekonomi Syariah')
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
      <img class="auth-logo" src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="64" height="64">
      <a class="auth-back" href="{{ route('home') }}">@include('partials.ikon', ['nama' => 'kembali'])<span>Beranda</span></a>
    </div>
    <h1 id="auth-judul">Buat Akun</h1>
    <p class="auth-sub">Daftarkan diri Anda untuk dashboard pribadi yang merangkum hitungan zakat, skor kesiapan, dan pengingat haul dalam satu tempat. Dashboard aktif setelah alamat email Anda terverifikasi.</p>
    @unless($mailReady ?? false)
        <div class="alert" role="status" style="background:#fdf6e0;border:1px solid #e3cf8a;border-radius:14px;padding:14px 16px;margin:0 0 16px;line-height:1.6">
            Verifikasi email sedang disiapkan, sehingga tautan verifikasi belum dapat dikirim saat ini. Anda tetap dapat mendaftar dengan email aktif; akun tersimpan sebagai belum terverifikasi dan dashboard pribadi aktif setelah verifikasi selesai.
        </div>
    @endunless

    @if($errors->any())
        <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="post" action="{{ route('register') }}" class="form">
        @csrf
        <label>Nama Lengkap
            <input type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama Anda">
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
            <small>Gunakan email aktif yang benar-benar Anda miliki. Tautan verifikasi dikirim ke alamat ini; email sekali pakai tidak diterima.</small>
        </label>
        <label>Kata Sandi
            <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 10 karakter">
            <small>Minimal 10 karakter, memadukan huruf besar, huruf kecil, dan angka.</small>
        </label>
        <label>Ulangi Kata Sandi
            <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
        </label>
        <label>Hitungan Pengaman: berapa {{ $captchaQuestion ?? '' }}?
            <input type="number" name="captcha" required inputmode="numeric" autocomplete="off" placeholder="Jawaban Anda">
            <small>Hitungan sederhana ini memastikan pendaftaran dilakukan manusia, bukan program otomatis.</small>
        </label>
        <div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">
            <label>Jangan diisi<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>
        <button class="btn btn-gold btn-block auth-submit" type="submit">Daftar dan Verifikasi Email</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}"><strong>Masuk</strong></a></p>
    <p class="auth-note">Tanpa akun pun seluruh layanan informasi dan kalkulator portal tetap terbuka untuk Anda.</p>
  </section>

  <aside class="auth-benefits" aria-label="Manfaat memiliki akun">
    <p class="hero-eyebrow">Akun Ekosistem Syariah</p>
    <h2>Satu akun untuk seluruh perjalanan ekonomi syariah Anda</h2>
    <p>Akun Anda menghubungkan hitungan, skor, dan pengingat di seluruh layanan portal.</p>
    <ul class="auth-benefit-list">
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'kalkulator'])</span>
        <span><strong>Riwayat kalkulator zakat tersimpan</strong>
        <span>Setiap hitungan zakat mal, penghasilan, dan perdagangan tercatat rapi dan dapat ditinjau kembali kapan pun.</span></span>
      </li>
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'akun'])</span>
        <span><strong>Skor kesiapan dan peta jalan terpantau</strong>
        <span>Pantau perkembangan skor kesiapan keuangan syariah dan langkah perbaikan berikutnya dari dashboard Anda.</span></span>
      </li>
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'ziswaf'])</span>
        <span><strong>Pengingat haul zakat</strong>
        <span>Jatuh tempo haul dan perkiraan zakat yang wajib dikeluarkan selalu terlihat, sehingga kewajiban tidak terlewat.</span></span>
      </li>
      <li>
        <span class="auth-benefit-ikon">@include('partials.ikon', ['nama' => 'beranda'])</span>
        <span><strong>Akses cepat yang personal</strong>
        <span>Seluruh fitur — faraid, simulasi akad, radar harian, panduan halal, hingga direktori lembaga — terjangkau dari satu halaman.</span></span>
      </li>
    </ul>
  </aside>
</div>
@endsection
