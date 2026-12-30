<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ekosistem Ekonomi Syariah')</title>
    <meta name="description" content="Portal informasi ekosistem ekonomi syariah Indonesia: keuangan syariah, ZISWAF, jaminan produk halal, pasar modal syariah, direktori lembaga, dan edukasi.">
    <meta name="theme-color" content="#06281d">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') . '?v=25' }}">
    @include('partials.fitur-baru-css')
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten</a>
<div class="data-strip">
    <div class="container">
        <span class="dot" aria-hidden="true"></span>
        @if(\App\Data\Harian::tanggalMasehi())
            <span class="strip-tanggal">{{ \App\Data\Harian::tanggalMasehi() }}@if(\App\Data\Harian::tanggalHijriahTeks()) · <b>{{ \App\Data\Harian::tanggalHijriahTeks() }}</b>@endif</span>
        @endif
        @if(\App\Data\Harian::hargaEmasTeks())
            <span class="strip-emas">Emas Antam 1 gram <b>{{ \App\Data\Harian::hargaEmasTeks() }}</b>@if(\App\Data\Harian::tanggalHargaTeks()) <span class="strip-emas-tanggal">(harga per {{ \App\Data\Harian::tanggalHargaTeks() }})</span>@endif</span>
        @endif
        @if(\App\Data\Harian::diperbaruiTeks())
            <span class="strip-update">Harga emas diperbarui otomatis setiap pagi · terakhir {{ \App\Data\Harian::diperbaruiTeks() }}</span>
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
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" {!! request()->routeIs('home') ? 'aria-current="page"' : '' !!}>Beranda</a>
            <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}" {!! request()->routeIs('lembaga.*') ? 'aria-current="page"' : '' !!}>Lembaga</a>
            <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}" {!! request()->routeIs('keuangan.*') ? 'aria-current="page"' : '' !!}>Keuangan</a>
            <a href="{{ route('ziswaf.index') }}" class="{{ request()->routeIs('ziswaf.*') ? 'active' : '' }}" {!! request()->routeIs('ziswaf.*') ? 'aria-current="page"' : '' !!}>ZISWAF</a>
            <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}" {!! request()->routeIs('pasar.*') ? 'aria-current="page"' : '' !!}>Pasar Halal</a>
            <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}" {!! request()->routeIs('zakat.*') ? 'aria-current="page"' : '' !!}>Kalkulator Zakat</a>
            <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}" {!! request()->routeIs('edukasi.*') ? 'aria-current="page"' : '' !!}>Edukasi</a>
            <a href="{{ route('skor.index') }}" class="{{ request()->routeIs('skor.*') ? 'active' : '' }}" {!! request()->routeIs('skor.*') ? 'aria-current="page"' : '' !!}>Skor Kesiapan</a>
            <a href="{{ route('radar.index') }}" class="{{ request()->routeIs('radar.*') ? 'active' : '' }}" {!! request()->routeIs('radar.*') ? 'aria-current="page"' : '' !!}>Radar Harian</a>
            <a href="{{ route('jejak.index') }}" class="{{ request()->routeIs('jejak.*') ? 'active' : '' }}" {!! request()->routeIs('jejak.*') ? 'aria-current="page"' : '' !!}>Jejak Lokal</a>
            <a href="{{ route('simulasi.index') }}" class="{{ request()->routeIs('simulasi.*') ? 'active' : '' }}" {!! request()->routeIs('simulasi.*') ? 'aria-current="page"' : '' !!}>Simulasi Akad</a>
            <a href="{{ route('tanya.index') }}" class="{{ request()->routeIs('tanya.*') ? 'active' : '' }}" {!! request()->routeIs('tanya.*') ? 'aria-current="page"' : '' !!}>Tanya Syariah</a>
            <a href="{{ route('faraid.index') }}" class="{{ request()->routeIs('faraid.*') ? 'active' : '' }}" {!! request()->routeIs('faraid.*') ? 'aria-current="page"' : '' !!}>Faraid</a>
            <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'active' : '' }}" {!! request()->routeIs('kalender.*') ? 'aria-current="page"' : '' !!}>Kalender Syariah</a>
            <a href="{{ route('halal.panduan') }}" class="{{ request()->routeIs('halal.*') ? 'active' : '' }}" {!! request()->routeIs('halal.*') ? 'aria-current="page"' : '' !!}>Sertifikasi Halal</a>
            <a href="{{ route('umkm-halal.index') }}" class="{{ request()->routeIs('umkm-halal.*') ? 'active' : '' }}" {!! request()->routeIs('umkm-halal.*') ? 'aria-current="page"' : '' !!}>UMKM Halal Lokal</a>
        </nav>
        <div class="header-actions">
            @auth
                {{-- Header akun ringkas: avatar kecil saja, ditekan membuka menu akun. --}}
                <div class="akun-menu-wrap">
                    <button class="akun-menu-tombol" type="button" id="akun-menu-tombol" aria-haspopup="true" aria-expanded="false" aria-controls="akun-menu" aria-label="Menu akun {{ auth()->user()->name }}">
                        @include('partials.avatar', ['pengguna' => auth()->user(), 'kelas' => 'avatar avatar-kecil'])
                    </button>
                    <div class="akun-menu" id="akun-menu" role="menu" hidden>
                        <p class="akun-menu-kepala">
                            <strong>{{ auth()->user()->name }}</strong>
                            @if(auth()->user()->memberIdLabel())<span>{{ auth()->user()->memberIdLabel() }}</span>@endif
                        </p>
                        @if(auth()->user()->hasVerifiedEmail())
                            <a role="menuitem" href="{{ route('dashboard') }}">Dashboard</a>
                        @else
                            <a role="menuitem" href="{{ route('verification.notice') }}">Verifikasi Email</a>
                        @endif
                        <a role="menuitem" href="{{ route('akun.profil') }}">Profil</a>
                        <a role="menuitem" href="{{ route('akun.pengaturan') }}">Pengaturan</a>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" role="menuitem">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a class="btn-login" href="{{ route('login') }}">Masuk</a>
                <a class="btn-register" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</header>
