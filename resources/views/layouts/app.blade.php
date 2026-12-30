<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ekosistem Ekonomi Syariah')</title>
    <meta name="description" content="Portal informasi ekosistem ekonomi syariah Indonesia: keuangan syariah, ZISWAF, jaminan produk halal, pasar modal syariah, direktori lembaga, dan edukasi.">
    <meta name="theme-color" content="#04382a">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') . '?v=10' }}">
    @include('partials.fitur-baru-css')
</head>
<body>
<div class="data-strip">
    <div class="container">
        <span class="dot" aria-hidden="true"></span>
        @if(\App\Data\Harian::tanggalMasehi())
            <span>{{ \App\Data\Harian::tanggalMasehi() }}@if(\App\Data\Harian::tanggalHijriahTeks()) · <b>{{ \App\Data\Harian::tanggalHijriahTeks() }}</b>@endif</span>
        @endif
        @if(\App\Data\Harian::hargaEmasTeks())
            <span>Emas Antam 1 gram <b>{{ \App\Data\Harian::hargaEmasTeks() }}</b>@if(\App\Data\Harian::tanggalHargaTeks()) ({{ \App\Data\Harian::tanggalHargaTeks() }})@endif</span>
        @endif
        @if(\App\Data\Harian::diperbaruiTeks())
            <span>Data diperbarui otomatis setiap hari · terakhir {{ \App\Data\Harian::diperbaruiTeks() }}</span>
        @endif
    </div>
</div>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="Ekosistem Ekonomi Syariah — Beranda">
            <img src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="44" height="44">
            <span class="brand-text">
                <strong>Ekosistem <span>Syariah</span></strong>
                <small>Ekonomi Syariah Indonesia</small>
            </span>
        </a>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}">Lembaga</a>
            <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}">Keuangan</a>
            <a href="{{ route('ziswaf.index') }}" class="{{ request()->routeIs('ziswaf.*') ? 'active' : '' }}">ZISWAF</a>
            <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}">Pasar Halal</a>
            <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}">Kalkulator Zakat</a>
            <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}">Edukasi</a>
            <a href="{{ route('skor.index') }}" class="{{ request()->routeIs('skor.*') ? 'active' : '' }}">Skor Kesiapan</a>
            <a href="{{ route('radar.index') }}" class="{{ request()->routeIs('radar.*') ? 'active' : '' }}">Radar Harian</a>
            <a href="{{ route('jejak.index') }}" class="{{ request()->routeIs('jejak.*') ? 'active' : '' }}">Jejak Lokal</a>
            <a href="{{ route('simulasi.index') }}" class="{{ request()->routeIs('simulasi.*') ? 'active' : '' }}">Simulasi Akad</a>
            <a href="{{ route('tanya.index') }}" class="{{ request()->routeIs('tanya.*') ? 'active' : '' }}">Tanya Syariah</a>
            <a href="{{ route('faraid.index') }}" class="{{ request()->routeIs('faraid.*') ? 'active' : '' }}">Faraid</a>
            <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'active' : '' }}">Kalender Syariah</a>
            <a href="{{ route('halal.panduan') }}" class="{{ request()->routeIs('halal.*') ? 'active' : '' }}">Sertifikasi Halal</a>
            <a href="{{ route('umkm-halal.index') }}" class="{{ request()->routeIs('umkm-halal.*') ? 'active' : '' }}">UMKM Halal Lokal</a>
        </nav>
        <div class="header-actions">
            @auth
                <a class="user-chip" href="{{ route('dashboard') }}">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                </a>
                <form class="logout-form" method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @else
                <a class="btn-login" href="{{ route('login') }}">Masuk</a>
                <a class="btn-register" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</header>
