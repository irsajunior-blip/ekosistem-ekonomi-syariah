@extends('layouts.app')
@section('title', 'Peta Ekosistem Hidup Ponorogo dan Madiun: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Peta Ekosistem', 'url' => null]], 'kembali' => null])
<section class="panel">
    <h1 class="page-title">Peta Ekosistem Hidup Ponorogo dan Madiun</h1>
    <p class="lead">{{ $total }} titik ekonomi syariah yang hidup di sekitar kita: {{ $jumlahJejak }} lembaga dan titik jejak lokal serta {{ $jumlahUmkm }} UMKM halal di Kabupaten Ponorogo, Kota Madiun, dan Kabupaten Madiun. Pilih wilayah atau kategori, lalu buka rute ke lokasinya melalui Google Maps.</p>
    <div class="fb-stat-grid">
        @foreach($wilayahList as $wk => $wv)
            <div class="fb-stat">
                <b>{{ $jumlahWilayah[$wk] ?? 0 }} titik</b>
                <span>{{ $wv }}</span>
            </div>
        @endforeach
    </div>
</section>

<form method="get" action="{{ route('peta.index') }}" class="panel filter-bar">
    <label>Cari nama, alamat, atau layanan
        <input type="search" name="q" value="{{ $q }}" placeholder="mis. BMT, BSI, sate, Lazismu">
    </label>
    <label>Wilayah
        <select name="wilayah">
            <option value="">Semua wilayah ({{ $total }})</option>
            @foreach($wilayahList as $k => $v)
                <option value="{{ $k }}" @selected($wilayah === $k)>{{ $v }} ({{ $jumlahWilayah[$k] ?? 0 }})</option>
            @endforeach
        </select>
    </label>
    <label>Kategori
        <select name="kategori">
            <option value="">Semua kategori ({{ $total }})</option>
            @foreach($kategoriList as $k => $v)
                <option value="{{ $k }}" @selected($kategori === $k)>{{ $v }} ({{ $jumlahKategori[$k] ?? 0 }})</option>
            @endforeach
        </select>
    </label>
    <div class="fb-jejak-filter-aksi">
        <button class="btn btn-primary" type="submit">Terapkan Filter</button>
        @if($adaFilter)
            <a class="btn btn-outline-dark" href="{{ route('peta.index') }}">Reset</a>
        @endif
    </div>
</form>

<div class="fb-jejak-hasil">
    <p class="muted" aria-live="polite">Menampilkan <strong>{{ count($entri) }}</strong> dari {{ $total }} titik{{ $adaFilter ? ' untuk filter yang dipilih' : '' }}.</p>
    @if($adaFilter)
        <a class="btn btn-outline-dark" href="{{ route('peta.index') }}">Tampilkan Semua Titik</a>
    @endif
</div>

@foreach($wilayahList as $wk => $wv)
    @php($grup = array_values(array_filter($entri, fn ($e) => $e['wilayah'] === $wk)))
    @if(count($grup) > 0)
        <h2 class="section-title">{{ $wv }} <span class="muted">({{ count($grup) }} titik)</span></h2>
        <section class="grid">
            @foreach($grup as $e)
                <article class="card fb-jejak-kartu">
                    <div class="fb-jejak-badge-row">
                        <span class="badge">{{ $e['kategori_label'] }}</span>
                        <span class="badge">{{ $e['wilayah_label'] }}</span>
                    </div>
                    <h3>{{ $e['nama'] }}</h3>
                    <p class="muted">{{ $e['alamat'] }}</p>
                    <p>{{ $e['keterangan'] }}</p>
                    @if(!empty($e['layanan']))
                        <ul class="layanan">
                            @foreach($e['layanan'] as $layanan)
                                <li>{{ $layanan }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="muted">Sumber:
                        @if(!empty($e['sumber_url']))
                            <a href="{{ $e['sumber_url'] }}" target="_blank" rel="noopener">{{ $e['sumber'] }}</a>
                        @else
                            {{ $e['sumber'] }}
                        @endif
                        @if(!empty($e['tanggal'])) · ditinjau {{ $e['tanggal'] }}@endif
                    </p>
                    <div class="card-actions">
                        <a class="btn btn-primary" style="flex:1 1 auto" href="{{ $e['rute_maps'] }}" target="_blank" rel="noopener">Rute ke Lokasi</a>
                        <a class="btn btn-outline-dark" style="flex:1 1 auto" href="{{ $e['tautan_profil'] }}">Lihat Profil</a>
                        @if(!empty($e['url_resmi']))
                            <a class="btn btn-outline-dark" style="flex:1 1 auto" href="{{ $e['url_resmi'] }}" target="_blank" rel="noopener" referrerpolicy="no-referrer">Kanal resmi</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endforeach

@if(count($entri) === 0)
    <section class="panel" aria-live="polite">
        <h2>Tidak Ada Titik yang Cocok</h2>
        <p>Tidak ada titik yang cocok dengan pencarian dan filter tersebut. Coba kata kunci yang lebih umum atau tampilkan kembali seluruh titik ekosistem.</p>
        <p><a class="btn btn-primary" href="{{ route('peta.index') }}">Reset Filter dan Tampilkan Semua</a></p>
    </section>
@endif

<section class="panel">
    <h2>Sebelum Berkunjung</h2>
    <p>Tombol rute membuka Google Maps dengan tujuan nama, alamat atau kecamatan, dan wilayah entri persis seperti tercantum pada sumber verifikasinya. Alamat dan jam layanan dapat berubah; untuk keperluan penting, konfirmasikan dahulu melalui kanal resmi lembaga. Untuk UMKM halal, status halal mengikuti sumber yang tercantum pada kartu, dan keberlakuan sertifikatnya dapat diperiksa melalui BPJPH.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="{{ route('jejak.index') }}">Jejak Ponorogo dan Madiun</a>
        <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Direktori UMKM Halal</a>
    </div>
</section>
@endsection
