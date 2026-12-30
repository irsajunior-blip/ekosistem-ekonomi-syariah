@extends('layouts.app')
@section('title', 'Kalkulator Faraid — Ekosistem Ekonomi Syariah')
@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kalkulator Faraid', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Kalkulator Faraid (Waris Islam)</h1>
<p class="lead">Hitung pembagian harta waris untuk ahli waris inti — pasangan, anak, ayah, ibu, dan saudara kandung — setelah biaya pengurusan jenazah, utang, dan wasiat diselesaikan. Setiap bagian disertai kaidah dan dalilnya, dan hasilnya siap disalin untuk dibahas bersama keluarga.</p>

@if($errors->any())
    <div class="alert alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('faraid.hitung') }}" class="panel form">
    @csrf
    <label>Harta peninggalan kotor (Rp)
        <input type="number" name="harta_kotor" step="any" min="1" required value="{{ old('harta_kotor', $input['harta_kotor']) }}">
        <small>Seluruh harta pewaris sebelum dikurangi kewajiban apa pun.</small>
    </label>
    <label>Utang dan kewajiban pewaris (Rp)
        <input type="number" name="utang" step="any" min="0" required value="{{ old('utang', $input['utang']) }}">
        <small>Termasuk biaya pengurusan jenazah yang wajar. Utang dilunasi sebelum waris dibagikan.</small>
    </label>
    <label>Wasiat kepada bukan ahli waris (Rp)
        <input type="number" name="wasiat" step="any" min="0" required value="{{ old('wasiat', $input['wasiat']) }}">
        <small>Maksimal sepertiga harta setelah utang. Isi 0 bila tidak ada wasiat.</small>
    </label>
    <label>Suami yang masih hidup
        <select name="suami">
            <option value="0" @selected(old('suami', $input['suami']) == 0)>Tidak ada</option>
            <option value="1" @selected(old('suami', $input['suami']) == 1)>Ada (pewaris perempuan)</option>
        </select>
    </label>
    <label>Istri yang masih hidup (orang)
        <input type="number" name="istri" step="1" min="0" max="4" required value="{{ old('istri', $input['istri']) }}">
        <small>Isi 0 bila pewaris perempuan atau tidak meninggalkan istri.</small>
    </label>
    <label>Anak laki-laki (orang)
        <input type="number" name="anak_laki" step="1" min="0" max="30" required value="{{ old('anak_laki', $input['anak_laki']) }}">
    </label>
    <label>Anak perempuan (orang)
        <input type="number" name="anak_perempuan" step="1" min="0" max="30" required value="{{ old('anak_perempuan', $input['anak_perempuan']) }}">
    </label>
    <label>Ayah pewaris
        <select name="ayah">
            <option value="0" @selected(old('ayah', $input['ayah']) == 0)>Sudah wafat</option>
            <option value="1" @selected(old('ayah', $input['ayah']) == 1)>Masih hidup</option>
        </select>
    </label>
    <label>Ibu pewaris
        <select name="ibu">
            <option value="0" @selected(old('ibu', $input['ibu']) == 0)>Sudah wafat</option>
            <option value="1" @selected(old('ibu', $input['ibu']) == 1)>Masih hidup</option>
        </select>
    </label>
    <label>Saudara laki-laki kandung (orang)
        <input type="number" name="saudara_laki" step="1" min="0" max="30" required value="{{ old('saudara_laki', $input['saudara_laki']) }}">
    </label>
    <label>Saudara perempuan kandung (orang)
        <input type="number" name="saudara_perempuan" step="1" min="0" max="30" required value="{{ old('saudara_perempuan', $input['saudara_perempuan']) }}">
    </label>
    <button class="btn btn-primary" type="submit">Hitung Pembagian Waris</button>
</form>

