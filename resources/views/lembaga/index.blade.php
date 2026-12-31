@extends('layouts.app')
@section('title', 'Direktori Lembaga: Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Direktori Lembaga', 'url' => null]], 'kembali' => null])
<h1 class="page-title">Direktori Lembaga Ekosistem Syariah</h1>
<p class="lead">Direktori lembaga yang menggerakkan ekonomi syariah Indonesia, dari otoritas fatwa dan regulator hingga perbankan, zakat-wakaf, dan jaminan produk halal. Profil disusun dari sumber resmi dan ditinjau berkala, terakhir {{ $tanggalAkses }}.</p>

<form method="get" action="{{ route('lembaga.index') }}" class="panel filter-bar">
    <label>Cari lembaga
        <input type="search" name="q" value="{{ $q }}" placeholder="mis. BSI, zakat, halal, MUI">
    </label>
    <label>Kategori
        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach($kategoriList as $key => $label)
                <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Terapkan Filter</button>
    @if($q !== '' || $kategori !== '')
        <a class="btn btn-outline-dark" href="{{ route('lembaga.index') }}">Reset</a>
    @endif
</form>

<p><a class="btn btn-primary" href="{{ route('lembaga.bandingkan') }}">Bandingkan Lembaga</a></p>
<h2 class="section-title">Daftar Lembaga</h2>
<p class="muted" aria-live="polite">Menampilkan {{ $lembaga->count() }} lembaga{{ ($q !== '' || $kategori !== '') ? ' untuk filter yang dipilih' : '' }}.</p>
@if($lembaga->isEmpty())
    <section class="panel" aria-live="polite">
        <h3>Tidak Ada Lembaga yang Cocok</h3>
        <p>Tidak ada lembaga yang cocok dengan kata kunci atau kategori tersebut. Coba kata kunci lain, misalnya nama singkatan lembaga, atau tampilkan kembali seluruh direktori.</p>
        <p><a class="btn btn-primary" href="{{ route('lembaga.index') }}">Reset Filter dan Tampilkan Semua</a></p>
    </section>
@else
    <section class="grid">
        @foreach($lembaga as $l)
            @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => $kategoriList])
        @endforeach
    </section>
@endif
@endsection
