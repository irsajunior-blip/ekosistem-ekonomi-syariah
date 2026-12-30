@extends('layouts.app')
@section('title', $lembaga['nama'] . ' — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Lembaga', 'url' => route('lembaga.index')], ['label' => $lembaga['nama'], 'url' => null]], 'kembali' => ['label' => 'Kembali ke Direktori Lembaga', 'url' => route('lembaga.index')]])
<section class="panel lembaga-detail">
    <div class="lembaga-head">
        @include('partials.logo-lembaga', ['l' => $lembaga, 'besar' => true])
        <div>
            <span class="badge">{{ $kategoriNama }}</span>
            <h1 class="page-title">{{ $lembaga['nama'] }}</h1>
            <p class="lead">{{ $lembaga['peran'] }}</p>
        </div>
    </div>
    <p>{{ $lembaga['deskripsi'] }}</p>
    <h2>Layanan &amp; Program</h2>
    <ul class="layanan">
        @foreach($lembaga['layanan'] as $layanan)<li>{{ $layanan }}</li>@endforeach
    </ul>
    <p><a class="btn btn-primary" href="{{ $lembaga['url'] }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">Kunjungi {{ $lembaga['url_label'] ?? 'Situs Resmi' }} @include('partials.ikon-panah', ['jenis' => 'keluar'])</a></p>
    @isset($lembaga['url_catatan'])<p class="muted">{{ $lembaga['url_catatan'] }}</p>@endisset
    <p class="muted">Sumber: {{ $lembaga['sumber'] }}, ditinjau {{ $lembaga['diperiksa'] ?? $tanggalAkses }}. Layanan dan transaksi {{ $lembaga['singkatan'] }} tersedia melalui kanal resmi lembaga.</p>
</section>

@if($terkait->isNotEmpty())
    <h2 class="section-title">Lembaga Terkait</h2>
    <section class="grid">
        @foreach($terkait as $l)
            @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
        @endforeach
    </section>
@endif

<nav class="fb-aksi" aria-label="Navigasi bawah halaman">
    <a class="btn btn-primary" href="{{ route('lembaga.index') }}">Kembali ke Direktori Lembaga</a>
    <a class="btn btn-outline-dark" href="{{ route('lembaga.index', ['kategori' => $lembaga['kategori']]) }}">Lembaga Sekategori: {{ $kategoriNama }}</a>
</nav>
@endsection
