@extends('layouts.app')
@section('title', 'Skor Kesiapan Syariah Personal: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Skor Kesiapan Syariah', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Skor Kesiapan Syariah Personal</h1>
<p class="lead">Sepuluh pertanyaan singkat untuk memetakan kesiapan keuangan syariah Anda: rekening, zakat, infak, produk halal, investasi, takaful, utang, pembiayaan, wakaf, dan literasi akad. Jawab sesuai kondisi saat ini; hasil berupa skor 0 sampai 100, kategori, dan peta jalan langkah berikutnya.</p>

@if($skorTerakhir)
    <div class="alert alert-info">
        Skor terakhir Anda <strong>{{ $skorTerakhir['skor'] }}/100, {{ $skorTerakhir['kategori'] }}</strong>
        (dihitung {{ $skorTerakhir['dihitung_pada'] }}).
        @if($perkembangan)
            @if($perkembangan['selisih'] > 0)
                Perkembangan terakhir <span class="fb-trend fb-trend-naik">naik {{ $perkembangan['selisih'] }} poin</span> dari skor sebelumnya {{ $perkembangan['sebelumnya'] }}/100.
            @elseif($perkembangan['selisih'] < 0)
                Perkembangan terakhir <span class="fb-trend fb-trend-turun">turun {{ abs($perkembangan['selisih']) }} poin</span> dari skor sebelumnya {{ $perkembangan['sebelumnya'] }}/100.
            @else
                Skor Anda <span class="fb-trend fb-trend-tetap">tetap</span> dibandingkan perhitungan sebelumnya.
            @endif
        @endif
        Isi kembali kuesioner di bawah untuk memperbarui skor setelah menjalankan langkah berikutnya.
    </div>
@endif

@if(count($riwayat) > 1)
    <section class="panel">
        <h2>Riwayat Skor Anda</h2>
        <p class="muted">Tersimpan pada sesi peramban ini, terbaru lebih dulu. Gunakan untuk memantau perkembangan setelah menjalankan target 30 dan 90 hari.</p>
        <ol class="fb-riwayat-list">
            @foreach($riwayat as $r)
                <li><strong>{{ $r['skor'] }}/100, {{ $r['kategori'] }}</strong> <span class="muted">({{ $r['dihitung_pada'] }})</span></li>
            @endforeach
        </ol>
    </section>
@endif

@if($errors->any())
    <div class="alert alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('skor.hitung') }}" class="panel form">
    @csrf
    @foreach($pertanyaan as $i => $p)
        <fieldset>
            <legend>{{ $i + 1 }}. {{ $p['aspek'] }}</legend>
            <p class="fb-pertanyaan">{{ $p['pertanyaan'] }}</p>
            <div class="fb-opsi-grid">
                @foreach($p['opsi'] as $nilai => $label)
                    <label class="fb-opsi">
                        <input type="radio" name="jawaban[{{ $p['id'] }}]" value="{{ $nilai }}" required
                            @checked((string) old('jawaban.' . $p['id']) === (string) $nilai)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endforeach

    <button class="btn btn-primary btn-block" type="submit">Lihat Skor Saya</button>
    <small>Skor ini alat bantu refleksi dan perencanaan pribadi. Penilaian kewajiban syariah yang spesifik tetap merujuk pada fatwa DSN-MUI dan bimbingan ulama atau amil setempat.</small>
</form>
@endsection
