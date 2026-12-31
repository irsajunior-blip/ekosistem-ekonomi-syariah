@extends('layouts.app')
@section('title', 'Data Terbuka: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Data Terbuka', 'url' => null]], 'kembali' => null])

<section class="panel">
    <h1 class="page-title">Data Terbuka Ekosistem Ekonomi Syariah</h1>
    <p class="lead">Statistik agregat dan daftar publik portal ini dibuka untuk riset, pendidikan, jurnalisme data, dan pengembangan layanan. Seluruh angka dihitung langsung dari data yang sama dengan yang tampil di portal, lengkap dengan sumber dan tanggal tinjaunya, dan dapat diunduh sebagai berkas JSON.</p>

    <div class="fb-stat-grid">
        <div class="fb-stat">
            <b>{{ number_format($data['ringkasan']['total_lembaga'], 0, ',', '.') }}</b>
            <span>Lembaga dalam direktori</span>
        </div>
        <div class="fb-stat">
            <b>{{ number_format($data['ringkasan']['total_umkm_halal'], 0, ',', '.') }}</b>
            <span>UMKM halal Ponorogo dan Madiun</span>
        </div>
        <div class="fb-stat">
            <b>{{ number_format($data['ringkasan']['total_jejak_lokal'], 0, ',', '.') }}</b>
            <span>Entri Jejak Ponorogo dan Madiun</span>
        </div>
        <div class="fb-stat">
            <b>{{ number_format($data['ringkasan']['total_materi_edukasi'], 0, ',', '.') }}</b>
            <span>Materi edukasi berdalil</span>
        </div>
    </div>

    <p>{{ $data['meta']['catatan_privasi'] }}</p>
    <p class="muted">{{ $data['meta']['catatan_penggunaan'] }}</p>

    @if(\Illuminate\Support\Facades\Route::has('data-terbuka.json'))
        <div class="fb-aksi">
            <a class="btn btn-gold" href="{{ route('data-terbuka.json') }}" download>Unduh Data Terbuka (JSON)</a>
            <a class="btn btn-outline-dark" href="{{ route('lembaga.index') }}">Lihat Direktori Lembaga</a>
        </div>
        <p class="muted">Berkas JSON berisi ringkasan yang sama dengan halaman ini, ditambah daftar publik per entri: nama, kategori atau wilayah, tautan resmi, sumber verifikasi, dan tanggal pemeriksaan. Harga emas dan penanggalan di dalamnya mengikuti hari berkas diunduh.</p>
    @endif
</section>

