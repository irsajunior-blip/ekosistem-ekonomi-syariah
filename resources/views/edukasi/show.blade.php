@extends('layouts.app')
@section('title', $artikel['judul'] . ' — Edukasi Ekonomi Syariah')
@section('content')
<p><a href="{{ route('edukasi.index') }}">← Kembali ke Edukasi</a></p>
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
            <li><a href="{{ $sumber }}" target="_blank" rel="noopener noreferrer">{{ parse_url($sumber, PHP_URL_HOST) }} ↗</a></li>
        @endforeach
    </ul>
</section>

<h2 class="section-title">Materi Lainnya</h2>
<section class="grid">
    @foreach($lainnya as $a)
        <article class="card">
            <h3>{{ $a['judul'] }}</h3>
            <p>{{ $a['ringkasan'] }}</p>
            <a class="card-link" href="{{ route('edukasi.show', $a['slug']) }}">Baca materi →</a>
        </article>
    @endforeach
</section>
@endsection
