@extends('layouts.app')
@section('title', 'Jejak Ponorogo–Madiun — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Jejak Ponorogo–Madiun', 'url' => null]], 'kembali' => null])
<section class="panel">
    <h1 class="page-title">Ekosistem Syariah yang Hidup di Sekitar Kita</h1>
    <p class="lead">{{ $total }} lembaga dan titik ekonomi syariah di Kabupaten Ponorogo, Kota Madiun, dan Kabupaten Madiun, daerah akar dan titik tumbuh ekosistem ini yang terbuka untuk semua dan berjangkauan global, bukan batas cakupan layanannya: perbankan syariah, BMT dan koperasi, zakat dan wakaf, kampung halal, pesantren, perguruan tinggi, dan masjid — lengkap dengan alamat dan layanan, disusun dari publikasi resmi, dengan penambahan entri terakhir ditinjau {{ $tanggalAkses }}. Ketuk nama lembaga untuk membuka profil lengkapnya.</p>
</section>

<form method="get" action="{{ route('jejak.index') }}" class="panel filter-bar">
        <label>Cari
            <input type="search" name="q" value="{{ $q }}" placeholder="mis. BMT, BSI, Lazismu, Gontor">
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
                <a class="btn btn-outline-dark" href="{{ route('jejak.index') }}">Reset</a>
            @endif
        </div>
</form>
<div class="fb-jejak-hasil">
    <p class="muted">Menampilkan <strong>{{ $entri->count() }}</strong> dari {{ $total }} entri{{ $adaFilter ? ' untuk filter yang dipilih' : '' }}.</p>
    @if($adaFilter)
        <a class="btn btn-outline-dark" href="{{ route('jejak.index') }}">Tampilkan Semua Entri</a>
    @endif
</div>

@foreach($wilayahList as $wk => $wv)
    @php($grup = $entri->where('wilayah', $wk))
    @if($grup->count())
        <h2 class="section-title">{{ $wv }} <span class="muted">({{ $grup->count() }})</span></h2>
        <section class="grid">
            @foreach($grup as $e)
                <article class="card fb-jejak-kartu">
                    <p class="badge">{{ $kategoriList[$e['kategori']] ?? $e['kategori'] }}</p>
                    <h3><a href="{{ route('jejak.show', $e['slug']) }}">{{ $e['nama'] }}</a></h3>
                    <p class="muted">{{ $e['alamat'] }}</p>
                    <p>{{ $e['peran'] }}</p>
                    @if(!empty($e['layanan']))
                        <ul>
                            @foreach($e['layanan'] as $layanan)
                                <li>{{ $layanan }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="muted">Sumber: {{ $e['sumber'] }} · ditinjau {{ $e['diperiksa'] }}</p>
                    <div class="card-actions">
                        <a class="btn btn-primary" style="flex:1 1 auto" href="{{ route('jejak.show', $e['slug']) }}">Lihat profil</a>
                        @if(!empty($e['url']))
                            <a class="btn btn-outline-dark" style="flex:1 1 auto" href="{{ $e['url'] }}" target="_blank" rel="noopener" referrerpolicy="no-referrer">Kanal resmi</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endforeach

@if($entri->count() === 0)
    <section class="panel" aria-live="polite">
        <h2>Tidak Ada Entri yang Cocok</h2>
        <p>Tidak ada entri yang cocok dengan pencarian dan filter tersebut. Coba kata kunci yang lebih umum atau tampilkan kembali seluruh entri.</p>
        <p><a class="btn btn-primary" href="{{ route('jejak.index') }}">Reset filter dan tampilkan semua</a></p>
    </section>
@endif

<section class="panel">
    <h2>Catatan Data Lokal</h2>
    <p>Alamat dan layanan disusun dari publikasi resmi lembaga, pemerintah daerah, dan riset kampus setempat, dengan sumber tercantum pada setiap entri. Jam layanan dan alamat dapat berubah; konfirmasikan melalui kanal resmi lembaga sebelum berkunjung.</p>
</section>
@endsection
