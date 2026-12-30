@extends('layouts.app')
@section('title', 'Pasar Halal & UMKM — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Pasar Halal & UMKM', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Pasar Halal &amp; UMKM Syariah</h1>
<p class="lead">Jaminan produk halal di Indonesia diselenggarakan BPJPH dengan fatwa halal MUI. Cek status halal produk dan daftarkan sertifikasi UMKM Anda melalui kanal resmi berikut.</p>

<h2 class="section-title">Lembaga Jaminan Produk Halal</h2>
<section class="grid">
    @foreach($lembaga as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
    @endforeach
</section>

<section class="panel">
    <h2>Cara Cek Produk Halal</h2>
    <ol class="steps">
        <li>Buka situs resmi BPJPH dan cari menu <strong>Cek Produk Halal</strong>.</li>
        <li>Isi nama produk, nama pelaku usaha, atau nomor sertifikat yang tertera di label Halal Indonesia.</li>
        <li>Cocokkan hasil pencarian: nama produk, produsen, dan nomor sertifikat harus sama dengan kemasan.</li>
    </ol>
    <div class="fb-aksi"><a class="btn btn-primary" href="https://bpjph.halal.go.id" target="_blank" rel="noopener">Cek di BPJPH @include('partials.ikon-panah', ['jenis' => 'keluar'])</a></div>
    <p class="muted">Sertifikat halal berlaku sejak diterbitkan dan tetap berlaku sepanjang tidak ada perubahan komposisi bahan dan/atau proses produk halal (PP No. 42 Tahun 2024).</p>
</section>

<section class="panel">
    <h2>Sertifikasi Halal untuk UMKM</h2>
    <p>Pelaku usaha mendaftar sertifikasi halal melalui PTSP Halal BPJPH, termasuk jalur pernyataan mandiri (self declare) dan program Sertifikasi Halal Gratis (SEHATI) untuk usaha mikro dan kecil. Pemeriksaan produk dilakukan Lembaga Pemeriksa Halal seperti LPPOM MUI, dan status kehalalannya ditetapkan melalui fatwa halal MUI.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="{{ route('halal.panduan') }}">Panduan Sertifikasi Halal UMKM</a>
        <a class="btn btn-outline-dark" href="{{ route('umkm-halal.index') }}">Direktori UMKM Halal</a>
        <a class="btn btn-outline-dark" href="{{ route('lembaga.show', 'bpjph') }}">Profil BPJPH</a>
        <a class="btn btn-outline-dark" href="{{ route('lembaga.show', 'lppom-mui') }}">Profil LPPOM MUI</a>
    </div>
</section>

<h2 class="section-title">Lembaga Pendukung UMKM &amp; Industri Halal</h2>
<section class="grid">
    @foreach($pendukung as $l)
        @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
    @endforeach
</section>
@endsection
