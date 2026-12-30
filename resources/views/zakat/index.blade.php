@extends('layouts.app')
@section('title', 'Kalkulator Zakat — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kalkulator Zakat', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Kalkulator Zakat</h1>
<p class="lead">Nisab zakat mal setara <strong>85 gram emas</strong>, kadar zakat <strong>2,5%</strong>. Harga emas per gram dapat diubah sesuai harga yang Anda yakini.</p>

@if($errors->any())
    <div class="alert alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('zakat.hitung') }}" class="panel form">
    @csrf
    <label>Jenis zakat
        <select name="jenis" required>
            <option value="mal" @selected(($input['jenis'] ?? '') === 'mal')>Zakat Mal (harta)</option>
            <option value="penghasilan" @selected(($input['jenis'] ?? '') === 'penghasilan')>Zakat Penghasilan / Profesi</option>
            <option value="perdagangan" @selected(($input['jenis'] ?? '') === 'perdagangan')>Zakat Perdagangan</option>
        </select>
    </label>
    <label>Harga emas per gram (Rp)
        <input type="number" name="harga_emas" step="any" min="1" required value="{{ $input['harga_emas'] ?? \App\Data\Harian::hargaEmas() ?? '' }}">
        <small>Nilai awal {{ \App\Data\Harian::hargaEmasTeks() }}/gram: harga dasar emas batangan Antam 1 gram per {{ \App\Data\Harian::tanggalHargaTeks() }} dari <a href="{{ \App\Data\Harian::sumberEmas()['url'] }}" target="_blank" rel="noopener">Logam Mulia</a> dan diperbarui otomatis setiap pagi. Silakan ubah bila memakai acuan harga lain.</small>
    </label>

    <fieldset><legend>Zakat Mal</legend>
        <label>Total harta (Rp)<input type="number" name="harta" step="any" min="0" value="{{ $input['harta'] ?? '' }}"></label>
        <label>Utang jatuh tempo (Rp)<input type="number" name="utang" step="any" min="0" value="{{ $input['utang'] ?? '' }}"></label>
    </fieldset>

    <fieldset><legend>Zakat Penghasilan</legend>
        <label>Penghasilan bulanan (Rp)<input type="number" name="penghasilan_bulanan" step="any" min="0" value="{{ $input['penghasilan_bulanan'] ?? '' }}"></label>
    </fieldset>

    <fieldset><legend>Zakat Perdagangan</legend>
        <label>Modal usaha (Rp)<input type="number" name="modal" step="any" min="0" value="{{ $input['modal'] ?? '' }}"></label>
        <label>Keuntungan (Rp)<input type="number" name="keuntungan" step="any" min="0" value="{{ $input['keuntungan'] ?? '' }}"></label>
        <label>Piutang lancar (Rp)<input type="number" name="piutang" step="any" min="0" value="{{ $input['piutang'] ?? '' }}"></label>
        <small>Utang usaha diisi pada kolom utang di bagian Zakat Mal di atas.</small>
    </fieldset>

    <button class="btn btn-primary" type="submit">Hitung Zakat</button>
</form>

@if($hasil)
    <section class="panel result">
        <h2>Hasil Perhitungan</h2>
        <p>{{ $hasil['keterangan'] }}</p>
        <div class="fb-table-wrap">
        <table class="table">
            <tr><th>Nisab</th><td>Rp {{ number_format($hasil['nisab'], 0, ',', '.') }}</td></tr>
            <tr><th>Harta / dasar perhitungan</th><td>Rp {{ number_format($hasil['dasar'], 0, ',', '.') }}</td></tr>
            <tr><th>Status</th><td>{{ $hasil['wajib'] ? 'Mencapai nisab — wajib zakat' : 'Belum mencapai nisab — belum wajib zakat' }}</td></tr>
            <tr><th>Zakat yang dikeluarkan (2,5%)</th><td><strong>Rp {{ number_format($hasil['zakat'], 0, ',', '.') }}</strong></td></tr>
        </table>
        </div>
        <p class="muted">Hasil perhitungan ini bersifat estimasi. Untuk kepastian kewajiban zakat, konsultasikan dengan amil zakat atau ulama setempat.</p>
        <div class="fb-aksi">
            <a class="btn btn-primary" href="{{ route('ziswaf.index') }}">Lihat Lembaga Pengelola ZISWAF</a>
            <a class="btn btn-outline-dark" href="{{ route('kalender.index') }}">Pengingat Haul Zakat</a>
        </div>
    </section>
@endif
@endsection
