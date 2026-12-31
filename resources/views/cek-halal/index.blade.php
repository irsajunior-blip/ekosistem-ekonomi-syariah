@extends('layouts.app')
@section('title', 'Cek Halal UMKM Ponorogo dan Madiun: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Cek Halal', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Cek Halal</h1>
<p class="lead">Cari nama usaha atau produk pada {{ $total }} UMKM halal Ponorogo dan Madiun yang sudah kami verifikasi dari sumber publik resmi. Status halal yang tampil ditulis persis mengikuti sumbernya, lengkap dengan tautan dan tanggal cek, agar dapat Anda periksa kembali.</p>

<form method="get" action="{{ route('cek-halal.index') }}" class="panel filter-bar">
    <label>Nama usaha atau produk
        <input type="search" name="q" value="{{ $q }}" placeholder="mis. sate, dawet, sambal pecel, roti">
    </label>
    <label>Wilayah
        <select name="wilayah">
            <option value="">Semua wilayah</option>
            @foreach($wilayahList as $w)
                <option value="{{ $w }}" @selected($wilayah === $w)>{{ $w }}</option>
            @endforeach
        </select>
    </label>
    <div class="fb-jejak-filter-aksi">
        <button class="btn btn-primary" type="submit">Cari</button>
        @if($dicari)
            <a class="btn btn-outline-dark" href="{{ route('cek-halal.index') }}">Atur Ulang</a>
        @endif
    </div>
</form>

@if(!$dicari)
<section class="panel">
    <h2>Mulai dari Kata Kunci Sederhana</h2>
    <p>Ketik nama usaha atau jenis produknya, misalnya:</p>
    <div class="fb-chip-grid">
        @foreach($contoh as $c)
            <a class="fb-chip" href="{{ route('cek-halal.index', ['q' => $c]) }}">{{ $c }}</a>
        @endforeach
    </div>
    <p class="muted">Pencarian ini hanya menelusuri data lokal Ponorogo dan Madiun di situs ini. Untuk memeriksa sertifikat halal produk dari mana pun di Indonesia, gunakan kanal resmi BPJPH di bawah ini.</p>
</section>
@elseif(count($hasil) > 0)
<p class="muted" aria-live="polite">Ditemukan {{ count($hasil) }} entri pada data lokal{{ $q !== '' ? ' untuk pencarian “' . $q . '”' : '' }}{{ $wilayah !== '' ? ' di ' . $wilayah : '' }}.</p>
<section class="grid">
    @foreach($hasil as $e)
        <article class="card fb-jejak-kartu">
            <div class="fb-jejak-badge-row">
                <span class="badge">{{ $e['wilayah'] }}</span>
                @if(!empty($e['kecamatan']))<span class="badge">{{ $e['kecamatan'] }}</span>@endif
            </div>
            <h3>{{ $e['nama'] }}</h3>
            <p>{{ $e['produk'] }}</p>
            <p><strong>Status halal menurut sumber:</strong> {{ $e['status_halal'] }}</p>
            <p class="muted">Sumber verifikasi: <a href="{{ $e['sumber_url'] }}" target="_blank" rel="noopener">{{ $e['sumber_nama'] }}</a>@if(!empty($e['dicek'])) · dicek {{ $e['dicek'] }}@endif</p>
            <p class="muted">Keberlakuan sertifikat saat ini perlu dipastikan melalui kanal resmi BPJPH sebelum dijadikan jaminan.</p>
        </article>
    @endforeach
</section>
@else
<section class="panel" aria-live="polite">
    <h2>Belum Ditemukan pada Data Lokal</h2>
    <p>{{ $q !== '' ? 'Pencarian “' . $q . '” belum' : 'Filter wilayah tersebut belum' }} menemukan entri pada data lokal Ponorogo dan Madiun di situs ini. Hasil kosong di sini <strong>bukan</strong> berarti produknya tidak halal; data lokal kami terbatas pada UMKM yang statusnya dapat diverifikasi dari sumber publik resmi. Periksa status sertifikatnya langsung melalui kanal resmi BPJPH, atau jelajahi direktori UMKM halal kami.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="https://bpjph.halal.go.id/" target="_blank" rel="noopener">Cek Sertifikat di BPJPH</a>
        <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Direktori UMKM Halal</a>
    </div>
</section>
@endif

<section class="panel">
    <h2>Pemeriksaan Resmi Sertifikat Halal</h2>
    <p>Untuk memastikan sebuah produk benar-benar bersertifikat halal dan sertifikatnya masih berlaku, periksa melalui Badan Penyelenggara Jaminan Produk Halal (BPJPH). Siapkan nama produk, nama pelaku usaha, dan nomor sertifikat halal bila tercantum pada kemasan.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="https://bpjph.halal.go.id/" target="_blank" rel="noopener">Buka Situs Resmi BPJPH</a>
        <a class="btn btn-outline-dark" href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal UMKM</a>
        <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Direktori UMKM Halal</a>
    </div>
    <p class="muted">Halaman ini membantu menemukan data lokal yang sudah terverifikasi beserta sumbernya; ia tidak menerbitkan, mengubah, atau menjamin status halal produk mana pun.</p>
</section>
@endsection
