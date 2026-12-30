<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ekosistem Ekonomi Syariah')</title>
    <meta name="description" content="Ekosistem ekonomi syariah holistik: keuangan syariah, ZISWAF, pasar halal, UMKM, dan edukasi.">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}">🌙 Ekosistem<span>Syariah</span></a>
        <nav class="main-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}">Kalkulator Zakat</a>
            <a href="{{ route('ziswaf.index') }}" class="{{ request()->routeIs('ziswaf.*') ? 'active' : '' }}">ZISWAF</a>
            <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}">Keuangan Syariah</a>
            <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}">Pasar Halal &amp; UMKM</a>
            <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}">Edukasi</a>
        </nav>
    </div>
</header>
<main class="container">
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container">
        <p><strong>Ekosistem Ekonomi Syariah</strong> — keuangan, ZISWAF, pasar halal, UMKM, dan edukasi dalam satu ekosistem.</p>
        <p class="muted">Seluruh angka, program, produk, dan direktori di situs ini adalah <strong>data contoh (dummy)</strong> untuk pengembangan, bukan data lembaga nyata.</p>
    </div>
</footer>
</body>
</html>
