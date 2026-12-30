@extends('layouts.app')
@section('title', 'Direktori Lembaga — Ekosistem Ekonomi Syariah')
@section('content')
<h1 class="page-title">🗂️ Direktori Lembaga Ekosistem Syariah</h1>
<p class="lead">Lembaga nyata yang menggerakkan ekonomi syariah Indonesia, dari MUI dan DSN-MUI sampai BSI dan BMT Hasanah Ponorogo. Profil dirangkum dari sumber resmi, diperiksa {{ $tanggalAkses }}.</p>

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
    <button class="btn btn-primary" type="submit">Filter</button>
    @if($q !== '' || $kategori !== '')
        <a class="btn btn-outline-dark" href="{{ route('lembaga.index') }}">Reset</a>
    @endif
</form>

<p class="muted">Menampilkan {{ $lembaga->count() }} lembaga.</p>
@if($lembaga->isEmpty())
    <section class="panel"><p>Tidak ada lembaga yang cocok. Coba kata kunci atau kategori lain.</p></section>
@else
    <section class="grid">
        @foreach($lembaga as $l)
            @include('partials.kartu-lembaga', ['l' => $l, 'kategoriList' => $kategoriList])
        @endforeach
    </section>
@endif
@endsection