<main class="container" id="konten" tabindex="-1">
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
        <nav class="footer-nav" aria-label="Jelajahi portal">
            <p class="footer-judul"><strong>Jelajahi</strong></p>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('lembaga.index') }}">Direktori Lembaga</a></li>
                <li><a href="{{ route('keuangan.index') }}">Keuangan Syariah</a></li>
                <li><a href="{{ route('ziswaf.index') }}">ZISWAF</a></li>
                <li><a href="{{ route('pasar.index') }}">Pasar Halal &amp; UMKM</a></li>
                <li><a href="{{ route('edukasi.index') }}">Edukasi &amp; Literasi</a></li>
                <li><a href="{{ route('kerja-sama.index') }}">Kerja Sama &amp; Sponsor</a></li>
            </ul>
        </nav>
        <nav class="footer-nav" aria-label="Fitur utama">
            <p class="footer-judul"><strong>Fitur Utama</strong></p>
            <ul class="footer-links">
                <li><a href="{{ route('zakat.index') }}">Kalkulator Zakat</a></li>
                <li><a href="{{ route('skor.index') }}">Skor Kesiapan Syariah</a></li>
                <li><a href="{{ route('radar.index') }}">Radar Syariah Harian</a></li>
                <li><a href="{{ route('simulasi.index') }}">Simulasi Akad</a></li>
                <li><a href="{{ route('tanya.index') }}">Tanya Syariah Berdalil</a></li>
                <li><a href="{{ route('faraid.index') }}">Kalkulator Faraid</a></li>
                <li><a href="{{ route('kalender.index') }}">Kalender Syariah</a></li>
                <li><a href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal</a></li>
                <li><a href="{{ route('umkm-halal.index') }}">UMKM Halal Lokal</a></li>
                <li><a href="{{ route('jejak.index') }}">Jejak Ponorogo–Madiun</a></li>
            </ul>
        </nav>
        <div>
            <p class="footer-judul"><strong>Sumber data</strong></p>
            <p class="muted">Tanggal mengikuti waktu Asia/Jakarta. Harga emas Antam diperbarui otomatis setiap pagi dari <a href="{{ \App\Data\Harian::sumberEmas()['url'] }}" target="_blank" rel="noopener">Logam Mulia</a>@if(\App\Data\Harian::diperbaruiTeks()), terakhir {{ \App\Data\Harian::diperbaruiTeks() }}@endif. Profil lembaga disusun dari publikasi resmi masing-masing lembaga dan ditinjau berkala.</p>
        </div>
        <div>
            <p class="footer-judul"><strong>Ketentuan</strong></p>
            <p class="muted footer-legal">Nama dan logo lembaga merupakan milik masing-masing lembaga dan ditampilkan untuk keperluan identifikasi. Seluruh transaksi, donasi, dan layanan dilakukan melalui kanal resmi lembaga terkait. Konten portal bersifat informatif dan bukan merupakan fatwa maupun nasihat keuangan.</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ \App\Data\Harian::hariIni()->format('Y') }} Ekosistem Ekonomi Syariah Indonesia.</span>
        <span>Harga emas Logam Mulia diperbarui setiap pagi · tanggal Hijriah hisab tabular, penetapan resmi mengikuti pemerintah.</span>
    </div>
</footer>
<nav class="bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" {!! request()->routeIs('home') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'beranda'])</span><span class="bn-label">Beranda</span></a>
    <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}" {!! request()->routeIs('lembaga.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'lembaga'])</span><span class="bn-label">Lembaga</span></a>
    <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}" {!! request()->routeIs('zakat.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</span><span class="bn-label">Zakat</span></a>
    <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}" {!! request()->routeIs('edukasi.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'edukasi'])</span><span class="bn-label">Edukasi</span></a>
    @auth
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard','akun.*') ? 'active' : '' }}" {!! request()->routeIs('dashboard','akun.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'akun'])</span><span class="bn-label">Akun</span></a>
    @else
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login','register') ? 'active' : '' }}" {!! request()->routeIs('login','register') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'akun'])</span><span class="bn-label">Masuk</span></a>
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
<script>
// Menu akun ringkas di header: avatar kecil membuka menu.
(function () {
  var tombol = document.getElementById('akun-menu-tombol');
  var menu = document.getElementById('akun-menu');
  if (!tombol || !menu) return;
  function tutup() { menu.hidden = true; tombol.setAttribute('aria-expanded', 'false'); }
  tombol.addEventListener('click', function (e) {
    e.stopPropagation();
    var buka = menu.hidden;
    menu.hidden = !buka;
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
  });
  document.addEventListener('click', function (e) {
    if (!menu.hidden && !menu.contains(e.target)) tutup();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { tutup(); tombol.focus(); }
  });
})();
</script>
</body>
</html>
