@extends('layouts.app')
@section('title', $artikel['judul'] . ' — Edukasi Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Edukasi', 'url' => route('edukasi.index')], ['label' => $artikel['judul'], 'url' => null]], 'kembali' => ['label' => 'Kembali ke Edukasi', 'url' => route('edukasi.index')]])
<h1 class="page-title">{{ $artikel['judul'] }}</h1>
<p class="lead">{{ $artikel['ringkasan'] }}</p>

<section class="panel article materi">
    <h2>Pengertian</h2>
    <p>{{ $artikel['pengertian'] }}</p>

    <h2>Dalil</h2>
    <div class="dalil-list">
        @foreach($artikel['dalil'] as $dalil)
            <blockquote class="dalil">{{ $dalil }}</blockquote>
        @endforeach
    </div>

    <h2>Penerapan</h2>
    <p>{{ $artikel['penerapan'] }}</p>

    <h2>Contoh</h2>
    <p class="contoh">{{ $artikel['contoh'] }}</p>

    <h2>Sumber Rujukan</h2>
    <ul class="sumber-list">
        @foreach($artikel['sumber'] as $sumber)
            <li><a href="{{ $sumber }}" target="_blank" rel="noopener noreferrer">{{ parse_url($sumber, PHP_URL_HOST) }} @include('partials.ikon-panah', ['jenis' => 'keluar'])</a></li>
        @endforeach
    </ul>
</section>

<h2 class="section-title">Materi Lainnya</h2>
<section class="grid">
    @foreach($lainnya as $a)
        <article class="card">
            <h3>{{ $a['judul'] }}</h3>
            <p>{{ $a['ringkasan'] }}</p>
            <div class="card-actions"><a class="btn btn-outline-dark" href="{{ route('edukasi.show', $a['slug']) }}">Baca materi @include('partials.ikon-panah', ['jenis' => 'kanan'])</a></div>
        </article>
    @endforeach
</section>

<nav class="fb-aksi" aria-label="Navigasi bawah halaman">
    <a class="btn btn-primary" href="{{ route('edukasi.index') }}">Kembali ke Daftar Materi Edukasi</a>
    <a class="btn btn-outline-dark" href="{{ route('tanya.index') }}">Tanya Syariah Berdalil</a>
</nav>
@endsection
