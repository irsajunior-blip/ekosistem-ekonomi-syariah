@extends('layouts.app')
@section('title', 'ZISWAF — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">🤲 Zakat, Infaq, Sedekah &amp; Wakaf</h1>
<p class="lead">Instrumen distribusi kekayaan untuk pemerataan kesejahteraan. Program di bawah ini <strong>data contoh (dummy)</strong>.</p>
<section class="grid">
    @foreach($program as $p)
        <article class="card">
            <span class="badge">{{ $p['kategori'] }}</span>
            <h3>{{ $p['judul'] }}</h3>
            <p>{{ $p['deskripsi'] }}</p>
            <div class="progress"><div class="progress-bar" style="width: {{ $p['progres'] }}%"></div></div>
            <p class="muted">Terkumpul Rp {{ number_format($p['terkumpul'], 0, ',', '.') }} dari Rp {{ number_format($p['target'], 0, ',', '.') }} ({{ $p['progres'] }}%)</p>
        </article>
    @endforeach
</section>
<section class="panel">
    <h2>Tentang Wakaf Uang</h2>
    <p>Wakaf uang memungkinkan siapa pun berwakaf dengan nominal terjangkau. Pokok wakaf dijaga, dikelola secara produktif oleh nazhir, dan hasilnya disalurkan untuk pendidikan, kesehatan, dan pemberdayaan ekonomi umat.</p>
    <a class="btn btn-primary" href="{{ route('zakat.index') }}">Hitung Zakat Anda</a>
</section>
@endsection