<h2 class="section-title">Lembaga per Kategori</h2>
<p class="lead">{{ $data['lembaga']['sumber'] }} Tanggal tinjau: {{ $data['lembaga']['tanggal_tinjau'] }}.</p>
<section class="panel">
    <div class="fb-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Kategori</th>
                    <th scope="col">Jumlah lembaga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['lembaga']['per_kategori'] as $baris)
                    <tr>
                        <th scope="row">{{ $baris['label'] }}</th>
                        <td>{{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th scope="row">Total</th>
                    <td><strong>{{ number_format($data['lembaga']['total'], 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<h2 class="section-title">UMKM Halal per Wilayah</h2>
<p class="lead">{{ $data['umkm_halal']['sumber'] }}@if($data['umkm_halal']['tanggal_tinjau']) Tanggal tinjau: {{ $data['umkm_halal']['tanggal_tinjau'] }}.@endif</p>
<section class="panel">
    <div class="fb-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Wilayah</th>
                    <th scope="col">Jumlah UMKM</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['umkm_halal']['per_wilayah'] as $baris)
                    <tr>
                        <th scope="row">{{ $baris['label'] }}</th>
                        <td>{{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th scope="row">Total</th>
                    <td><strong>{{ number_format($data['umkm_halal']['total'], 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="muted">{{ $data['umkm_halal']['catatan'] }}</p>
    <div class="fb-aksi">
        <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Lihat Direktori UMKM Halal</a>
    </div>
</section>

<h2 class="section-title">Jejak Ponorogo dan Madiun per Wilayah dan Kategori</h2>
<p class="lead">{{ $data['jejak_lokal']['sumber'] }} Tanggal tinjau: {{ $data['jejak_lokal']['tanggal_tinjau'] }}; pembaruan terakhir: {{ $data['jejak_lokal']['tanggal_pembaruan'] }}.</p>
<section class="panel">
    <div class="fb-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Wilayah</th>
                    <th scope="col">Jumlah entri</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['jejak_lokal']['per_wilayah'] as $baris)
                    <tr>
                        <th scope="row">{{ $baris['label'] }}</th>
                        <td>{{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th scope="row">Total</th>
                    <td><strong>{{ number_format($data['jejak_lokal']['total'], 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="fb-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Kategori</th>
                    <th scope="col">Jumlah entri</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['jejak_lokal']['per_kategori'] as $baris)
                    <tr>
                        <th scope="row">{{ $baris['label'] }}</th>
                        <td>{{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th scope="row">Total</th>
                    <td><strong>{{ number_format($data['jejak_lokal']['total'], 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="muted">{{ $data['jejak_lokal']['catatan'] }}</p>
    <div class="fb-aksi">
        <a class="btn btn-outline-dark" href="{{ route('jejak.index') }}">Lihat Jejak Ponorogo dan Madiun</a>
    </div>
</section>

<h2 class="section-title">Materi Edukasi dan Data Harian</h2>
<section class="panel">
    <div class="fb-table-wrap">
        <table class="table">
            <tbody>
                <tr>
                    <th scope="row">Materi edukasi</th>
                    <td>{{ number_format($data['materi_edukasi']['total'], 0, ',', '.') }} materi. {{ $data['materi_edukasi']['sumber'] }}</td>
                </tr>
                <tr>
                    <th scope="row">Tanggal hari ini</th>
                    <td>{{ $data['harian']['tanggal_masehi'] }} bertepatan {{ $data['harian']['tanggal_hijriah'] }}. {{ $data['harian']['catatan_hijriah'] }}</td>
                </tr>
                <tr>
                    <th scope="row">Harga emas</th>
                    <td>
                        @if($data['harian']['harga_emas_teks'])
                            {{ $data['harian']['harga_emas_teks'] }} per gram, {{ $data['harian']['satuan_harga_emas'] }}, per {{ $data['harian']['tanggal_harga_teks'] ?? '-' }}{{ $data['harian']['harga_adalah_hari_ini'] ? ' (harga terbitan hari ini)' : ' (harga terverifikasi terakhir yang tersedia)' }}.
                        @else
                            Harga emas sedang tidak tersedia dari sumbernya; angka terakhir yang terverifikasi akan tampil kembali begitu pembaruan pagi berikutnya berhasil.
                        @endif
                    </td>
                </tr>
                <tr>
                    <th scope="row">Sumber harga emas</th>
                    <td><a href="{{ $data['harian']['sumber_harga_emas_url'] }}" target="_blank" rel="noopener">{{ $data['harian']['sumber_harga_emas'] }}</a>@if($data['harian']['diperbarui_teks']) · diperbarui {{ $data['harian']['diperbarui_teks'] }}@endif</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="fb-aksi">
        <a class="btn btn-outline-dark" href="{{ route('edukasi.index') }}">Lihat Materi Edukasi</a>
        <a class="btn btn-outline-dark" href="{{ route('radar.index') }}">Lihat Radar Syariah Harian</a>
    </div>
</section>

<section class="panel">
    <h2>Tentang Dataset Ini</h2>
    <p>Dataset disusun dari data publik yang memang sudah tampil di portal ini dan dihitung ulang setiap kali halaman dibuka atau berkas diunduh, sehingga ringkasan dan unduhan tidak pernah berbeda angka. Bila menemukan data yang perlu diperbarui, sampaikan melalui halaman kerja sama agar dapat ditinjau terhadap sumber resminya.</p>
    <div class="fb-aksi">
        <a class="btn btn-outline-dark" href="{{ route('kerja-sama.index') }}">Sampaikan Koreksi Data</a>
        @if(\Illuminate\Support\Facades\Route::has('revolusi.index'))
            <a class="btn btn-outline-dark" href="{{ route('revolusi.index') }}">Lihat Sembilan Ide Revolusi</a>
        @endif
    </div>
</section>
@endsection
