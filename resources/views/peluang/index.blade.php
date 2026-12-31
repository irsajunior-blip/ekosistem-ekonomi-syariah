@extends('layouts.app')
@section('title', 'Direktori Peluang Syariah — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Direktori Peluang Syariah', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Direktori Peluang Syariah</h1>
<p class="lead">Kanal resmi lembaga ekonomi syariah tempat pengumuman lowongan kerja, magang, beasiswa, dan pelatihan diterbitkan oleh lembaganya sendiri. Kami menunjuk Anda ke sumber resminya, karena pengumuman peluang berubah cepat dan hanya sah menurut pengumuman lembaga yang bersangkutan.</p>
<p class="muted">Lembaga di halaman ini berasal dari direktori lembaga kami yang ditinjau dari sumber resmi, terakhir {{ $tanggalAkses }}. Ketersediaan lowongan, magang, beasiswa, atau pelatihan pada saat Anda membuka kanal resminya mengikuti pengumuman masing-masing lembaga.</p>

@foreach($kelompok as $k)
    <h2 class="section-title">{{ $k['judul'] }}</h2>
    <p>{{ $k['cari'] }}</p>
    <section class="grid">
        @foreach($k['lembaga'] as $l)
            <article class="card">
                <div class="fb-jejak-badge-row">
                    <span class="badge">{{ $l['singkatan'] }}</span>
                    <span class="badge">{{ $kategoriList[$l['kategori']] ?? $l['kategori'] }}</span>
                </div>
                <h3>{{ $l['nama'] }}</h3>
                <p>{{ $l['peran'] }}</p>
                <div class="card-actions">
                    <a class="btn btn-primary" href="{{ $l['url'] }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">{{ ($l['url_label'] ?? null) === 'Kanal resmi' ? 'Kanal resmi lembaga' : 'Situs resmi lembaga' }}</a>
                    <a class="btn btn-outline-dark" href="{{ route('lembaga.show', $l['slug']) }}">Profil lembaga</a>
                </div>
            </article>
        @endforeach
    </section>
@endforeach

<h2 class="section-title">Cara Memeriksa Pengumuman Peluang</h2>
<section class="panel">
    <ul class="layanan">
        <li>Periksa pengumuman di situs atau kanal resmi lembaga, dan cocokkan alamat domainnya dengan tautan di halaman ini.</li>
        <li>Baca syarat, jadwal, dan tata cara pendaftaran langsung dari pengumuman resminya; jangan mengandalkan tangkapan layar yang beredar.</li>
        <li>Waspadai pihak yang meminta biaya pendaftaran atau menjanjikan kelulusan di luar pengumuman resmi lembaga.</li>
        <li>Jangan mengirim dokumen pribadi ke alamat yang tidak tercantum dalam pengumuman resmi.</li>
    </ul>
</section>

<section class="panel">
    <h2>Lembaga Anda Ingin Mengajukan Peluang?</h2>
    <p>Lembaga, perusahaan, atau penyelenggara pelatihan yang ingin peluangnya dikenal anggota ekosistem ini dapat mengajukan melalui halaman Kerja Sama. Pengajuan kami tinjau terlebih dahulu, dan peluang yang dimuat tetap menunjuk pengumuman resmi lembaga Anda sebagai sumbernya.</p>
    <div class="fb-aksi">
        <a class="btn btn-primary" href="{{ route('kerja-sama.index') }}">Ajukan Peluang Lewat Kerja Sama</a>
        <a class="btn btn-outline-dark" href="{{ route('lembaga.index') }}">Lihat Direktori Lembaga</a>
    </div>
</section>
@endsection
