@extends('layouts.app')
@section('title', 'Edukasi & Literasi — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">Edukasi &amp; Literasi Ekonomi Syariah</h1>
<p class="lead">Enam belas materi inti ekonomi syariah — prinsip, akad, zakat-wakaf, hingga fintech — disusun singkat, padat, dan jelas, lengkap dengan dalil Al-Qur'an, hadis, dan fatwa DSN-MUI beserta sumber rujukannya.</p>
<section class="grid">
    @foreach($artikel as $a)
        <article class="card">
            <h3>{{ $a['judul'] }}</h3>
            <p>{{ $a['ringkasan'] }}</p>
            <a class="card-link" href="{{ route('edukasi.show', $a['slug']) }}">Baca materi →</a>
        </article>
    @endforeach
</section>

<h2 class="section-title">Fatwa DSN-MUI Rujukan Akad</h2>
<section class="panel">
    <table class="table">
        @foreach($fatwa as $f)
            <tr><th>{{ $f['nomor'] }}</th><td>{{ $f['tentang'] }}</td></tr>
        @endforeach
    </table>
    <p class="muted">Daftar lengkap fatwa tersedia di situs resmi DSN-MUI. <a href="https://dsnmui.or.id" target="_blank" rel="noopener">dsnmui.or.id ↗</a></p>
</section>

<h2 class="section-title">Glosarium Istilah</h2>
<section class="panel">
    <table class="table">
        @foreach($glosarium as $g)
            <tr><th>{{ $g['istilah'] }}</th><td>{{ $g['arti'] }}</td></tr>
        @endforeach
    </table>
</section>

<h2 class="section-title">Referensi</h2>
<section class="panel">
    <ul class="sumber-list">
        @foreach($referensi as $r)
            <li><a href="{{ $r['url'] }}" target="_blank" rel="noopener noreferrer">{{ $r['nama'] }} ↗</a></li>
        @endforeach
    </ul>
    <p class="muted">Ayat Al-Qur'an dikutip dengan nama surah dan nomor ayat, terjemahan ringkas merujuk terjemahan Kementerian Agama RI. Hadis disertai perawi dan nomornya, fatwa disertai nomor dan tahun DSN-MUI.</p>
</section>
@endsection
