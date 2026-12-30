@extends('layouts.app')
@section('title', 'Pasar Halal & UMKM — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">🛍️ Pasar Halal &amp; UMKM Syariah</h1>
<p class="lead">Katalog produk halal dan direktori UMKM <strong>contoh (dummy)</strong>.</p>

<h2 class="section-title">Produk Halal Pilihan</h2>
<section class="grid">
    @foreach($produk as $p)
        <article class="card">
            <span class="badge">{{ $p['kategori'] }}</span>
            <h3>{{ $p['nama'] }}</h3>
            <p class="muted">oleh {{ $p['umkm'] }}</p>
            <p class="price">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
        </article>
    @endforeach
</section>

<h2 class="section-title">Direktori UMKM Syariah</h2>
<section class="grid">
    @foreach($umkm as $u)
        <article class="card">
            <span class="badge">{{ $u['bidang'] }}</span>
            <h3>{{ $u['nama'] }}</h3>
            <p class="muted">📍 {{ $u['lokasi'] }}</p>
            <p>{{ $u['keterangan'] }}</p>
        </article>
    @endforeach
</section>
@endsection
