@extends('layouts.app')
@section('title', 'Daftar — Ekosistem Ekonomi Syariah')
@section('content')
<style>
.auth-shell{display:grid;grid-template-columns:1fr;gap:22px;max-width:980px;margin:8px auto 0;align-items:stretch}
.auth-shell .auth-card{width:100%;text-align:left}
.auth-shell .auth-card h1{font-size:clamp(1.55rem,4vw,1.9rem);margin-bottom:6px}
.auth-top{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px}
.auth-top .auth-logo{margin-bottom:0}
.auth-back{display:inline-flex;align-items:center;gap:7px;font-weight:700;color:var(--zamrud-700);white-space:nowrap}
.auth-back:hover{text-decoration:none;color:var(--zamrud-800)}
.auth-benefits{position:relative;overflow:hidden;border-radius:24px;color:#fff;padding:clamp(26px,4.5vw,40px);
  background:radial-gradient(520px 300px at 92% -12%,rgba(245,158,11,.42),transparent 60%),
  linear-gradient(145deg,var(--zamrud-950),var(--zamrud-900) 55%,var(--zamrud-800));
  box-shadow:var(--bayang-hover)}
.auth-benefits::after{content:"";position:absolute;inset:auto -60px -110px auto;width:260px;height:260px;border-radius:50%;
  border:2px solid rgba(252,211,77,.25);box-shadow:0 0 0 26px rgba(252,211,77,.05),0 0 0 58px rgba(252,211,77,.04)}
.auth-benefits h2{color:#fff;font-size:clamp(1.3rem,3.4vw,1.65rem);font-weight:800;max-width:15em;position:relative;z-index:1}
.auth-benefits>p{color:#cfe9da;position:relative;z-index:1}
.auth-benefit-list{list-style:none;margin:22px 0 0;padding:0;display:grid;gap:16px;position:relative;z-index:1}
.auth-benefit-list li{display:flex;gap:13px;align-items:flex-start}
.auth-benefit-ikon{flex:none;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;
  background:rgba(255,255,255,.1);border:1px solid rgba(252,211,77,.4);color:var(--emas-300)}
.auth-benefit-ikon .ikon{width:22px;height:22px}
.auth-benefit-list strong{display:block;color:#fff;line-height:1.35}
.auth-benefit-list span{color:#b7d8c9;font-size:.93rem;line-height:1.55}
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
      <a class="auth-back" href="{{ route('home') }}"><span aria-hidden="true">←</span> Kembali ke Beranda</a>
    </div>
    <h1 id="auth-judul">Buat Akun</h1>
    <p class="auth-sub">Daftarkan diri Anda untuk dashboard pribadi yang merangkum hitungan zakat, skor kesiapan, dan pengingat haul dalam satu tempat.</p>

    @unless($dbReady ?? false)
        <div class="alert alert-info auth-status" role="status">
            <span class="auth-status-dot" aria-hidden="true"></span>
            <span><strong>Aktivasi akun menunggu basis data terhubung.</strong>
            Pendaftaran akan dibuka begitu basis data aktif dan akun Anda tersimpan dengan aman. Sementara itu, seluruh fitur portal — kalkulator zakat, skor kesiapan, kalender syariah, dan layanan lainnya — tetap dapat digunakan tanpa masuk.</span>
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
            <small>Email ini menjadi identitas masuk Anda ke dashboard.</small>
        </label>
        <label>Kata Sandi
            <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            <small>Gunakan minimal 8 karakter yang hanya Anda ketahui.</small>
        </label>
        <label>Ulangi Kata Sandi
            <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
        </label>
        <button class="btn btn-gold btn-block auth-submit" type="submit">Daftar Sekarang</button>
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
