@extends('layouts.app')
@section('title', $lembaga['nama'] . ' — Ekosistem Ekonomi Syariah')
@section('content')
<p><a href="{{ route('lembaga.index') }}">← Kembali ke Direktori Lembaga</a></p>
<section class="panel lembaga-detail">
    <div class="lembaga-head">
        @include('partials.logo-lembaga', ['l' => $lembaga, 'besar' => true])
        <div>
            <span class="badge">{{ $kategoriNama }}</span>
            <h1 class="page-title">{{ $lembaga['nama'] }}</h1>
            <p class="lead">{{ $lembaga['peran'] }}</p>
        </div>
    </div>
    <p>{{ $lembaga['deskripsi'] }}</p>
    <h2>Layanan &amp; Program</h2>
    <ul class="layanan">
        @foreach($lembaga['layanan'] as $layanan)<li>{{ $layanan }}</li>@endforeach
    </ul>
    <p><a class="btn btn-primary" href="{{ $lembaga['url'] }}" target="_blank" rel="noopener">Kunjungi Situs Resmi ↗</a></p>
    <p class="muted">Sumber: {{ $lembaga['sumber'] }}, diperiksa {{ $lembaga['diperiksa'] ?? $tanggalAkses }}. Portal ini bukan situs resmi {{ $lembaga['singkatan'] }}; transaksi dan layanan dilakukan melalui kanal resmi lembaga.</p>
</section>

@if($terkait->isNotEmpty())
    <h2 class="section-title">Lembaga Terkait</h2>
    <section class="grid">
        @foreach($terkait as $l)
            @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => \App\Data\Lembaga::KATEGORI])
        @endforeach
    </section>
@endif
@endsection
