@extends('layouts.app')
@section('title', 'Kelas & Komunitas Anggota — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kelas & Komunitas Anggota', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Kelas &amp; Komunitas Anggota</h1>
<p class="lead">Belajar ekonomi syariah secara bertahap dari {{ $totalMateri }} materi yang sudah terbit di situs ini, lengkap dengan dalil dan sumber rujukannya. Kurikulumnya disusun dari fondasi sampai penerapan masa kini, dan dapat Anda jalani dengan ritme sendiri melalui tantangan 30 hari.</p>

<div class="fb-aksi">
    @guest
        <a class="btn btn-primary" href="{{ route('register') }}">Daftar Jadi Anggota</a>
        <a class="btn btn-outline-dark" href="{{ route('login') }}">Masuk</a>
    @endguest
    @auth
        <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard Anggota</a>
    @endauth
    <a class="btn btn-outline-dark" href="{{ route('skor.index') }}">Hitung Skor Kesiapan</a>
    <a class="btn btn-outline-dark" href="{{ route('tanya.index') }}">Tanya Syariah</a>
</div>

<h2 class="section-title">Kurikulum Bertahap</h2>
<p class="muted">Setiap tahap menunjuk materi yang sudah dapat dibaca sekarang. Selesaikan satu tahap sebelum lanjut ke tahap berikutnya agar urutan belajarnya runtut.</p>
@foreach($tahap as $t)
    <h3 class="section-title">{{ $t['nama'] }}</h3>
    <p>{{ $t['tujuan'] }}</p>
    <section class="grid">
        @foreach($t['materi'] as $a)
            <article class="card">
                <h3>{{ $a['judul'] }}</h3>
                <p>{{ $a['ringkasan'] }}</p>
                <div class="card-actions"><a class="btn btn-outline-dark" href="{{ route('edukasi.show', $a['slug']) }}">Baca materi</a></div>
            </article>
        @endforeach
    </section>
@endforeach

<h2 class="section-title">Tantangan 30 Hari</h2>
<p class="muted">Panduan belajar mandiri selama empat pekan. Tidak ada tenggat dan tidak ada penilaian dari kami; ukur kemajuan Anda sendiri dengan skor kesiapan di awal dan di akhir.</p>
<section class="grid">
    @foreach($tantangan as $pekan)
        <article class="card">
            <span class="badge">{{ $pekan['pekan'] }}</span>
            <h3>{{ $pekan['judul'] }}</h3>
            <ul class="layanan">
                @foreach($pekan['langkah'] as $langkah)
                    <li>{{ $langkah }}</li>
                @endforeach
            </ul>
        </article>
    @endforeach
</section>
<div class="fb-aksi">
    <a class="btn btn-primary" href="{{ route('skor.index') }}">Mulai dari Skor Kesiapan</a>
    <a class="btn btn-outline-dark" href="{{ route('tanya.index') }}">Bertanya Lewat Tanya Syariah</a>
</div>

<h2 class="section-title">Komunitas Anggota</h2>
<section class="panel">
    <p>Komunitas anggota yang terkurasi kami buka secara bertahap. Saat ini belum ada forum atau grup diskusi terbuka yang berjalan, dan kami tidak ingin menjanjikan ruang yang belum siap dijaga kualitas serta keamanannya.</p>
    <p>Yang sudah dapat Anda gunakan sekarang adalah kurikulum dan tantangan di halaman ini, skor kesiapan, serta Tanya Syariah. Anggota yang sudah terdaftar akan menjadi yang pertama kami undang ketika ruang komunitas dibuka, lengkap dengan aturan mainnya.</p>
    @guest
        <div class="fb-aksi">
            <a class="btn btn-primary" href="{{ route('register') }}">Daftar Jadi Anggota</a>
            <a class="btn btn-outline-dark" href="{{ route('login') }}">Sudah Punya Akun, Masuk</a>
        </div>
    @endguest
    @auth
        <div class="fb-aksi">
            <a class="btn btn-primary" href="{{ route('dashboard') }}">Buka Dashboard Anggota</a>
        </div>
    @endauth
</section>
@endsection
