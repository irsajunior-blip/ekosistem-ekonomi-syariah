<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ekosistem Ekonomi Syariah')</title>
    <meta name="description" content="Portal informasi ekosistem ekonomi syariah Indonesia: MUI, DSN-MUI, BSI, BAZNAS, BPJPH, KNEKS, OJK, keuangan syariah, ZISWAF, pasar halal, dan edukasi.">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">۞</span> Ekosistem<span>Syariah</span></a>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}">Lembaga</a>
            <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}">Keuangan</a>
            <a href="{{ route('ziswaf.index') }}" class="{{ request()->routeIs('ziswaf.*') ? 'active' : '' }}">ZISWAF</a>
            <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}">Pasar Halal</a>
            <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}">Kalkulator Zakat</a>
            <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}">Edukasi</a>
        </nav>
    </div>
</header>
<main class="container">
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p><strong>Ekosistem Ekonomi Syariah</strong></p>
            <p class="muted">Portal informasi dan literasi ekonomi syariah Indonesia: regulator, perbankan, ZISWAF, jaminan produk halal, pasar modal, dan edukasi dalam satu ekosistem.</p>
        </div>
        <div>
            <p><strong>Sumber data</strong></p>
            <p class="muted">Profil lembaga dirangkum dari situs resmi masing-masing lembaga dan regulasi terkait, diperiksa 30 Desember 2026. Angka penggalangan, harga produk, dan statistik yang berubah-ubah sengaja tidak ditampilkan; cek langsung di situs resmi lembaga.</p>
        </div>
        <div>
            <p><strong>Disclaimer</strong></p>
            <p class="muted">Situs ini portal informasi independen, <strong>bukan situs resmi</strong> MUI, BSI, BAZNAS, BPJPH, OJK, atau lembaga lain yang ditampilkan, dan bukan nasihat keuangan atau fatwa. Transaksi dan donasi dilakukan langsung melalui kanal resmi lembaga.</p>
        </div>
    </div>
</footer>
</body>
</html>
