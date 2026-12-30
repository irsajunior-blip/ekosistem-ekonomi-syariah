@extends('layouts.app')
@section('title', 'Tanya Syariah Berdalil — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tanya Syariah', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Tanya Syariah Berdalil</h1>
<p class="lead">Tulis pertanyaan seputar ekonomi dan keuangan syariah. Jawaban diambil dari 16 materi edukasi terkurasi portal ini, lengkap dengan dalil Al-Qur'an, hadis, fatwa DSN-MUI, dan sumber rujukannya.</p>

<form method="get" action="{{ route('tanya.index') }}" class="panel form" role="search">
    <label>Pertanyaan Anda
        <input type="search" name="q" maxlength="200" value="{{ $pertanyaan }}"
            placeholder="Contoh: apa beda murabahah dengan kredit berbunga?">
        <small>Gunakan kata kunci topiknya, misalnya zakat penghasilan, wakaf uang, saham syariah, gadai emas, asuransi, tabungan, atau kripto.</small>
    </label>
    <button class="btn btn-primary" type="submit">Tanya</button>
</form>

@if($pertanyaan !== '' && $jawaban)
    @php($m = $jawaban['materi'])
    <article class="panel result materi" aria-live="polite">
        <span class="badge">Jawaban dari materi edukasi</span>
        <h2>{{ $m['judul'] }}</h2>
        <p class="lead">{{ $m['ringkasan'] }}</p>
        <h2>Penjelasan</h2>
        <p>{{ $m['pengertian'] }}</p>
        <p><strong>Penerapan:</strong> {{ $m['penerapan'] }}</p>
        <p class="contoh"><strong>Contoh:</strong> {{ $m['contoh'] }}</p>
        <h2>Dalil</h2>
        <div class="dalil-list">
            @foreach($m['dalil'] as $dalil)
                <blockquote class="dalil">{{ $dalil }}</blockquote>
            @endforeach
        </div>
        <h2>Sumber</h2>
        <ul class="sumber-list">
            @foreach($m['sumber'] as $sumber)
                <li><a href="{{ $sumber }}" target="_blank" rel="noopener">{{ parse_url($sumber, PHP_URL_HOST) }} @include('partials.ikon-panah', ['jenis' => 'keluar'])</a></li>
            @endforeach
        </ul>
        <div class="card-actions">
            <a class="btn btn-primary" href="{{ route('edukasi.show', $m['slug']) }}">Baca materi lengkap: {{ $m['judul'] }} @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
        </div>
    </article>

    @if($lanjutan)
        <section class="panel">
            <h2>Lanjutkan Bertanya</h2>
            <p class="muted">Pertanyaan terkait materi {{ $m['judul'] }} dan topik yang berkaitan:</p>
            <div class="fb-chip-grid">
                @foreach($lanjutan as $p)
                    <a class="fb-chip" href="{{ route('tanya.index', ['q' => $p]) }}">{{ $p }}</a>
                @endforeach
            </div>
        </section>
    @endif

    @if($terkait)
        <h2 class="section-title">Materi Terkait</h2>
        <div class="grid">
            @foreach($terkait as $item)
                <article class="card">
                    <h3>{{ $item['materi']['judul'] }}</h3>
                    <p>{{ $item['materi']['ringkasan'] }}</p>
                    <div class="card-actions">
                        <a class="btn btn-outline-dark" href="{{ route('edukasi.show', $item['materi']['slug']) }}">Baca materi @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@elseif($pertanyaan !== '')
    <section class="panel" aria-live="polite">
        <h2>Belum ada materi yang cukup cocok</h2>
        <p>Pertanyaan <strong>&ldquo;{{ $pertanyaan }}&rdquo;</strong> belum menemukan jawaban yang cukup tepat dari materi edukasi portal ini. Coba rumuskan ulang dengan kata kunci topiknya, atau mulai dari materi terdekat berikut.</p>
        <div class="grid">
            @foreach($terdekat as $item)
                <article class="card">
                    <h3>{{ $item['materi']['judul'] }}</h3>
                    <p>{{ $item['materi']['ringkasan'] }}</p>
                    <div class="card-actions">
                        <a class="btn btn-outline-dark" href="{{ route('edukasi.show', $item['materi']['slug']) }}">Baca materi @include('partials.ikon-panah', ['jenis' => 'kanan'])</a>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="muted">Untuk persoalan hukum yang spesifik, rujuk fatwa DSN-MUI dan konsultasikan dengan ulama atau lembaga berwenang setempat.</p>
    </section>
@endif

<section class="panel">
    <h2>Pertanyaan Populer</h2>
    <div class="fb-chip-grid">
        @foreach($populer as $p)
            <a class="fb-chip" href="{{ route('tanya.index', ['q' => $p]) }}">{{ $p }}</a>
        @endforeach
    </div>
</section>

@if($riwayat)
    <section class="panel">
        <h2>Riwayat Pertanyaan Anda</h2>
        <p class="muted">Pertanyaan terakhir pada sesi ini. Ketuk untuk bertanya lagi.</p>
        <ul class="fb-riwayat">
            @foreach($riwayat as $p)
                <li><a href="{{ route('tanya.index', ['q' => $p]) }}">{{ $p }}</a></li>
            @endforeach
        </ul>
    </section>
@endif
@endsection
