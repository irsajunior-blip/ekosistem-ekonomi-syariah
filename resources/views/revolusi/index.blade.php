@extends('layouts.app')
@section('title', 'Sembilan Ide Revolusi: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Sembilan Ide Revolusi', 'url' => null]], 'kembali' => null])

<section class="panel">
    <h1 class="page-title">Sembilan Ide Revolusi Ekosistem Ekonomi Syariah</h1>
    <p class="lead">Portal ini bertumbuh dari direktori dan kalkulator menjadi ekosistem yang membantu masyarakat memeriksa, belajar, merencanakan, dan bertumbuh secara syariah. Sembilan pengembangan besar berikut dirangkum dalam satu tempat, beserta statusnya yang sebenarnya.</p>
    <p>Saat halaman ini dibuka, {{ $totalTersedia }} dari {{ $totalIde }} fitur sudah tersedia dan dapat langsung digunakan. Fitur yang masih disiapkan ditandai dengan jelas dan belum diberi tautan, agar tidak ada halaman kosong yang dijanjikan. Status di bawah mengikuti keadaan portal saat ini dan berubah begitu fitur berikutnya selesai.</p>
    <div class="fb-stat-grid">
        <div class="fb-stat">
            <b>{{ number_format($totalIde, 0, ',', '.') }}</b>
            <span>Ide pengembangan besar</span>
        </div>
        <div class="fb-stat">
            <b>{{ number_format($totalTersedia, 0, ',', '.') }}</b>
            <span>Sudah tersedia saat ini</span>
        </div>
        <div class="fb-stat">
            <b>{{ number_format($totalIde - $totalTersedia, 0, ',', '.') }}</b>
            <span>Sedang disiapkan</span>
        </div>
    </div>
</section>

<h2 class="section-title">Sembilan Fitur, Satu Ekosistem</h2>
<p class="lead">Kepercayaan dan data terbuka menjaga kejujuran portal, peta dan cek halal membantu menemukan layanan yang benar, kalender dan kelas mendampingi ibadah serta belajar, tanya syariah menjawab dengan dalil, dan peluang serta UMKM naik kelas membuka jalan bertumbuh.</p>

<section class="grid">
    @foreach($ide as $item)
        <article class="card">
            <div class="card-icon">@include('partials.ikon', ['nama' => $item['ikon']])</div>
            <p class="badge">{{ $item['status'] }}</p>
            <h3>{{ $item['judul'] }}</h3>
            <p>{{ $item['ringkasan'] }}</p>
            <p class="muted">{{ $item['catatan'] }}</p>
            @if($item['tersedia'])
                <div class="card-actions">
                    <a class="btn btn-outline-dark" href="{{ $item['url'] }}">Buka {{ $item['judul'] }}</a>
                </div>
            @else
                <p class="muted">Fitur ini sedang disiapkan dan akan dapat dibuka dari halaman ini begitu selesai.</p>
            @endif
        </article>
    @endforeach
</section>

<section class="panel">
    <h2>Bertumbuh Bersama, dengan Data yang Jujur</h2>
    <p>Setiap fitur di atas dibangun di atas data nyata yang sama: direktori lembaga dengan tautan resmi, Jejak Ponorogo dan Madiun, direktori UMKM halal, materi edukasi berdalil, dan data harian harga emas serta penanggalan. Tidak ada angka atau daftar yang dikarang untuk mengisi halaman; bila sebuah fitur belum siap, statusnya dinyatakan apa adanya.</p>
    <p>Masyarakat, pelaku UMKM, lembaga, dan mitra yang ingin ikut bertumbuh dipersilakan menyampaikan usulan dan kerja sama. Setiap masukan ditinjau terhadap sumber resminya sebelum ditampilkan.</p>
    <div class="fb-aksi">
        <a class="btn btn-gold" href="{{ route('kerja-sama.index') }}">Ajukan Kerja Sama</a>
        <a class="btn btn-outline-dark" href="{{ route('tentang.index') }}">Tentang Kami</a>
    </div>
</section>
@endsection
