@extends('layouts.app')
@section('title', 'Skor Kesiapan Syariah Personal — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">Skor Kesiapan Syariah Personal</h1>
<p class="lead">Sepuluh pertanyaan singkat untuk memetakan kesiapan keuangan syariah Anda: rekening, zakat, infak, produk halal, investasi, takaful, utang, pembiayaan, wakaf, dan literasi akad. Jawab sesuai kondisi saat ini; hasil berupa skor 0–100, kategori, dan peta jalan langkah berikutnya.</p>

@if($skorTerakhir)
    <div class="alert alert-info">
        Skor terakhir Anda <strong>{{ $skorTerakhir['skor'] }}/100 — {{ $skorTerakhir['kategori'] }}</strong>
        (dihitung {{ $skorTerakhir['dihitung_pada'] }}). Isi kembali kuesioner di bawah untuk memperbarui skor setelah menjalankan langkah berikutnya.
    </div>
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
