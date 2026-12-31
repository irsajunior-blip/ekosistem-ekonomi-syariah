@extends('layouts.app')
@section('title', 'UMKM Naik Kelas: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'UMKM Naik Kelas', 'url' => null]], 'kembali' => null])
<h1 class="page-title">UMKM Naik Kelas</h1>
<p class="lead">{{ $total }} UMKM halal Ponorogo dan Madiun yang sudah terverifikasi dari sumber publik resmi, beserta langkah pendampingan umum untuk tahap berikutnya: menjaga standar halal, merapikan label dan pencatatan, sampai siap mengakses pembiayaan syariah.</p>

<div class="fb-aksi">
    <a class="btn btn-primary" href="{{ route('kerja-sama.index') }}">Ajukan Pendampingan</a>
    <a class="btn btn-outline-dark" href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal UMKM</a>
    <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Direktori UMKM Halal</a>
</div>

<h2 class="section-title">Kebutuhan Pendampingan yang Umum</h2>
<p class="muted">Daftar berikut adalah kebutuhan yang lazim dihadapi UMKM setelah produknya bersertifikat halal. Kebutuhan tiap usaha berbeda, sehingga pendampingan dibicarakan per pengajuan sesuai kondisi usaha Anda.</p>
<section class="grid">
    @foreach($kebutuhan as $kb)
        <article class="card">
            <h3>{{ $kb['judul'] }}</h3>
            <p>{{ $kb['isi'] }}</p>
        </article>
    @endforeach
</section>

@foreach($kelompok as $k)
    <h2 class="section-title">UMKM Terverifikasi di {{ $k['wilayah'] }}</h2>
    <p class="muted">Menampilkan {{ count($k['entri']) }} entri. Status sertifikasi ditulis persis mengikuti sumber verifikasinya.</p>
    <section class="grid">
        @foreach($k['entri'] as $e)
            <article class="card fb-jejak-kartu">
                <div class="fb-jejak-badge-row">
                    <span class="badge">{{ $e['wilayah'] }}</span>
                    @if(!empty($e['kecamatan']))<span class="badge">{{ $e['kecamatan'] }}</span>@endif
                </div>
                <h3>{{ $e['nama'] }}</h3>
                <p>{{ $e['produk'] }}</p>
                <p><strong>Status sertifikasi:</strong> {{ $e['status_halal'] }}</p>
                <p class="muted">Sumber verifikasi: <a href="{{ $e['sumber_url'] }}" target="_blank" rel="noopener">{{ $e['sumber_nama'] }}</a>@if(!empty($e['dicek'])) · dicek {{ $e['dicek'] }}@endif</p>
            </article>
        @endforeach
    </section>
@endforeach

<section class="panel">
    <h2>Usaha Anda Ingin Didampingi Naik Kelas?</h2>
    <p>Ceritakan kondisi usaha Anda melalui halaman Kerja Sama: produk, wilayah, status sertifikasi halal, dan kebutuhan pendampingan yang paling mendesak. Kami meninjau setiap pengajuan dan membicarakan bentuk pendampingannya bersama Anda, tanpa paket harga yang dipaksakan di awal.</p>
    <p>Belum bersertifikat halal? Mulai dari <a href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal UMKM</a>, lalu ajukan pendampingan setelah prosesnya berjalan.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="{{ route('kerja-sama.index') }}">Ajukan Pendampingan Lewat Kerja Sama</a>
        <a class="btn btn-outline-dark" href="https://bpjph.halal.go.id" target="_blank" rel="noopener">Cek Produk Halal di BPJPH</a>
    </div>
    <p class="muted">Status sertifikasi setiap entri mengikuti sumber verifikasi yang tercantum dan dapat berubah; pemeriksaan akhir dilakukan melalui kanal resmi BPJPH.</p>
</section>
@endsection
