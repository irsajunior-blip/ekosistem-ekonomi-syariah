<!DOCTYPE html>
<html lang="{{ \App\Support\Bahasa::current() }}" dir="{{ \App\Support\Bahasa::dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ekosistem Ekonomi Syariah')</title>
    <meta name="description" content="{{ \App\Support\Seo::deskripsi() }}">
    <link rel="canonical" href="{{ \App\Support\Seo::kanonik() }}">
    @if(\App\Support\Seo::noindex())<meta name="robots" content="noindex, nofollow">@else<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">@endif
    <meta name="author" content="M. Irsa Permana">
    <meta name="application-name" content="Ekosistem Syariah">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ekosistem Syariah, Ekonomi Syariah Indonesia">
    <meta property="og:title" content="@yield('title', 'Ekosistem Ekonomi Syariah')">
    <meta property="og:description" content="{{ \App\Support\Seo::deskripsi() }}">
    <meta property="og:url" content="{{ \App\Support\Seo::kanonik() }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:image" content="{{ asset('logo.svg') }}">
    <meta property="og:image:alt" content="Logo Ekosistem Syariah, Ekonomi Syariah Indonesia">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'Ekosistem Ekonomi Syariah')">
    <meta name="twitter:description" content="{{ \App\Support\Seo::deskripsi() }}">
    <meta name="twitter:image" content="{{ asset('logo.svg') }}">
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => [['@type' => 'Organization', '@id' => url('/') . '#organisasi', 'name' => 'Ekosistem Syariah, Ekonomi Syariah Indonesia', 'url' => url('/'), 'logo' => asset('logo.svg'), 'description' => 'Portal ekosistem ekonomi syariah Indonesia yang tumbuh dari Ponorogo dan melayani Indonesia.', 'alternateName' => ['Ekosistem Syariah', 'Ekosistem Ekonomi Syariah', 'Ekosistem Syariah Indonesia', 'www.ekosistem-syariah.my.id'], 'areaServed' => 'ID', 'knowsAbout' => ['Ekosistem syariah', 'Ekonomi syariah Indonesia', 'Keuangan syariah', 'Zakat', 'Wakaf', 'Sertifikasi halal', 'UMKM halal'], 'founder' => ['@type' => 'Person', 'name' => 'M. Irsa Permana', 'sameAs' => ['https://www.instagram.com/irsa.permana']], 'sameAs' => ['https://www.instagram.com/irsa.permana']], ['@type' => 'WebSite', '@id' => url('/') . '#situs', 'name' => 'Ekosistem Syariah', 'alternateName' => ['Ekosistem Ekonomi Syariah', 'Ekosistem Syariah Indonesia'], 'url' => url('/'), 'inLanguage' => 'id-ID', 'publisher' => ['@id' => url('/') . '#organisasi'], 'potentialAction' => ['@type' => 'SearchAction', 'target' => ['@type' => 'EntryPoint', 'urlTemplate' => url('/lembaga') . '?q={search_term_string}'], 'query-input' => 'required name=search_term_string']], ['@type' => 'WebPage', '@id' => \App\Support\Seo::kanonik() . '#halaman', 'url' => \App\Support\Seo::kanonik(), 'name' => trim($__env->yieldContent('title', 'Ekosistem Ekonomi Syariah')), 'description' => \App\Support\Seo::deskripsi(), 'inLanguage' => 'id-ID', 'isPartOf' => ['@id' => url('/') . '#situs'], 'about' => ['@id' => url('/') . '#organisasi']]]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <meta name="theme-color" content="#06281d">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') . '?v=58' }}">
    @include('partials.fitur-baru-css')
