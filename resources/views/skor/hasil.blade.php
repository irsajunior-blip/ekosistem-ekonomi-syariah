@extends('layouts.app')
@section('title', 'Hasil Skor Kesiapan Syariah — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">Hasil Skor Kesiapan Syariah</h1>
<p class="lead">Dihitung {{ $hasil['dihitung_pada'] }} dari sepuluh aspek keuangan syariah personal.</p>

<section class="panel result">
    <div class="fb-skor-head">
        <div class="fb-skor-angka" aria-label="Skor {{ $hasil['skor'] }} dari 100">
            <strong>{{ $hasil['skor'] }}</strong><span>/100</span>
        </div>
        <div>
            <span class="badge">{{ $hasil['kategori'] }}</span>
            <p>{{ $hasil['deskripsi'] }}</p>
        </div>
    </div>
    <div class="fb-bar" role="img" aria-label="Skor {{ $hasil['skor'] }} dari 100">
        <span style="width: {{ $hasil['skor'] }}%"></span>
    </div>
    <p class="muted">Kategori: Pemula (0–39) · Berkembang (40–64) · Mapan (65–84) · Teladan (85–100).</p>
</section>

<h2 class="section-title">Peta Jalan Langkah Berikutnya</h2>
@if($hasil['peta_jalan'])
    <p class="lead">Diurutkan dari aspek terlemah dengan dampak terbesar. Kerjakan berurutan, satu langkah sampai berjalan, lalu hitung ulang skor Anda.</p>
    <div class="grid">
        @foreach($hasil['peta_jalan'] as $i => $langkah)
            <article class="card">
                <span class="badge">Langkah {{ $i + 1 }} · {{ $langkah['aspek'] }}</span>
                <p>{{ $langkah['langkah'] }}</p>
                <p class="muted">Kondisi saat ini: {{ $langkah['jawaban'] }} ({{ rtrim(rtrim(number_format($langkah['poin'], 1, ',', '.'), '0'), ',') }} dari {{ $langkah['bobot'] }} poin).</p>
                <div class="card-actions">
                    @if($langkah['lembaga'])
                        <a class="card-link" href="{{ route('lembaga.show', $langkah['lembaga']['slug']) }}">{{ $langkah['lembaga']['singkatan'] }} &rarr;</a>
                    @endif
                    @if($langkah['materi'])
                        <a class="card-link" href="{{ route('edukasi.show', $langkah['materi']['slug']) }}">Materi: {{ $langkah['materi']['judul'] }} &rarr;</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@else
    <section class="panel">
        <h2>Seluruh aspek sudah berjalan</h2>
        <p>Sepuluh aspek kesiapan syariah Anda terpenuhi. Pertahankan konsistensinya, tinjau kembali zakat dan investasi secara berkala, dan bagikan pengalaman Anda kepada keluarga serta lingkungan.</p>
        <div class="card-actions">
            <a class="card-link" href="{{ route('edukasi.index') }}">Perdalam materi edukasi &rarr;</a>
            <a class="card-link" href="{{ route('lembaga.index') }}">Jelajahi direktori lembaga &rarr;</a>
        </div>
    </section>
@endif

<h2 class="section-title">Rincian per Aspek</h2>
<section class="panel">
    <div class="fb-table-wrap">
        <table class="table">
            <thead>
                <tr><th>Aspek</th><th>Jawaban Anda</th><th>Status</th><th>Poin</th></tr>
            </thead>
            <tbody>
                @foreach($hasil['rincian'] as $r)
                    <tr>
                        <th>{{ $r['aspek'] }}</th>
                        <td>{{ $r['jawaban'] }}</td>
                        <td>{{ $r['status'] }}</td>
                        <td><strong>{{ rtrim(rtrim(number_format($r['poin'], 1, ',', '.'), '0'), ',') }}</strong> / {{ $r['bobot'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="muted">Bobot tiap aspek mencerminkan dampaknya pada kesiapan syariah personal; zakat dan kebebasan dari utang riba berbobot paling besar. Skor tersimpan pada sesi peramban ini agar dapat dibandingkan pada perhitungan berikutnya.</p>
    <a class="btn btn-primary" href="{{ route('skor.index') }}">Hitung Ulang Skor</a>
</section>
@endsection
