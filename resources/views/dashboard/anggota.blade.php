@extends('layouts.app')
@section('title', 'Panel Anggota — Ekosistem Ekonomi Syariah')
@section('content')
<div class="akun-shell">
@include('partials.akun-side')
<div class="akun-utama">
  <header class="akun-judul">
    <h1 class="page-title">Panel Anggota</h1>
    <p class="lead">Khusus pemilik. ID Unique menunjukkan urutan anggota yang sudah daftar, dari ID Unique : 1 dan seterusnya.</p>
  </header>

  @if(! $dbReady || $statistik === null)
  <section class="panel akun-panel akun-admin panel-anggota" aria-label="Panel anggota">
    <h2>Data anggota belum bisa dimuat</h2>
    <p class="muted" style="margin:0">Database belum siap. Muat ulang halaman ini sebentar lagi.</p>
  </section>
  @else
  <section class="panel akun-panel akun-admin panel-anggota" aria-label="Jumlah anggota terdaftar">
    <h2>Jumlah anggota</h2>
    <div class="anggota-statistik">
      <div class="anggota-stat"><strong>{{ $statistik['total'] }}</strong><span>Total anggota</span></div>
      <div class="anggota-stat"><strong>{{ $statistik['terverifikasi'] }}</strong><span>Terverifikasi</span></div>
      <div class="anggota-stat"><strong>{{ $statistik['belum_terverifikasi'] }}</strong><span>Belum terverifikasi</span></div>
      <div class="anggota-stat"><strong>{{ $statistik['google'] }}</strong><span>Login Google</span></div>
    </div>
  </section>

  <section class="panel akun-panel panel-anggota" aria-label="Daftar anggota">
    <h2>Daftar anggota</h2>
    @if($daftarAnggota->isEmpty())
      <p class="muted" style="margin:0">Belum ada anggota terdaftar.</p>
    @else
    <div class="table-wrap anggota-tabel-wrap">
      <table class="table anggota-tabel">
        <thead>
          <tr><th>ID Unique</th><th>Nama</th><th>Email</th><th>Status</th><th>Tanggal daftar</th><th>Metode login</th></tr>
        </thead>
        <tbody>
          @foreach($daftarAnggota as $a)
          <tr>
            <td><span class="anggota-id">{{ $a['member_no'] !== null ? 'ID Unique : ' . $a['member_no'] : '—' }}</span></td>
            <td class="anggota-nama">{{ $a['name'] }}</td>
            <td class="anggota-email">{{ $a['email'] }}</td>
            <td><span class="anggota-status {{ $a['terverifikasi'] ? 'anggota-status-ok' : 'anggota-status-belum' }}">{{ $a['terverifikasi'] ? 'Terverifikasi' : 'Belum terverifikasi' }}</span></td>
            <td>{{ $a['daftar_pada'] ?? '—' }}</td>
            <td>{{ $a['metode'] }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
    <p class="panel-anggota-aksi"><a class="btn btn-outline-dark" href="{{ route('dashboard') }}">Kembali ke Dashboard</a></p>
  </section>
  @endif
</div>
</div>
@endsection
