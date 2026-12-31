@extends('layouts.app')
@section('title', 'Lencana Terverifikasi dan Skor Kepercayaan — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Skor Kepercayaan', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Lencana Terverifikasi dan Skor Kepercayaan</h1>
<p class="lead">Setiap lembaga dan UMKM halal di situs ini kami susun dari sumber yang dapat diperiksa kembali. Halaman ini membuka cara kami menilai kelengkapan bukti verifikasinya, agar Anda tidak perlu percaya begitu saja: sumbernya tercantum, tautannya dapat dibuka, tanggal tinjaunya jelas, dan layanannya terinci.</p>

<div class="fb-stat-grid">
    <div class="fb-stat">
        <b>{{ $total }}</b>
        <span>entri dinilai: {{ $jumlahLembaga }} lembaga dan {{ $jumlahUmkm }} UMKM halal lokal</span>
    </div>
    <div class="fb-stat">
        <b>{{ number_format($rataSkor, 1, ',', '.') }} dari 100</b>
        <span>rata-rata kelengkapan bukti verifikasi seluruh entri</span>
    </div>
    <div class="fb-stat">
        <b>{{ $jumlahLengkap }}</b>
        <span>entri berstatus Terverifikasi Lengkap (skor 90 sampai 100)</span>
    </div>
</div>

<section class="panel">
    <h2>Cara Membaca Skor Ini</h2>
    <p>Skor kepercayaan mengukur <strong>kelengkapan bukti verifikasi yang tercantum pada data kami</strong>, dengan rubrik yang sama untuk semua entri:</p>
    <ul class="layanan">
        <li><strong>Sumber verifikasi tercantum: 30 poin.</strong> Nama sumber resmi atau publikasi yang menjadi dasar data.</li>
        <li><strong>Tautan yang dapat dibuka: 25 poin.</strong> Kanal resmi lembaga, atau tautan sumber verifikasi untuk UMKM halal.</li>
        <li><strong>Tanggal tinjau tercantum: 20 poin.</strong> Kapan data terakhir kami periksa.</li>
        <li><strong>Kelengkapan layanan atau keterangan: 25 poin.</strong> Untuk lembaga, 5 poin per layanan yang tercantum, maksimal 5 layanan. Untuk UMKM halal, dari keterangan produk, status halal menurut sumber, dan lokasi rinci.</li>
    </ul>
    <p>Lencananya mengikuti skor: <strong>Terverifikasi Lengkap</strong> untuk skor 90 sampai 100, <strong>Terverifikasi</strong> untuk 75 sampai 89, <strong>Terverifikasi Sebagian</strong> untuk 60 sampai 74, dan <strong>Perlu Dilengkapi</strong> untuk skor di bawah 60.</p>
    <p class="muted">Skor ini bukan rating kualitas, bukan penilaian kesyariahan, dan bukan jaminan status halal. Entri berskor tinggi berarti bukti verifikasinya lengkap dan mudah Anda periksa sendiri; keputusan akhir tetap mengikuti kanal resmi lembaga dan, untuk sertifikat halal, BPJPH.</p>
</section>

<form method="get" action="{{ route('kepercayaan.index') }}" class="panel filter-bar">
    <label>Cari nama atau keterangan
        <input type="search" name="q" value="{{ $q }}" placeholder="mis. BSI, zakat, sate, halal">
    </label>
    <label>Kategori
        <select name="kategori">
            <option value="">Semua kategori ({{ $total }})</option>
            @foreach($kategoriList as $key => $label)
                <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }} ({{ $jumlahKategori[$key] ?? 0 }})</option>
            @endforeach
        </select>
    </label>
    <div class="fb-jejak-filter-aksi">
        <button class="btn btn-primary" type="submit">Terapkan Filter</button>
        @if($adaFilter)
            <a class="btn btn-outline-dark" href="{{ route('kepercayaan.index') }}">Reset</a>
        @endif
    </div>
</form>

<p class="muted" aria-live="polite">Menampilkan {{ count($entri) }} dari {{ $total }} entri{{ $adaFilter ? ' untuk filter yang dipilih' : '' }}, diurutkan dari skor tertinggi.</p>

@if(count($entri) > 0)
<section class="grid">
    @foreach($entri as $e)
        <article class="card fb-jejak-kartu">
            <div class="fb-jejak-badge-row">
                <span class="badge">{{ $e['lencana'] }}</span>
                <span class="badge">{{ $e['kategori_label'] }}</span>
            </div>
            <h3>{{ $e['nama'] }}</h3>
            <p class="muted">{{ $e['jenis'] }}</p>
            <p>{{ $e['keterangan'] }}</p>
            <p><strong>Skor kepercayaan: {{ $e['skor'] }} dari 100</strong></p>
            <div class="fb-bar" role="img" aria-label="Skor kepercayaan {{ $e['skor'] }} dari 100">
                <span style="width: {{ $e['skor'] }}%"></span>
            </div>
            <ul class="layanan">
                @foreach($e['rincian'] as $label => $r)
                    <li>{{ $label }}: {{ $r['poin'] }} dari {{ $r['maks'] }} poin</li>
                @endforeach
            </ul>
            <p class="muted">Sumber verifikasi:
                @if(!empty($e['sumber_url']))
                    <a href="{{ $e['sumber_url'] }}" target="_blank" rel="noopener">{{ $e['sumber'] }}</a>
                @else
                    {{ $e['sumber'] }}
                @endif
                @if(!empty($e['tanggal'])) · ditinjau {{ $e['tanggal'] }}@endif
            </p>
            <div class="card-actions">
                <a class="btn btn-primary" style="flex:1 1 auto" href="{{ $e['tautan_profil'] }}">{{ $e['label_profil'] }}</a>
                @if(!empty($e['url_resmi']))
                    <a class="btn btn-outline-dark" style="flex:1 1 auto" href="{{ $e['url_resmi'] }}" target="_blank" rel="noopener" referrerpolicy="no-referrer">Kanal resmi</a>
                @endif
            </div>
        </article>
    @endforeach
</section>
@else
<section class="panel" aria-live="polite">
    <h2>Tidak Ada Entri yang Cocok</h2>
    <p>Tidak ada entri yang cocok dengan kata kunci atau kategori tersebut. Coba kata kunci yang lebih umum, misalnya nama singkatan lembaga atau nama produk, atau tampilkan kembali seluruh entri.</p>
    <p><a class="btn btn-primary" href="{{ route('kepercayaan.index') }}">Reset Filter dan Tampilkan Semua</a></p>
</section>
@endif

<section class="panel">
    <h2>Menemukan Data yang Perlu Diperbarui?</h2>
    <p>Alamat, layanan, dan status dapat berubah setelah tanggal tinjau yang tercantum. Bila Anda menemukan keterangan yang sudah tidak sesuai, periksa dahulu melalui kanal resmi lembaga atau sumber verifikasi pada kartu entri tersebut, dan jadikan kanal resmi itu sebagai acuan terakhir sebelum bertransaksi atau berkunjung.</p>
</section>
@endsection
