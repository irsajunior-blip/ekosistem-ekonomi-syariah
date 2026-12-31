@extends('layouts.app')
@section('title', 'Bandingkan Lembaga Syariah: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Direktori Lembaga', 'url' => route('lembaga.index')], ['label' => 'Bandingkan Lembaga', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Bandingkan Lembaga Syariah</h1>
<p class="lead">Pilih dua atau tiga lembaga, lalu lihat peran, layanan, sumber resmi, dan tanggal tinjaunya berdampingan. Semua keterangan berasal dari data direktori yang ditinjau dari sumber resmi, terakhir {{ $tanggalAkses }}.</p>

<form method="get" action="{{ route('lembaga.bandingkan') }}" class="panel filter-bar">
    @foreach(['a' => 'Lembaga pertama', 'b' => 'Lembaga kedua', 'c' => 'Lembaga ketiga, boleh kosong'] as $kunci => $label)
        <label>{{ $label }}
            <select name="{{ $kunci }}">
                <option value="">Tidak dipilih</option>
                @foreach($semua as $l)
                    <option value="{{ $l['slug'] }}" @selected(($pilih[$kunci]['slug'] ?? '') === $l['slug'])>{{ $l['nama'] }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    <button class="btn btn-primary" type="submit">Bandingkan</button>
</form>

<section class="grid" aria-live="polite">
    @foreach($pilih as $l)
        @if($l)
            <article class="panel">
                @include('partials.logo-lembaga', ['l' => $l, 'besar' => true])
                <h2>{{ $l['nama'] }}</h2>
                <p class="muted">{{ $kategoriList[$l['kategori']] ?? $l['kategori'] }}</p>
                <p>{{ $l['peran'] }}</p>
                <h3>Layanan utama</h3>
                <ul>
                    @foreach($l['layanan'] as $layanan)
                        <li>{{ $layanan }}</li>
                    @endforeach
                </ul>
                <p class="muted">Sumber: {{ $l['sumber'] }}. Ditinjau {{ $l['diperiksa'] }}.</p>
                <p>
                    <a class="btn btn-primary" href="{{ route('lembaga.show', $l['slug']) }}">Profil lembaga</a>
                    <a class="btn btn-outline-dark" href="{{ $l['url'] }}" target="_blank" rel="noopener noreferrer">Situs resmi</a>
                </p>
            </article>
        @endif
    @endforeach
</section>
@endsection