@if($hasil)
    <section class="panel result" aria-live="polite">
        <h2>Hasil Pembagian Waris</h2>
        <p>Harta kotor {{ $rp($hasil['harta_kotor']) }} dikurangi utang dan kewajiban {{ $rp($hasil['utang']) }} serta wasiat {{ $rp($hasil['wasiat']) }}, sehingga harta bersih yang dibagikan sebesar <strong>{{ $rp($hasil['bersih']) }}</strong>.</p>
        <div class="fb-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Ahli Waris</th><th>Bagian</th><th>Nominal</th><th>Kaidah</th></tr>
                </thead>
                <tbody>
                    @foreach($hasil['baris'] as $b)
                        <tr>
                            <th>{{ $b['nama'] }}</th>
                            <td>{{ number_format($b['persen'], 2, ',', '.') }}%</td>
                            <td><strong>{{ $rp($b['nominal']) }}</strong>
                                @if($b['jumlah'] > 1 && $b['nominal'] > 0)<br><span class="muted">{{ $rp($b['per_orang']) }} per orang</span>@endif
                            </td>
                            <td>{{ $b['keterangan'] }}</td>
                        </tr>
                    @endforeach
                    @if($hasil['sisa_tak_terbagi'] > 0)
                        <tr>
                            <th>Sisa untuk baitul mal / kemaslahatan</th>
                            <td>{{ number_format($hasil['sisa_tak_terbagi'] / $hasil['bersih'] * 100, 2, ',', '.') }}%</td>
                            <td><strong>{{ $rp($hasil['sisa_tak_terbagi']) }}</strong></td>
                            <td>Tidak ada ahli waris lain yang berhak atas sisa ini menurut kaidah faraid.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @foreach($hasil['catatan'] as $c)
            <p class="muted">{{ $c }}</p>
        @endforeach
        <div class="dalil-list">
            <blockquote class="dalil">QS An-Nisa [4]:11 — Allah mensyariatkan pembagian waris untuk anak, ayah, dan ibu, setelah wasiat ditunaikan dan utang dibayar.</blockquote>
            <blockquote class="dalil">QS An-Nisa [4]:12 — Bagian suami dan istri ditetapkan setengah, seperempat, atau seperdelapan bergantung ada atau tidaknya anak.</blockquote>
            <blockquote class="dalil">QS An-Nisa [4]:176 — Ketentuan kalalah mengatur bagian saudara kandung bila pewaris tidak meninggalkan anak dan ayah.</blockquote>
        </div>
        <div class="fb-copy-box">
            <h3>Ringkasan Siap Salin</h3>
            <textarea class="fb-copy-text" id="teks-faraid" readonly rows="8">{{ $hasil['teks_salin'] }}</textarea>
            <div class="fb-copy-row">
                <button class="btn btn-primary" type="button" data-copy-target="teks-faraid">Salin Ringkasan</button>
                <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
            </div>
        </div>
        <div class="fb-aksi">
            <a class="btn btn-outline-dark" href="{{ route('edukasi.index') }}">Pelajari Materi Edukasi Ekonomi Syariah</a>
        </div>
    </section>
@endif

<section class="panel">
    <h2>Cakupan dan Batasan</h2>
    <p>Kalkulator ini mencakup ahli waris inti: suami, istri, anak laki-laki, anak perempuan, ayah, ibu, serta saudara laki-laki dan perempuan kandung, termasuk kaidah hijab (terhalang), umariyyah, ashabah, 'aul, dan radd menurut mayoritas ulama faraid.</p>
    <p>Kasus yang melibatkan kakek, nenek, cucu, saudara seayah atau seibu, paman, dzawil arham, wasiat wajibah, harta bersama suami-istri yang belum dipisah, atau perbedaan status ahli waris berada di luar cakupan kalkulator ini. Untuk kasus tersebut, konsultasikan kepada ahli faraid, Kantor Urusan Agama, atau Pengadilan Agama agar pembagiannya sah dan tidak menimbulkan sengketa.</p>
    <p class="muted">Rujukan: QS An-Nisa [4]:11-12 dan [4]:176; Kompilasi Hukum Islam Buku II tentang Hukum Kewarisan.</p>
</section>
@endsection
