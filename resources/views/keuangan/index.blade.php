@extends('layouts.app')
@section('title', 'Keuangan Syariah — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Keuangan Syariah', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Keuangan Syariah</h1>
<p class="lead">Perbankan, BMT dan koperasi, gadai, fintech, asuransi, serta pasar modal syariah berizin di Indonesia. Ketentuan produk terbaru tersedia di kanal resmi masing-masing lembaga.</p>
<h2 class="section-title">Lembaga Keuangan Syariah</h2>
<section class="grid">
    @foreach($lembaga as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => $kategoriList])
    @endforeach
</section>

<h2 class="section-title">Simulasi Angsuran Murabahah</h2>
<p class="lead">Murabahah adalah jual beli dengan harga pokok dan margin dinyatakan terbuka, sesuai Fatwa DSN-MUI No. 04/DSN-MUI/IV/2000.</p>
@if($errors->any())
    <div class="alert alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ route('keuangan.murabahah') }}" class="panel form">
    @csrf
    <label>Harga pokok barang (Rp)<input type="number" name="harga_pokok" step="any" min="1" required value="{{ $input['harga_pokok'] ?? 10000000 }}"></label>
    <label>Margin keuntungan (%)<input type="number" name="margin_persen" step="any" min="0" max="100" required value="{{ $input['margin_persen'] ?? 12 }}"></label>
    <label>Uang muka (Rp)<input type="number" name="uang_muka" step="any" min="0" value="{{ $input['uang_muka'] ?? 0 }}"></label>
    <label>Tenor (bulan)<input type="number" name="tenor_bulan" min="1" max="360" required value="{{ $input['tenor_bulan'] ?? 12 }}"></label>
    <button class="btn btn-primary" type="submit">Simulasikan</button>
</form>
@if($simulasi)
    <section class="panel result">
        <h2>Hasil Simulasi Murabahah</h2>
        <div class="fb-table-wrap">
        <table class="table">
            <tr><th>Harga pokok</th><td>Rp {{ number_format($simulasi['pokok'], 0, ',', '.') }}</td></tr>
            <tr><th>Margin keuntungan</th><td>Rp {{ number_format($simulasi['margin'], 0, ',', '.') }}</td></tr>
            <tr><th>Harga jual (pokok + margin)</th><td>Rp {{ number_format($simulasi['hargaJual'], 0, ',', '.') }}</td></tr>
            <tr><th>Uang muka</th><td>Rp {{ number_format($simulasi['uangMuka'], 0, ',', '.') }}</td></tr>
            <tr><th>Sisa yang diangsur</th><td>Rp {{ number_format($simulasi['sisa'], 0, ',', '.') }}</td></tr>
            <tr><th>Angsuran per bulan ({{ $simulasi['tenor'] }} bulan, tetap)</th><td><strong>Rp {{ number_format($simulasi['angsuran'], 0, ',', '.') }}</strong></td></tr>
        </table>
        </div>
        <p class="muted">Dalam murabahah, harga jual dan angsuran ditetapkan tetap sejak akad dan tidak mengikuti perubahan suku bunga. Hasil perhitungan bersifat estimasi; ketentuan akhir mengikuti penawaran lembaga pembiayaan.</p>
        <div class="fb-aksi">
            <a class="btn btn-outline-dark" href="{{ route('simulasi.index') }}">Bandingkan di Simulasi Akad</a>
        </div>
    </section>
@endif
@endsection
