@extends('layouts.app')
@section('title', 'UMKM Halal Ponorogo–Madiun — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Direktori UMKM Halal', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Direktori UMKM Halal Ponorogo–Madiun</h1>
<p class="lead">UMKM dan produk halal dari Kabupaten Ponorogo, Kota Madiun, dan Kabupaten Madiun, daerah akar ekosistem ini yang terbuka untuk semua dan berjangkauan global, yang terverifikasi dari sumber publik resmi. Setiap entri mencantumkan status halal dan sumber verifikasinya, agar konsumen dapat memeriksa kembali ke sumbernya.</p>

<div class="fb-aksi">
    <a class="btn btn-primary" href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal UMKM</a>
    <a class="btn btn-outline-dark" href="https://bpjph.halal.go.id" target="_blank" rel="noopener">Cek Produk Halal di BPJPH</a>
</div>

<form method="get" action="{{ route('umkm-halal.index') }}" class="panel form">
    <label>Cari UMKM atau produk
        <input type="search" name="q" value="{{ $cari }}" placeholder="Misalnya: sate, dawet, sambal, kopi">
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
        <button class="btn btn-primary" type="submit">Tampilkan</button>
        <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Atur Ulang Filter</a>
    </div>
</form>

<p class="muted" aria-live="polite">Menampilkan {{ count($entri) }} dari {{ $total }} entri terverifikasi{{ ($cari !== '' || $wilayah !== '') ? ' untuk filter yang dipilih' : '' }}.</p>

@if(count($entri) > 0)
<section class="grid">
    @foreach($entri as $e)
        <article class="card fb-jejak-kartu">
            <div class="fb-jejak-badge-row">
                <span class="badge">{{ $e['wilayah'] }}</span>
                @if(!empty($e['kecamatan']))<span class="badge">{{ $e['kecamatan'] }}</span>@endif
            </div>
            <h3>{{ $e['nama'] }}</h3>
            <p>{{ $e['produk'] }}</p>
            <p><strong>Status halal:</strong> {{ $e['status_halal'] }}</p>
            <p class="muted">Sumber verifikasi: <a href="{{ $e['sumber_url'] }}" target="_blank" rel="noopener">{{ $e['sumber_nama'] }}</a>@if(!empty($e['dicek'])) · dicek {{ $e['dicek'] }}@endif</p>
        </article>
    @endforeach
</section>
@else
<section class="panel" aria-live="polite">
    <h2>Belum Ada Entri yang Cocok</h2>
    <p>Tidak ada entri terverifikasi yang cocok dengan pencarian Anda. Coba kata kunci atau wilayah lain, tampilkan kembali seluruh direktori, atau periksa langsung status halal produk di BPJPH.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="{{ route('umkm-halal.index') }}">Reset Filter dan Tampilkan Semua</a>
        <a class="btn btn-outline-dark" href="https://bpjph.halal.go.id" target="_blank" rel="noopener">Cek Produk Halal di BPJPH</a>
    </div>
</section>
@endif

<section class="panel">
    <h2>UMKM Anda Ingin Masuk Direktori?</h2>
    <p>Direktori ini memuat UMKM lokal yang status halalnya dapat diverifikasi dari sumber publik resmi. Agar usaha Anda dapat dimuat, siapkan:</p>
    <ul class="layanan">
        <li>Sertifikat halal BPJPH yang masih berlaku, atau bukti fasilitasi sertifikasi halal dari pemerintah daerah, kampus, atau lembaga pendamping.</li>
        <li>Nama usaha, produk unggulan, dan wilayah usaha di Ponorogo atau Madiun.</li>
        <li>Tautan publik resmi yang memuat nama usaha dan status halalnya, misalnya pengumuman BPJPH, pemerintah daerah, Kemenag, atau kampus pendamping.</li>
    </ul>
    <p>Belum bersertifikat halal? Mulai dari <a href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal UMKM</a>: jalur self declare untuk produk sederhana, gratis melalui fasilitasi SEHATI bila kuota tersedia.</p>
    <p class="muted">Status halal setiap entri mengikuti sumber verifikasi yang tercantum dan dapat berubah; pemeriksaan akhir dilakukan melalui kanal resmi BPJPH.</p>
</section>
@endsection
