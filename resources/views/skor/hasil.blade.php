@extends('layouts.app')
@section('title', 'Hasil Skor Kesiapan Syariah — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Skor Kesiapan Syariah', 'url' => route('skor.index')], ['label' => 'Hasil Skor', 'url' => null]], 'kembali' => ['label' => 'Kembali ke Skor Kesiapan Syariah', 'url' => route('skor.index')]])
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
            @if($hasil['sebelumnya'])
                <p>
                    @if($hasil['selisih'] > 0)
                        <span class="fb-trend fb-trend-naik">Naik {{ $hasil['selisih'] }} poin</span>
                    @elseif($hasil['selisih'] < 0)
                        <span class="fb-trend fb-trend-turun">Turun {{ abs($hasil['selisih']) }} poin</span>
                    @else
                        <span class="fb-trend fb-trend-tetap">Tetap</span>
                    @endif
                    dibandingkan perhitungan sebelumnya ({{ $hasil['sebelumnya']['skor'] }}/100 — {{ $hasil['sebelumnya']['kategori'] }}, {{ $hasil['sebelumnya']['dihitung_pada'] }}).
                </p>
            @endif
        </div>
    </div>
    <div class="fb-bar" role="img" aria-label="Skor {{ $hasil['skor'] }} dari 100">
        <span style="width: {{ $hasil['skor'] }}%"></span>
    </div>
    <p class="muted">Kategori: Pemula (0–39) · Berkembang (40–64) · Mapan (65–84) · Teladan (85–100).</p>

    <div class="fb-copy-box">
        <h3>Bagikan Hasil Anda</h3>
        <p class="muted">Teks berikut siap disalin dan ditempel ke WhatsApp atau media lain.</p>
        <textarea class="fb-copy-text" id="teks-skor" readonly rows="6">{{ $hasil['teks_salin'] }}</textarea>
        <div class="fb-copy-row">
            <button class="btn btn-primary" type="button" data-copy-target="teks-skor">Salin Teks Hasil</button>
            <span class="fb-copy-status" data-copy-status aria-live="polite"></span>
        </div>
    </div>
</section>

<h2 class="section-title">Target 30 dan 90 Hari</h2>
<p class="lead">Target diturunkan dari peta jalan aspek terlemah Anda: 30 hari pertama menaikkan dua langkah teratas satu tingkat, 90 hari menuntaskan seluruh langkah peta jalan.</p>
<div class="grid">
    <article class="card">
        <span class="badge">Target 30 Hari · {{ $hasil['target']['hari30']['tanggal'] }}</span>
        <p class="fb-target-skor">{{ $hasil['target']['hari30']['skor'] }}/100</p>
        @if($hasil['target']['hari30']['fokus'])
            <p><strong>Fokus:</strong> {{ implode(', ', $hasil['target']['hari30']['fokus']) }}.</p>
        @endif
        <ul class="fb-langkah-list">
            @foreach($hasil['target']['hari30']['langkah'] as $langkah)
                <li>{{ $langkah }}</li>
            @endforeach
        </ul>
    </article>
    <article class="card">
        <span class="badge">Target 90 Hari · {{ $hasil['target']['hari90']['tanggal'] }}</span>
        <p class="fb-target-skor">{{ $hasil['target']['hari90']['skor'] }}/100</p>
        @if($hasil['target']['hari90']['fokus'])
            <p><strong>Fokus:</strong> {{ implode(', ', $hasil['target']['hari90']['fokus']) }}.</p>
        @endif
        <ul class="fb-langkah-list">
            @foreach($hasil['target']['hari90']['langkah'] as $langkah)
                <li>{{ $langkah }}</li>
            @endforeach
        </ul>
    </article>
</div>

<h2 class="section-title">Peta Jalan Langkah Berikutnya</h2>
@if($hasil['peta_jalan'])
    <p class="lead">Diurutkan dari aspek terlemah dengan dampak terbesar. Kerjakan berurutan, satu langkah sampai berjalan, lalu hitung ulang skor Anda.</p>
    <div class="grid">
        @foreach($hasil['peta_jalan'] as $i => $langkah)
            <article class="card">
                <span class="badge">Langkah {{ $i + 1 }} · {{ $langkah['aspek'] }}</span>
                <p>{{ $langkah['langkah'] }}</p>
                <p class="muted">Kondisi saat ini: {{ $langkah['jawaban'] }} ({{ rtrim(rtrim(number_format($langkah['poin'], 1, ',', '.'), '0'), ',') }} dari {{ $langkah['bobot'] }} poin).</p>
                <p><strong>Langkah konkret:</strong></p>
                <ol class="fb-langkah-list">
                    @foreach($langkah['aksi'] as $aksi)
                        <li>{{ $aksi }}</li>
                    @endforeach
                </ol>
                <p class="muted"><strong>Dalam 30 hari:</strong> {{ $langkah['target30'] }}</p>
                <p class="muted"><strong>Dalam 90 hari:</strong> {{ $langkah['target90'] }}</p>
                <div class="card-actions">
                    @if($langkah['lembaga'])
                        <a class="btn btn-outline-dark" href="{{ route('lembaga.show', $langkah['lembaga']['slug']) }}">{{ $langkah['lembaga']['singkatan'] }} @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
                    @endif
                    @if($langkah['materi'])
                        <a class="btn btn-outline-dark" href="{{ route('edukasi.show', $langkah['materi']['slug']) }}">Materi: {{ $langkah['materi']['judul'] }} @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
                    @endif
                    @if($langkah['fitur'])
                        <a class="btn btn-outline-dark" href="{{ route($langkah['fitur']['route']) }}">{{ $langkah['fitur']['label'] }} @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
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
            <a class="btn btn-outline-dark" href="{{ route('edukasi.index') }}">Perdalam materi edukasi @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
            <a class="btn btn-outline-dark" href="{{ route('lembaga.index') }}">Jelajahi direktori lembaga @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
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

    @if(count($hasil['riwayat']) > 1)
        <h3>Riwayat Skor Anda</h3>
        <ol class="fb-riwayat-list">
            @foreach($hasil['riwayat'] as $r)
                <li><strong>{{ $r['skor'] }}/100 — {{ $r['kategori'] }}</strong> <span class="muted">({{ $r['dihitung_pada'] }})</span></li>
            @endforeach
        </ol>
    @endif

</section>

<nav class="fb-aksi" aria-label="Langkah berikutnya">
    <a class="btn btn-primary" href="{{ route('skor.index') }}">Hitung Ulang Skor</a>
    <a class="btn btn-outline-dark" href="{{ route('edukasi.index') }}">Perdalam Materi Edukasi</a>
    <a class="btn btn-outline-dark" href="{{ route('home') }}">Kembali ke Beranda</a>
</nav>

<script>
document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var el = document.getElementById(btn.getAttribute('data-copy-target'));
        var status = btn.parentElement.querySelector('[data-copy-status]');
        function selesai(ok) {
            if (status) { status.textContent = ok ? 'Tersalin. Siap ditempel ke WhatsApp.' : 'Gagal menyalin otomatis; blok teks lalu salin manual.'; }
        }
        function fallback() {
            el.focus();
            el.select();
            el.setSelectionRange(0, el.value.length);
            try { selesai(document.execCommand('copy')); } catch (e) { selesai(false); }
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(el.value).then(function () { selesai(true); }, fallback);
        } else {
            fallback();
        }
    });
});
</script>
@endsection
