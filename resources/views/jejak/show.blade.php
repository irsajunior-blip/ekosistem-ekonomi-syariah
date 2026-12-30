@extends('layouts.app')
@section('title', $entri['nama'] . ' — Jejak Ponorogo–Madiun')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Jejak Ponorogo–Madiun', 'url' => route('jejak.index')], ['label' => $entri['nama'], 'url' => null]], 'kembali' => ['label' => 'Kembali ke Jejak Ponorogo–Madiun', 'url' => route('jejak.index', ['wilayah' => $entri['wilayah']])]])

<section class="panel">
    <div class="fb-jejak-badge-row">
        <span class="badge">{{ $kategoriList[$entri['kategori']] ?? $entri['kategori'] }}</span>
        <span class="badge">{{ $wilayahList[$entri['wilayah']] ?? $entri['wilayah'] }}</span>
    </div>
    <h1 class="page-title">{{ $entri['nama'] }}</h1>
    @if(!empty($entri['singkatan']))
        <p class="muted" style="margin-top:0">{{ $entri['singkatan'] }}</p>
    @endif
    <p>{{ $entri['peran'] }}</p>

    <dl class="fb-jejak-meta">
        <div>
            <dt>Alamat</dt>
            <dd>{{ $entri['alamat'] }}</dd>
        </div>
        <div>
            <dt>Wilayah</dt>
            <dd>{{ $wilayahList[$entri['wilayah']] ?? $entri['wilayah'] }}</dd>
        </div>
        <div>
            <dt>Kategori</dt>
            <dd>{{ $kategoriList[$entri['kategori']] ?? $entri['kategori'] }}</dd>
        </div>
        @if(!empty($entri['url']))
            <div>
                <dt>Kanal Resmi</dt>
                <dd><a href="{{ $entri['url'] }}" target="_blank" rel="noopener" referrerpolicy="no-referrer">{{ $entri['url'] }} @include('partials.ikon-panah', ['jenis' => 'keluar'])</a></dd>
            </div>
        @endif
        <div>
            <dt>Sumber Verifikasi</dt>
            <dd>
                {{ $entri['sumber'] }} · ditinjau {{ $entri['diperiksa'] }}
                @if(!empty($entri['sumber_url']))
                    <br><a href="{{ $entri['sumber_url'] }}" target="_blank" rel="noopener" referrerpolicy="no-referrer">Buka sumber @include('partials.ikon-panah', ['jenis' => 'keluar'])</a>
                @endif
            </dd>
        </div>
    </dl>

    @if(!empty($entri['layanan']))
        <h2>Layanan</h2>
        <ul>
            @foreach($entri['layanan'] as $layanan)
                <li>{{ $layanan }}</li>
            @endforeach
        </ul>
    @endif

    <p class="muted">Jam layanan dan alamat dapat berubah; konfirmasikan melalui kanal resmi lembaga sebelum berkunjung.</p>
</section>

@if(!empty($terkait))
    <h2 class="section-title">Entri Terkait</h2>
    <section class="grid">
        @foreach($terkait as $e)
            <article class="card fb-jejak-kartu">
                <p class="badge">{{ $kategoriList[$e['kategori']] ?? $e['kategori'] }}</p>
                <h3><a href="{{ route('jejak.show', $e['slug']) }}">{{ $e['nama'] }}</a></h3>
                <p class="muted">{{ $wilayahList[$e['wilayah']] ?? $e['wilayah'] }} · {{ $e['alamat'] }}</p>
                <p>{{ $e['peran'] }}</p>
                <div class="card-actions">
                    <a class="btn btn-outline-dark" href="{{ route('jejak.show', $e['slug']) }}">Lihat profil @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
                </div>
            </article>
        @endforeach
    </section>
@endif

<nav class="fb-aksi" aria-label="Navigasi bawah halaman">
    <a class="btn btn-primary" href="{{ route('jejak.index', ['wilayah' => $entri['wilayah']]) }}">Kembali ke Jejak Ponorogo–Madiun</a>
    <a class="btn btn-outline-dark" href="{{ route('jejak.index', ['kategori' => $entri['kategori']]) }}">Lihat Kategori yang Sama</a>
    <a class="btn btn-outline-dark" href="{{ route('jejak.index', ['wilayah' => $entri['wilayah']]) }}">Lihat Wilayah yang Sama</a>
</nav>
@endsection