<main class="container">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-brand">
                <img src="{{ asset('logo.svg') }}" alt="Logo Ekosistem Ekonomi Syariah" width="48" height="48">
                <strong>Ekosistem Ekonomi Syariah</strong>
            </div>
            <p class="muted">Portal informasi dan literasi ekonomi syariah Indonesia: regulator, perbankan, ZISWAF, jaminan produk halal, pasar modal, dan edukasi dalam satu ekosistem.</p>
        </div>
        <div>
            <p><strong>Sumber data</strong></p>
            <p class="muted">Harga emas Antam dan penanggalan diperbarui otomatis setiap hari pukul 07.30 WIB dari <a href="{{ \App\Data\Harian::sumberEmas()['url'] }}" target="_blank" rel="noopener">Logam Mulia</a>@if(\App\Data\Harian::diperbaruiTeks()), terakhir {{ \App\Data\Harian::diperbaruiTeks() }}@endif. Profil lembaga disusun dari publikasi resmi masing-masing lembaga dan ditinjau berkala.</p>
        </div>
        <div>
            <p><strong>Ketentuan</strong></p>
            <p class="muted footer-legal">Nama dan logo lembaga merupakan milik masing-masing lembaga dan ditampilkan untuk keperluan identifikasi. Seluruh transaksi, donasi, dan layanan dilakukan melalui kanal resmi lembaga terkait. Konten portal bersifat informatif dan bukan merupakan fatwa maupun nasihat keuangan.</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ date('Y') }} Ekosistem Ekonomi Syariah Indonesia.</span>
        <span>Data harian: harga emas Logam Mulia · tanggal Hijriah hisab tabular, penetapan resmi mengikuti pemerintah.</span>
    </div>
</footer>
<nav class="bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><span class="bn-icon">@include('partials.ikon', ['nama' => 'beranda'])</span>Beranda</a>
    <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}"><span class="bn-icon">@include('partials.ikon', ['nama' => 'lembaga'])</span>Lembaga</a>
    <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}"><span class="bn-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</span>Zakat</a>
    <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}"><span class="bn-icon">@include('partials.ikon', ['nama' => 'edukasi'])</span>Edukasi</a>
    @auth
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span class="bn-icon">@include('partials.ikon', ['nama' => 'akun'])</span>Akun</a>
    @else
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login','register') ? 'active' : '' }}"><span class="bn-icon">@include('partials.ikon', ['nama' => 'akun'])</span>Masuk</a>
    @endauth
</nav>
<script>
// Fallback monogram: logo yang gagal/kosong/tidak selesai dimuat
// (anti-bot lembaga) diganti monogram, kartu tidak pernah kosong.
document.querySelectorAll('.logo-lembaga img').forEach(function(img){
  function gagal(){ if(img.parentElement){img.parentElement.classList.add('tanpa-logo');} img.remove(); }
  function kosong(){ return !img.complete || img.naturalWidth===0 || img.clientWidth<4 || img.clientHeight<4; }
  if(img.complete && kosong()){ gagal(); return; }
  img.addEventListener('error', gagal);
  img.addEventListener('load', function(){ if(kosong()){ gagal(); } });
  // Periksa berkala: koneksi yang menggantung (anti-bot) tidak
  // memicu error, jadi logo yang belum tampil dalam 4 detik
  // diganti monogram; kartu tidak pernah kosong.
  var mulai = Date.now();
  var cek = setInterval(function(){
    if(!img.parentElement){ clearInterval(cek); return; }
    if(img.complete && img.naturalWidth>1){ clearInterval(cek); return; }
    if(Date.now() - mulai > 4000){ clearInterval(cek); gagal(); }
  }, 500);
});
</script>

<script>
// Tombol salin ringkasan (faraid, haul, checklist, dan fitur lain)
document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var el = document.getElementById(btn.getAttribute('data-copy-target'));
        var status = btn.parentElement.querySelector('[data-copy-status]');
        function selesai(ok) {
            if (status) { status.textContent = ok ? 'Tersalin. Siap ditempel ke WhatsApp.' : 'Gagal menyalin otomatis; blok teks lalu salin manual.'; }
        }
        function fallback() {
            el.focus(); el.select(); el.setSelectionRange(0, el.value.length);
            try { selesai(document.execCommand('copy')); } catch (e) { selesai(false); }
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(el.value).then(function () { selesai(true); }, fallback);
        } else { fallback(); }
    });
});
</script>
</body>
</html>
