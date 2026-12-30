@extends('layouts.app')
@section('title', 'ZISWAF — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">🤲 Zakat, Infak, Sedekah &amp; Wakaf</h1>
<p class="lead">Lembaga resmi pengelola dana sosial syariah Indonesia. Donasi dan zakat disalurkan langsung melalui kanal resmi masing-masing lembaga; portal ini tidak menghimpun dana dan tidak menampilkan angka penggalangan.</p>
<section class="grid">
    @foreach($lembaga as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
    @endforeach
</section>
<section class="panel">
    <h2>Tentang Wakaf Uang</h2>
    <p>Wakaf uang hukumnya boleh menurut Fatwa MUI 11 Mei 2002 dan diatur UU No. 41 Tahun 2004 tentang Wakaf. Pokok wakaf dijaga kelestariannya, dikelola produktif oleh nazhir melalui Lembaga Keuangan Syariah Penerima Wakaf Uang (LKS-PWU), dan hasilnya disalurkan untuk ibadah serta kesejahteraan umum. Badan Wakaf Indonesia membina nazhir di seluruh Indonesia.</p>
    <div class="hero-actions">
        <a class="btn btn-primary" href="{{ route('zakat.index') }}">Hitung Zakat Anda</a>
        <a class="btn btn-outline-dark" href="{{ route('lembaga.show', 'bwi') }}">Profil Badan Wakaf Indonesia</a>
    </div>
</section>
@endsection
