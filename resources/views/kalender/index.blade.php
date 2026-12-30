@extends('layouts.app')
@section('title', 'Kalender dan Pengingat Syariah — Ekosistem Ekonomi Syariah')
@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kalender Syariah', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Kalender dan Pengingat Syariah</h1>
<p class="lead">Tanggal Hijriah hari ini, hitung mundur Ramadan dan hari raya, hari-hari penting Islam, serta pengingat haul zakat berdasarkan nisab terkini — semuanya untuk perencanaan ibadah dan keuangan syariah Anda.</p>

<section class="panel">
    <h2>Hari Ini</h2>
    <div class="fb-stat-grid">
        <div class="fb-stat"><b>{{ $hijriahTeks }}</b><span>Tanggal Hijriah (hisab tabular)</span></div>
        <div class="fb-stat"><b>{{ $hariIniTeks }}</b><span>Tanggal Masehi</span></div>
        @if($nisab)
            <div class="fb-stat"><b>{{ $rp($nisab) }}</b><span>Nisab zakat mal, 85 gram emas Antam {{ $rp($hargaEmas) }}/gram (harga per {{ \App\Data\Harian::tanggalHargaSingkat() ?? '—' }})</span></div>
        @endif
    </div>
    <h3>Hitung Mundur</h3>
    <div class="fb-stat-grid">
        @foreach($hitungMundur as $h)
            <div class="fb-stat">
                <b>{{ $h['hari_lagi'] === 0 ? 'Hari ini' : $h['hari_lagi'] . ' hari lagi' }}</b>
                <span>{{ $h['nama'] }} · {{ $h['hijriah'] }} · perkiraan {{ $h['masehi'] }}</span>
            </div>
        @endforeach
    </div>
    <p class="muted">Penanggalan Hijriah di halaman ini memakai perhitungan kalender tabular (hisab). Awal Ramadan, Syawal, dan Zulhijah resmi ditetapkan pemerintah melalui sidang isbat Kementerian Agama, sehingga tanggal perkiraan dapat bergeser satu hari dari penetapan resmi.</p>
</section>

<h2 class="section-title">Hari-Hari Penting Islam Berikutnya</h2>
<section class="grid">
    @foreach($hariPenting as $h)
        <article class="card">
            <h3>{{ $h['nama'] }}</h3>
            <p>{{ $h['keterangan'] }}</p>
            <p class="badge">{{ $h['hijriah'] }} · {{ $h['hari_lagi'] === 0 ? 'hari ini' : $h['hari_lagi'] . ' hari lagi' }}</p>
            <p class="muted">Perkiraan Masehi: {{ $h['masehi'] }} (hisab tabular, penetapan resmi mengikuti pemerintah).</p>
        </article>
    @endforeach
</section>

<h2 class="section-title" id="haul">Pengingat Haul Zakat</h2>
<p class="lead">Haul adalah genap satu tahun Hijriah kepemilikan harta yang mencapai nisab. Masukkan tanggal harta Anda pertama kali mencapai nisab dan nilai harta saat ini; portal menghitung tanggal jatuh tempo haul dan zakatnya berdasarkan nisab terkini.</p>

@if($errors->any())
    <div class="alert alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('kalender.haul') }}#haul" class="panel form">
    @csrf
    <label>Tanggal mulai haul
        <input type="date" name="tanggal_mulai_haul" required value="{{ old('tanggal_mulai_haul', $inputHaul['tanggal_mulai_haul']) }}">
        <small>Tanggal harta pertama kali mencapai nisab.</small>
    </label>
    <label>Nilai harta saat ini (Rp)
        <input type="number" name="harta_haul" step="any" min="0" required value="{{ old('harta_haul', $inputHaul['harta_haul']) }}">
        <small>Uang tunai, tabungan, emas, dan harta zakat mal lain yang Anda miliki saat ini.</small>
    </label>
    <button class="btn btn-primary" type="submit">Hitung Jatuh Tempo Haul</button>
</form>

@if($hasilHaul)
    <section class="panel result" aria-live="polite">
        <h2>Jatuh Tempo Haul Anda</h2>
        <p>Haul dimulai <strong>{{ $hasilHaul['mulai_teks'] }}</strong> ({{ $hasilHaul['mulai_hijriah'] }}) dan jatuh tempo pada <strong>{{ $hasilHaul['jatuh_tempo_teks'] }}</strong> ({{ $hasilHaul['jatuh_tempo_hijriah'] }})
            @if($hasilHaul['selisih_hari'] > 0) — <strong>{{ $hasilHaul['selisih_hari'] }} hari lagi</strong>.
            @elseif($hasilHaul['selisih_hari'] === 0) — <strong>hari ini</strong>.
            @else — sudah lewat <strong>{{ abs($hasilHaul['selisih_hari']) }} hari</strong>, segera tunaikan bila belum dibayar.
            @endif
        </p>
        @if($hasilHaul['nisab'])
            <p>Nisab terkini {{ $rp($hasilHaul['nisab']) }} (85 gram emas Antam {{ $rp($hasilHaul['harga_emas']) }}/gram, harga per {{ \App\Data\Harian::tanggalHargaSingkat() ?? '—' }}) dan harta Anda {{ $rp($hasilHaul['harta']) }}.
            @if($hasilHaul['wajib'])
                Zakat yang wajib dikeluarkan sebesar 2,5 persen, yaitu <strong>{{ $rp($hasilHaul['zakat']) }}</strong>, ditunaikan pada saat haul jatuh tempo bila harta tetap mencapai nisab.
            @else
                Harta belum mencapai nisab terkini, sehingga zakat mal belum wajib; haul dihitung kembali sejak harta mencapai nisab.
            @endif
            </p>
        @endif
        <div class="dalil-list">
            <blockquote class="dalil">QS At-Taubah [9]:103 — Ambillah zakat dari sebagian harta mereka, dengan zakat itu kamu membersihkan dan menyucikan mereka.</blockquote>
        </div>
        <div class="fb-copy-box">
            <h3>Pengingat Siap Salin</h3>
            <textarea class="fb-copy-text" id="teks-haul" readonly rows="6">{{ $hasilHaul['teks_salin'] }}</textarea>
            <div class="fb-copy-row">
                <button class="btn btn-primary" type="button" data-copy-target="teks-haul">Salin Pengingat</button>
                <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
            </div>
        </div>
        <p class="muted">Simpan pengingat ini di kalender ponsel Anda pada tanggal jatuh tempo. Rincian jenis harta dan utang yang mengurangi zakat dapat dihitung pada Kalkulator Zakat.</p>
        <div class="fb-aksi">
            <a class="btn btn-primary" href="{{ route('zakat.index') }}">Buka Kalkulator Zakat</a>
        </div>
    </section>
@endif
@endsection