</head>
<body>
<a class="skip-link" href="#konten">{{ \App\Support\Bahasa::t('skip') }}</a>
<div class="data-strip">
    <div class="container">
        <span class="dot" aria-hidden="true"></span>
        @if(\App\Data\Harian::tanggalMasehi())
            <span class="strip-tanggal">{{ \App\Support\Bahasa::tanggalMasehi() }}@if(\App\Data\Harian::tanggalHijriahTeks()) · <b>{{ \App\Support\Bahasa::tanggalHijriah() }}</b>@endif</span>
        @endif
        @if(\App\Data\Harian::hargaEmasTeks())
            <span class="strip-emas">{{ \App\Support\Bahasa::t('strip.gold') }} <b>{{ \App\Data\Harian::hargaEmasTeks() }}</b>@if(\App\Data\Harian::tanggalHargaTeks()) <span class="strip-emas-tanggal">({{ \App\Support\Bahasa::t('strip.price_date', ['date' => \App\Data\Harian::tanggalHargaTeks()]) }})</span>@endif</span>
        @endif
        <span class="strip-pernyataan">{{ \App\Support\Bahasa::t('strip.statement') }}</span>
    </div>
</div>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ \App\Support\Bahasa::t('brand.aria') }}">
            @include('partials.logo', ['ukuran' => 'sedang', 'tema' => 'gelap'])
        </a>
        <nav class="main-nav" aria-label="{{ \App\Support\Bahasa::t('nav.main') }}">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" {!! request()->routeIs('home') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.home') }}</a>
            <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}" {!! request()->routeIs('lembaga.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.institutions') }}</a>
            <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}" {!! request()->routeIs('keuangan.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.finance') }}</a>
            <a href="{{ route('ziswaf.index') }}" class="{{ request()->routeIs('ziswaf.*') ? 'active' : '' }}" {!! request()->routeIs('ziswaf.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.ziswaf') }}</a>
            <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}" {!! request()->routeIs('pasar.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.halal_market') }}</a>
            <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}" {!! request()->routeIs('zakat.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.zakat') }}</a>
            <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}" {!! request()->routeIs('edukasi.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.education') }}</a>
            <a href="{{ route('skor.index') }}" class="{{ request()->routeIs('skor.*') ? 'active' : '' }}" {!! request()->routeIs('skor.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.readiness') }}</a>
            <a href="{{ route('radar.index') }}" class="{{ request()->routeIs('radar.*') ? 'active' : '' }}" {!! request()->routeIs('radar.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.radar') }}</a>
            <a href="{{ route('jejak.index') }}" class="{{ request()->routeIs('jejak.*') ? 'active' : '' }}" {!! request()->routeIs('jejak.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.local') }}</a>
            <a href="{{ route('simulasi.index') }}" class="{{ request()->routeIs('simulasi.*') ? 'active' : '' }}" {!! request()->routeIs('simulasi.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.simulation') }}</a>
            <a href="{{ route('tanya.index') }}" class="{{ request()->routeIs('tanya.*') ? 'active' : '' }}" {!! request()->routeIs('tanya.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.ask') }}</a>
            <a href="{{ route('revolusi.index') }}" class="{{ request()->routeIs('revolusi.*','kepercayaan.*','peta.*','cek-halal.*','kelas.*','peluang.*','data-terbuka.*','umkm-naik-kelas.*') ? 'active' : '' }}">Revolusi Ekosistem</a>
            <a href="{{ route('faraid.index') }}" class="{{ request()->routeIs('faraid.*') ? 'active' : '' }}" {!! request()->routeIs('faraid.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.faraid') }}</a>
            <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'active' : '' }}" {!! request()->routeIs('kalender.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.calendar') }}</a>
            <a href="{{ route('halal.panduan') }}" class="{{ request()->routeIs('halal.*') ? 'active' : '' }}" {!! request()->routeIs('halal.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.halal_cert') }}</a>
            <a href="{{ route('umkm-halal.index') }}" class="{{ request()->routeIs('umkm-halal.*') ? 'active' : '' }}" {!! request()->routeIs('umkm-halal.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.local_msme') }}</a>
            <a href="{{ route('kerja-sama.index') }}" class="nav-kerja-sama-hp {{ request()->routeIs('kerja-sama.*') ? 'active' : '' }}" {!! request()->routeIs('kerja-sama.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('footer.partnership') }}</a>
            <a href="{{ route('tentang.index') }}" class="{{ request()->routeIs('tentang.*') ? 'active' : '' }}" {!! request()->routeIs('tentang.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.about') }}</a>
        </nav>
        <nav class="nav-desktop" aria-label="{{ \App\Support\Bahasa::t('nav.main') }}">
            <a href="{{ route('home') }}" class="nav-grup-utama {{ request()->routeIs('home') ? 'active' : '' }}" {!! request()->routeIs('home') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.home') }}</a>
            <div class="nav-grup">
                <button type="button" class="nav-grup-utama nav-grup-tombol {{ request()->routeIs('lembaga.*','jejak.*','umkm-halal.*') ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">{{ \App\Support\Bahasa::t('nav.institutions') }}<span class="nav-grup-titik" aria-hidden="true"></span></button>
                <div class="nav-dropdown">
                    <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}" {!! request()->routeIs('lembaga.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('footer.directory') }}</a>
                    <a href="{{ route('jejak.index') }}" class="{{ request()->routeIs('jejak.*') ? 'active' : '' }}" {!! request()->routeIs('jejak.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.local') }}</a>
                    <a href="{{ route('umkm-halal.index') }}" class="{{ request()->routeIs('umkm-halal.*') ? 'active' : '' }}" {!! request()->routeIs('umkm-halal.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.local_msme') }}</a>
                </div>
            </div>
            <div class="nav-grup">
                <button type="button" class="nav-grup-utama nav-grup-tombol {{ request()->routeIs('keuangan.*','zakat.*','faraid.*','simulasi.*') ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">{{ \App\Support\Bahasa::t('nav.finance') }}<span class="nav-grup-titik" aria-hidden="true"></span></button>
                <div class="nav-dropdown">
                    <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}" {!! request()->routeIs('keuangan.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('footer.finance') }}</a>
                    <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}" {!! request()->routeIs('zakat.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.zakat') }}</a>
                    <a href="{{ route('faraid.index') }}" class="{{ request()->routeIs('faraid.*') ? 'active' : '' }}" {!! request()->routeIs('faraid.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.faraid') }}</a>
                    <a href="{{ route('simulasi.index') }}" class="{{ request()->routeIs('simulasi.*') ? 'active' : '' }}" {!! request()->routeIs('simulasi.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.simulation') }}</a>
                </div>
            </div>
            <a href="{{ route('ziswaf.index') }}" class="nav-grup-utama {{ request()->routeIs('ziswaf.*') ? 'active' : '' }}" {!! request()->routeIs('ziswaf.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.ziswaf') }}</a>
            <div class="nav-grup">
                <button type="button" class="nav-grup-utama nav-grup-tombol {{ request()->routeIs('pasar.*','halal.*','umkm-halal.*') ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">{{ \App\Support\Bahasa::t('nav.halal_market') }}<span class="nav-grup-titik" aria-hidden="true"></span></button>
                <div class="nav-dropdown">
                    <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}" {!! request()->routeIs('pasar.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('footer.market') }}</a>
                    <a href="{{ route('halal.panduan') }}" class="{{ request()->routeIs('halal.*') ? 'active' : '' }}" {!! request()->routeIs('halal.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.halal_cert') }}</a>
                    <a href="{{ route('umkm-halal.index') }}" class="{{ request()->routeIs('umkm-halal.*') ? 'active' : '' }}" {!! request()->routeIs('umkm-halal.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.local_msme') }}</a>
                </div>
            </div>
            <div class="nav-grup">
                <button type="button" class="nav-grup-utama nav-grup-tombol {{ request()->routeIs('edukasi.*','tanya.*','kalender.*') ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">{{ \App\Support\Bahasa::t('nav.education') }}<span class="nav-grup-titik" aria-hidden="true"></span></button>
                <div class="nav-dropdown">
                    <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}" {!! request()->routeIs('edukasi.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('footer.education') }}</a>
                    <a href="{{ route('tanya.index') }}" class="{{ request()->routeIs('tanya.*') ? 'active' : '' }}" {!! request()->routeIs('tanya.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.ask') }}</a>
                    <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'active' : '' }}" {!! request()->routeIs('kalender.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.calendar') }}</a>
                </div>
            </div>
            <div class="nav-grup">
                <button type="button" class="nav-grup-utama nav-grup-tombol {{ request()->routeIs('skor.*','radar.*','simulasi.*','tanya.*') ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">{{ \App\Support\Bahasa::t('nav.features') }}<span class="nav-grup-titik" aria-hidden="true"></span></button>
                <div class="nav-dropdown">
                    <a href="{{ route('skor.index') }}" class="{{ request()->routeIs('skor.*') ? 'active' : '' }}" {!! request()->routeIs('skor.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.readiness') }}</a>
                    <a href="{{ route('radar.index') }}" class="{{ request()->routeIs('radar.*') ? 'active' : '' }}" {!! request()->routeIs('radar.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.radar') }}</a>
                    <a href="{{ route('simulasi.index') }}" class="{{ request()->routeIs('simulasi.*') ? 'active' : '' }}" {!! request()->routeIs('simulasi.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.simulation') }}</a>
                    <a href="{{ route('tanya.index') }}" class="{{ request()->routeIs('tanya.*') ? 'active' : '' }}" {!! request()->routeIs('tanya.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.ask') }}</a>
                    <a href="{{ route('revolusi.index') }}">Revolusi Ekosistem</a>
                    <a href="{{ route('kepercayaan.index') }}">Lencana Kepercayaan</a>
                    <a href="{{ route('peta.index') }}">Peta Ekosistem</a>
                    <a href="{{ route('cek-halal.index') }}">Cek Halal Cepat</a>
                    <a href="{{ route('kelas.index') }}">Kelas dan Komunitas</a>
                    <a href="{{ route('peluang.index') }}">Peluang Syariah</a>
                    <a href="{{ route('data-terbuka.index') }}">Data Terbuka</a>
                    <a href="{{ route('umkm-naik-kelas.index') }}">UMKM Naik Kelas</a>
                </div>
            </div>
            <div class="nav-grup">
                <button type="button" class="nav-grup-utama nav-grup-tombol {{ request()->routeIs('tentang.*','kerja-sama.*') ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">{{ \App\Support\Bahasa::t('nav.about') }}<span class="nav-grup-titik" aria-hidden="true"></span></button>
                <div class="nav-dropdown">
                    <a href="{{ route('tentang.index') }}" class="{{ request()->routeIs('tentang.*') ? 'active' : '' }}" {!! request()->routeIs('tentang.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('nav.about') }}</a>
                    <a href="{{ route('kerja-sama.index') }}" class="{{ request()->routeIs('kerja-sama.*') ? 'active' : '' }}" {!! request()->routeIs('kerja-sama.*') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('footer.partnership') }}</a>
                </div>
            </div>
        </nav>

        <details class="nav-menu-mobile" id="nav-menu-mobile">
            <summary aria-label="{{ \App\Support\Bahasa::t('nav.main') }}"><span class="nav-menu-burger" aria-hidden="true"><i></i><i></i></span><span class="nav-menu-label">Menu</span></summary>
            <div class="nav-menu-panel">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" {!! request()->routeIs('home') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'beranda'])</span><span>{{ \App\Support\Bahasa::t('nav.home') }}</span></a>
                <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}" {!! request()->routeIs('lembaga.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'lembaga'])</span><span>{{ \App\Support\Bahasa::t('nav.institutions') }}</span></a>
                <a href="{{ route('keuangan.index') }}" class="{{ request()->routeIs('keuangan.*') ? 'active' : '' }}" {!! request()->routeIs('keuangan.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'keuangan'])</span><span>{{ \App\Support\Bahasa::t('nav.finance') }}</span></a>
                <a href="{{ route('ziswaf.index') }}" class="{{ request()->routeIs('ziswaf.*') ? 'active' : '' }}" {!! request()->routeIs('ziswaf.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'ziswaf'])</span><span>{{ \App\Support\Bahasa::t('nav.ziswaf') }}</span></a>
                <a href="{{ route('pasar.index') }}" class="{{ request()->routeIs('pasar.*') ? 'active' : '' }}" {!! request()->routeIs('pasar.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'pasar'])</span><span>{{ \App\Support\Bahasa::t('nav.halal_market') }}</span></a>
                <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}" {!! request()->routeIs('zakat.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'kalkulator'])</span><span>{{ \App\Support\Bahasa::t('nav.zakat') }}</span></a>
                <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}" {!! request()->routeIs('edukasi.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'edukasi'])</span><span>{{ \App\Support\Bahasa::t('nav.education') }}</span></a>
                <a href="{{ route('skor.index') }}" class="{{ request()->routeIs('skor.*') ? 'active' : '' }}" {!! request()->routeIs('skor.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'skor'])</span><span>{{ \App\Support\Bahasa::t('nav.readiness') }}</span></a>
                <a href="{{ route('radar.index') }}" class="{{ request()->routeIs('radar.*') ? 'active' : '' }}" {!! request()->routeIs('radar.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'radar'])</span><span>{{ \App\Support\Bahasa::t('nav.radar') }}</span></a>
                <a href="{{ route('jejak.index') }}" class="{{ request()->routeIs('jejak.*') ? 'active' : '' }}" {!! request()->routeIs('jejak.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'jejak'])</span><span>{{ \App\Support\Bahasa::t('nav.local') }}</span></a>
                <a href="{{ route('simulasi.index') }}" class="{{ request()->routeIs('simulasi.*') ? 'active' : '' }}" {!! request()->routeIs('simulasi.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'simulasi'])</span><span>{{ \App\Support\Bahasa::t('nav.simulation') }}</span></a>
                <a href="{{ route('tanya.index') }}" class="{{ request()->routeIs('tanya.*') ? 'active' : '' }}" {!! request()->routeIs('tanya.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'tanya'])</span><span>{{ \App\Support\Bahasa::t('nav.ask') }}</span></a>
                <a href="{{ route('faraid.index') }}" class="{{ request()->routeIs('faraid.*') ? 'active' : '' }}" {!! request()->routeIs('faraid.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'faraid'])</span><span>{{ \App\Support\Bahasa::t('nav.faraid') }}</span></a>
                <a href="{{ route('kalender.index') }}" class="{{ request()->routeIs('kalender.*') ? 'active' : '' }}" {!! request()->routeIs('kalender.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'kalender'])</span><span>{{ \App\Support\Bahasa::t('nav.calendar') }}</span></a>
                <a href="{{ route('halal.panduan') }}" class="{{ request()->routeIs('halal.*') ? 'active' : '' }}" {!! request()->routeIs('halal.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'sertifikasi'])</span><span>{{ \App\Support\Bahasa::t('nav.halal_cert') }}</span></a>
                <a href="{{ route('umkm-halal.index') }}" class="{{ request()->routeIs('umkm-halal.*') ? 'active' : '' }}" {!! request()->routeIs('umkm-halal.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'umkm'])</span><span>{{ \App\Support\Bahasa::t('nav.local_msme') }}</span></a>
                <a href="{{ route('revolusi.index') }}"><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'skor'])</span><span>Revolusi Ekosistem</span></a>
                <a href="{{ route('cek-halal.index') }}"><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'sertifikasi'])</span><span>Cek Halal Cepat</span></a>
                <a href="{{ route('peta.index') }}"><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'jejak'])</span><span>Peta Ekosistem</span></a>
                <a href="{{ route('kerja-sama.index') }}" class="{{ request()->routeIs('kerja-sama.*') ? 'active' : '' }}" {!! request()->routeIs('kerja-sama.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'kerja-sama'])</span><span>{{ \App\Support\Bahasa::t('footer.partnership') }}</span></a>
                <a href="{{ route('tentang.index') }}" class="{{ request()->routeIs('tentang.*') ? 'active' : '' }}" {!! request()->routeIs('tentang.*') ? 'aria-current="page"' : '' !!}><span class="nav-menu-ikon">@include('partials.ikon', ['nama' => 'tentang'])</span><span>{{ \App\Support\Bahasa::t('nav.about') }}</span></a>
            </div>
        </details>
        <nav class="lang-switch" aria-label="{{ \App\Support\Bahasa::t('lang.label') }}">
            @foreach(['id' => 'ID', 'en' => 'EN', 'ar' => 'عربي'] as $kode => $label)
                <a href="{{ route('bahasa', $kode) }}" lang="{{ $kode }}" class="{{ \App\Support\Bahasa::current() === $kode ? 'active' : '' }}" {!! \App\Support\Bahasa::current() === $kode ? 'aria-current="true"' : '' !!}>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="header-actions">
            @auth
                {{-- Header akun ringkas: avatar kecil saja, ditekan membuka menu akun. --}}
                <div class="akun-menu-wrap">
                    <button class="akun-menu-tombol" type="button" id="akun-menu-tombol" aria-haspopup="true" aria-expanded="false" aria-controls="akun-menu" aria-label="{{ \App\Support\Bahasa::t('auth.account_menu') }} {{ auth()->user()->name }}">
                        @include('partials.avatar', ['pengguna' => auth()->user(), 'kelas' => 'avatar avatar-kecil'])
                    </button>
                    <div class="akun-menu" id="akun-menu" role="menu" hidden>
                        <p class="akun-menu-kepala">
                            <strong>{{ auth()->user()->name }}</strong>
                            @if(auth()->user()->member_no)<span>{{ \App\Support\Bahasa::t('auth.member_id', ['id' => (int) auth()->user()->member_no]) }}</span>@endif
                        </p>
                        @if(auth()->user()->hasVerifiedEmail())
                            <a role="menuitem" href="{{ route('dashboard') }}">{{ \App\Support\Bahasa::t('auth.dashboard') }}</a>
                        @else
                            <a role="menuitem" href="{{ route('verification.notice') }}">{{ \App\Support\Bahasa::t('auth.verify_email') }}</a>
                        @endif
                        <a role="menuitem" href="{{ route('akun.profil') }}">{{ \App\Support\Bahasa::t('auth.profile') }}</a>
                        <a role="menuitem" href="{{ route('akun.pengaturan') }}">{{ \App\Support\Bahasa::t('auth.settings') }}</a>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" role="menuitem">{{ \App\Support\Bahasa::t('auth.logout') }}</button>
                        </form>
                    </div>
                </div>
            @else
                <a class="btn-login" href="{{ route('login') }}">{{ \App\Support\Bahasa::t('auth.login') }}</a>
                <a class="btn-register" href="{{ route('register') }}">{{ \App\Support\Bahasa::t('auth.register') }}</a>
            @endauth
        </div>
    </div>
</header>
<main class="container" id="konten" tabindex="-1">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(\App\Support\Bahasa::current() !== 'id' && request()->routeIs('edukasi.*','lembaga.*','jejak.*','umkm-halal.*','halal.*','tanya.*','radar.*'))
        <div class="alert bahasa-notice" role="note">{{ \App\Support\Bahasa::t('notice.long') }}</div>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-brand">
                @include('partials.logo', ['ukuran' => 'besar', 'tema' => 'gelap'])
            </div>
            <p class="muted">{{ \App\Support\Bahasa::t('footer.desc') }}</p>
        </div>
        <nav class="footer-nav" aria-label="{{ \App\Support\Bahasa::t('footer.explore') }}">
            <p class="footer-judul"><strong>{{ \App\Support\Bahasa::t('footer.explore') }}</strong></p>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">{{ \App\Support\Bahasa::t('nav.home') }}</a></li>
                <li><a href="{{ route('lembaga.index') }}">{{ \App\Support\Bahasa::t('footer.directory') }}</a></li>
                <li><a href="{{ route('keuangan.index') }}">{{ \App\Support\Bahasa::t('footer.finance') }}</a></li>
                <li><a href="{{ route('ziswaf.index') }}">{{ \App\Support\Bahasa::t('nav.ziswaf') }}</a></li>
                <li><a href="{{ route('pasar.index') }}">{{ \App\Support\Bahasa::t('footer.market') }}</a></li>
                <li><a href="{{ route('edukasi.index') }}">{{ \App\Support\Bahasa::t('footer.education') }}</a></li>
                <li><a href="{{ route('kerja-sama.index') }}">{{ \App\Support\Bahasa::t('footer.partnership') }}</a></li>
                <li><a href="{{ route('tentang.index') }}">{{ \App\Support\Bahasa::t('nav.about') }}</a></li>
            </ul>
        </nav>
        <nav class="footer-nav" aria-label="{{ \App\Support\Bahasa::t('footer.features') }}">
            <p class="footer-judul"><strong>{{ \App\Support\Bahasa::t('footer.features') }}</strong></p>
            <ul class="footer-links">
                <li><a href="{{ route('zakat.index') }}">{{ \App\Support\Bahasa::t('nav.zakat') }}</a></li>
                <li><a href="{{ route('skor.index') }}">{{ \App\Support\Bahasa::t('footer.readiness') }}</a></li>
                <li><a href="{{ route('radar.index') }}">{{ \App\Support\Bahasa::t('footer.radar') }}</a></li>
                <li><a href="{{ route('simulasi.index') }}">{{ \App\Support\Bahasa::t('nav.simulation') }}</a></li>
                <li><a href="{{ route('tanya.index') }}">{{ \App\Support\Bahasa::t('footer.ask') }}</a></li>
                <li><a href="{{ route('faraid.index') }}">{{ \App\Support\Bahasa::t('footer.faraid') }}</a></li>
                <li><a href="{{ route('kalender.index') }}">{{ \App\Support\Bahasa::t('nav.calendar') }}</a></li>
                <li><a href="{{ route('halal.panduan') }}">{{ \App\Support\Bahasa::t('footer.halal_guide') }}</a></li>
                <li><a href="{{ route('umkm-halal.index') }}">{{ \App\Support\Bahasa::t('nav.local_msme') }}</a></li>
                <li><a href="{{ route('jejak.index') }}">{{ \App\Support\Bahasa::t('footer.local') }}</a></li>
                <li><a href="{{ route('revolusi.index') }}">Revolusi Ekosistem</a></li>
                <li><a href="{{ route('cek-halal.index') }}">Cek Halal Cepat</a></li>
                <li><a href="{{ route('peta.index') }}">Peta Ekosistem</a></li>
                <li><a href="{{ route('kepercayaan.index') }}">Skor Kepercayaan</a></li>
            </ul>
        </nav>
        <div>
            <p class="footer-judul"><strong>{{ \App\Support\Bahasa::t('footer.sources') }}</strong></p>
            <p class="muted">{{ \App\Support\Bahasa::t('footer.source_text') }} <a href="{{ \App\Data\Harian::sumberEmas()['url'] }}" target="_blank" rel="noopener">Logam Mulia</a>@if(\App\Data\Harian::diperbaruiTeks()){{ \App\Support\Bahasa::t('footer.source_last', ['date' => \App\Data\Harian::diperbaruiTeks()]) }}@endif{{ \App\Support\Bahasa::t('footer.source_profiles') }}</p>
        </div>
        <div>
            <p class="footer-judul"><strong>{{ \App\Support\Bahasa::t('footer.terms') }}</strong></p>
            <p class="muted footer-legal">{{ \App\Support\Bahasa::t('footer.legal') }}</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ \App\Data\Harian::hariIni()->format('Y') }} Ekosistem Ekonomi Syariah Indonesia.</span>
        <span>{{ \App\Support\Bahasa::t('footer.bottom') }}</span>
    </div>
</footer>
<nav class="bottom-nav" aria-label="{{ \App\Support\Bahasa::t('nav.bottom') }}">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" {!! request()->routeIs('home') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'beranda'])</span><span class="bn-label">{{ \App\Support\Bahasa::t('nav.home') }}</span></a>
    <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}" {!! request()->routeIs('lembaga.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'lembaga'])</span><span class="bn-label">{{ \App\Support\Bahasa::t('nav.institutions') }}</span></a>
    <a href="{{ route('zakat.index') }}" class="{{ request()->routeIs('zakat.*') ? 'active' : '' }}" {!! request()->routeIs('zakat.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</span><span class="bn-label">{{ \App\Support\Bahasa::current() === 'ar' ? 'الزكاة' : 'Zakat' }}</span></a>
    <a href="{{ route('edukasi.index') }}" class="{{ request()->routeIs('edukasi.*') ? 'active' : '' }}" {!! request()->routeIs('edukasi.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'edukasi'])</span><span class="bn-label">{{ \App\Support\Bahasa::t('nav.education') }}</span></a>
    @auth
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard','akun.*') ? 'active' : '' }}" {!! request()->routeIs('dashboard','akun.*') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'akun'])</span><span class="bn-label">{{ \App\Support\Bahasa::t('nav.account') }}</span></a>
    @else
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login','register') ? 'active' : '' }}" {!! request()->routeIs('login','register') ? 'aria-current="page"' : '' !!}><span class="bn-icon">@include('partials.ikon', ['nama' => 'akun'])</span><span class="bn-label">{{ \App\Support\Bahasa::t('auth.login') }}</span></a>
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
            if (status) { status.textContent = ok ? @json(\App\Support\Bahasa::t('copy.done')) : @json(\App\Support\Bahasa::t('copy.fail')); }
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

<script>
// Panel menu HP: mudah ditutup (klik luar, Escape, atau memilih tautan).
(function () {
  var menu = document.getElementById('nav-menu-mobile');
  if (!menu) return;
  document.addEventListener('click', function (e) {
    if (menu.open && !menu.contains(e.target)) menu.open = false;
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menu.open) { menu.open = false; menu.querySelector('summary').focus(); }
  });
  menu.querySelectorAll('.nav-menu-panel a').forEach(function (a) {
    a.addEventListener('click', function () { menu.open = false; });
  });
})();
</script>

<script>
// Menu desktop berkelompok: klik pertama membuka pilihan dropdown dulu,
// pengguna lalu mengklik pilihan tujuannya. Klik di luar / Escape menutup.
(function () {
  var grups = document.querySelectorAll('.nav-desktop .nav-grup');
  if (!grups.length) return;
  function tutupSemua(kecuali) {
    grups.forEach(function (g) {
      if (g !== kecuali) {
        g.classList.remove('terbuka');
        var t = g.querySelector('.nav-grup-tombol');
        if (t) t.setAttribute('aria-expanded', 'false');
      }
    });
  }
  grups.forEach(function (g) {
    var tombol = g.querySelector('.nav-grup-tombol');
    if (!tombol) return;
    tombol.addEventListener('click', function (e) {
      e.stopPropagation();
      var akanBuka = !g.classList.contains('terbuka');
      tutupSemua(g);
      g.classList.toggle('terbuka', akanBuka);
      tombol.setAttribute('aria-expanded', akanBuka ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.nav-desktop .nav-grup')) tutupSemua(null);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var terbuka = document.querySelector('.nav-desktop .nav-grup.terbuka');
    if (terbuka) {
      tutupSemua(null);
      var t = terbuka.querySelector('.nav-grup-tombol');
      if (t) t.focus();
    }
  });
})();
</script>
</body>
</html>
