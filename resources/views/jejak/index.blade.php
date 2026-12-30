@extends('layouts.app')
@section('title', 'Jejak Ponorogo–Madiun — Ekosistem Ekonomi Syariah')
@section('content')
<section class="panel">
    <p class="hero-eyebrow" style="color:var(--zamrud-700)">Jejak Ponorogo–Madiun</p>
    <h1 style="margin:.2em 0">Ekosistem Syariah yang Hidup di Sekitar Kita</h1>
    <p>{{ $total }} lembaga dan titik ekonomi syariah di Kabupaten Ponorogo, Kota Madiun, dan Kabupaten Madiun: perbankan syariah, BMT dan koperasi, zakat dan wakaf, kampung halal, pesantren, perguruan tinggi, dan masjid — lengkap dengan alamat dan layanan, disusun dari publikasi resmi dan ditinjau terakhir {{ $tanggalAkses }}.</p>
</section>

<form method="get" action="{{ route('jejak.index') }}" class="panel filter-bar">
        <label>Cari
            <input type="search" name="q" value="{{ $q }}" placeholder="mis. BMT, BSI, Lazismu, Gontor">
        </label>
        <label>Wilayah
            <select name="wilayah">
                <option value="">Semua wilayah</option>
                @foreach($wilayahList as $k => $v)
                    <option value="{{ $k }}" @selected($wilayah === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </label>
        <label>Kategori
            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach($kategoriList as $k => $v)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn btn-primary" type="submit">Filter</button>
</form>
<p class="muted">Menampilkan {{ $entri->count() }} dari {{ $total }} entri.</p>

@foreach($wilayahList as $wk => $wv)
    @php($grup = $entri->where('wilayah', $wk))
    @if($grup->count())
        <h2 class="section-title">{{ $wv }}</h2>
        <section class="grid">
            @foreach($grup as $e)
                <article class="card">
                    <p class="badge">{{ $kategoriList[$e['kategori']] ?? $e['kategori'] }}</p>
                    <h3>{{ $e['nama'] }}</h3>
                    <p class="muted">{{ $e['alamat'] }}</p>
                    <p>{{ $e['peran'] }}</p>
                    @if(!empty($e['layanan']))
                        <ul>
                            @foreach($e['layanan'] as $layanan)
                                <li>{{ $layanan }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="muted">Sumber: {{ $e['sumber'] }} · ditinjau {{ $e['diperiksa'] }}</p>
                    @if(!empty($e['url']))
                        <a class="card-link" href="{{ $e['url'] }}" target="_blank" rel="noopener" referrerpolicy="no-referrer">Kanal resmi ↗</a>
                    @endif
                </article>
            @endforeach
        </section>
    @endif
@endforeach

@if($entri->count() === 0)
    <section class="panel"><p>Tidak ada entri yang cocok dengan filter tersebut. <a href="{{ route('jejak.index') }}">Tampilkan semua</a>.</p></section>
@endif

<section class="panel">
    <h2>Catatan Data Lokal</h2>
    <p>Alamat dan layanan disusun dari publikasi resmi lembaga, pemerintah daerah, dan riset kampus setempat, dengan sumber tercantum pada setiap entri. Jam layanan dan alamat dapat berubah; konfirmasikan melalui kanal resmi lembaga sebelum berkunjung.</p>
</section>
@endsection
