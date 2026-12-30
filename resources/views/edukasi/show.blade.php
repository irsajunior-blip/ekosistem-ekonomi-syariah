@extends('layouts.app')
@section('title', $artikel['judul'] . ' — Edukasi Ekonomi Syariah')
@section('content')
<p><a href="{{ route('edukasi.index') }}">← Kembali ke Edukasi</a></p>
<h1 class="page-title">{{ $artikel['judul'] }}</h1>
<p class="lead">{{ $artikel['ringkasan'] }}</p>
<section class="panel article">
    @foreach($artikel['isi'] as $paragraf)
        <p>{{ $paragraf }}</p>
    @endforeach
</section>
@endsection
