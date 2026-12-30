@extends('layouts.app')
@section('title', 'Dashboard — Ekosistem Ekonomi Syariah')
@section('content')
<section class="panel">
  <div class="dash-head">
    <div class="dash-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
    <div>
      <h1 class="page-title" style="margin:0">Assalamu'alaikum, {{ $user->name }}</h1>
      <p class="muted" style="margin:4px 0 0">{{ $user->email }} · Anggota sejak {{ $user->created_at?->translatedFormat('d F Y') }}</p>
    </div>
  </div>
</section>

<h2 class="section-title">Akses Cepat</h2>
<section class="quick-grid">
  <a class="quick-card" href="{{ route('zakat.index') }}">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'kalkulator'])</div><h3>Kalkulator Zakat</h3>
    <p>Hitung zakat mal, penghasilan, dan perdagangan. Hasilnya tersimpan di riwayat Anda.</p>
  </a>
  <a class="quick-card" href="{{ route('ziswaf.index') }}">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'ziswaf'])</div><h3>ZISWAF</h3>
    <p>Salurkan zakat, infak, sedekah, dan wakaf lewat BAZNAS, LAZNAS, dan BWI.</p>
  </a>
  <a class="quick-card" href="{{ route('lembaga.index') }}">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'lembaga'])</div><h3>Direktori Lembaga</h3>
    <p>MUI, BSI, BAZNAS, BPJPH, KNEKS, dan seluruh lembaga ekosistem syariah.</p>
  </a>
  <a class="quick-card" href="{{ route('edukasi.index') }}">
    <div class="card-icon">@include('partials.ikon', ['nama' => 'edukasi'])</div><h3>Edukasi</h3>
    <p>Materi akad dan fatwa DSN-MUI untuk memperdalam literasi syariah.</p>
  </a>
</section>

<h2 class="section-title">Riwayat Hitungan Zakat</h2>
<section class="panel">
  @if($riwayat->isEmpty())
    <p class="muted" style="margin:0">Belum ada hitungan tersimpan. <a href="{{ route('zakat.index') }}">Hitung zakat pertama Anda</a>, hasilnya akan muncul di sini.</p>
  @else
    <div style="overflow-x:auto">
    <table class="table">
      <tr><th>Tanggal</th><th>Jenis</th><th>Dasar</th><th>Status</th><th>Zakat</th></tr>
      @foreach($riwayat as $r)
      <tr>
        <td>{{ $r->created_at?->translatedFormat('d M Y') }}</td>
        <td>{{ ucfirst($r->jenis) }}</td>
        <td>Rp {{ number_format($r->dasar, 0, ',', '.') }}</td>
        <td>{{ $r->wajib ? 'Wajib zakat' : 'Belum wajib' }}</td>
        <td><strong>Rp {{ number_format($r->zakat, 0, ',', '.') }}</strong></td>
      </tr>
      @endforeach
    </table>
    </div>
  @endif
</section>
@endsection
