@extends('layouts.app')
@section('title', 'Insight Akun — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', [
    'jejak' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Akun', 'url' => route('dashboard')],
        ['label' => 'Insight', 'url' => null],
    ],
    'kembali' => ['label' => 'Kembali ke Dashboard', 'url' => route('dashboard')],
])

<div class="akun-shell">
@include('partials.akun-side')
<div class="akun-utama">
  <header class="akun-judul">
    <p class="akun-eyebrow">Akun Saya</p>
    <h1 class="page-title">Insight</h1>
    <p class="lead">Ringkasan aktivitas dan kesiapan keuangan syariah Anda.</p>
  </header>

<section class="akun-grid">
  <article class="panel akun-kartu">
    <span class="badge">Profil</span>
    <h2>Kelengkapan Profil</h2>
    <p class="akun-angka">{{ $kelengkapan['persen'] }}<small>%</small></p>
    <div class="akun-progress" role="img" aria-label="Kelengkapan profil {{ $kelengkapan['persen'] }} persen">
      <span style="width:{{ $kelengkapan['persen'] }}%"></span>
    </div>
    <p class="muted">{{ $kelengkapan['terisi'] }} dari {{ $kelengkapan['total'] }} terisi.@if(!empty($kelengkapan['kurang'])) Kurang: {{ implode(', ', $kelengkapan['kurang']) }}.@endif</p>
    <p style="margin:0"><a class="card-link" href="{{ route('akun.profil') }}">Lengkapi profil @include('partials.ikon-panah', ['jenis' => 'kanan'])</a></p>
  </article>

  <article class="panel akun-kartu">
    <span class="badge">Skor Kesiapan</span>
    <h2>Kesiapan Keuangan Syariah</h2>
    @if($skorTerakhir)
      <p class="akun-angka">{{ (int) $skorTerakhir->skor }}<small> / 100</small></p>
      <p class="muted" style="margin:0">
        {{ $skorTerakhir->kategori }} · dihitung {{ $skorTerakhir->created_at?->translatedFormat('j F Y') }}.
        @if($selisih !== null)
          @if($selisih > 0) Naik {{ $selisih }} poin dari sebelumnya.
          @elseif($selisih < 0) Turun {{ abs($selisih) }} poin dari sebelumnya.
          @else Sama dengan sebelumnya.
          @endif
        @endif
      </p>
      @if($skorRiwayat->count() > 1)
        <div class="akun-tren" aria-label="Tren skor kesiapan terakhir">
          @foreach($skorRiwayat as $s)
            <span class="akun-tren-bar" style="height:{{ max(8, (int) $s->skor) }}%" title="{{ (int) $s->skor }}"></span>
          @endforeach
        </div>
        <p class="muted" style="margin:0">Tren {{ $skorRiwayat->count() }} perhitungan terakhir.</p>
      @endif
    @else
      <p class="muted">Belum ada skor tersimpan. Hitung skor kesiapan untuk melihat posisi dan peta jalan Anda.</p>
    @endif
    <p style="margin:0"><a class="card-link" href="{{ route('skor.index') }}">Hitung skor kesiapan @include('partials.ikon-panah', ['jenis' => 'kanan'])</a></p>
  </article>

  <article class="panel akun-kartu">
    <span class="badge">Zakat</span>
    <h2>Riwayat Zakat Anda</h2>
    <p class="akun-angka">{{ $zakatJumlah }}<small> hitungan</small></p>
    <ul class="akun-rincian">
      <li><span>Total zakat tercatat</span><strong>Rp {{ number_format($zakatTotal, 0, ',', '.') }}</strong></li>
      @if($zakatTerakhir)
        <li><span>Terakhir dihitung</span><strong>{{ $zakatTerakhir->created_at?->translatedFormat('j F Y') }}</strong></li>
        <li><span>Jenis terakhir</span><strong>{{ ucfirst($zakatTerakhir->jenis ?? '-') }}</strong></li>
      @endif
    </ul>
    <p style="margin:0"><a class="card-link" href="{{ route('zakat.index') }}">Hitung zakat @include('partials.ikon-panah', ['jenis' => 'kanan'])</a></p>
  </article>

  <article class="panel akun-kartu">
    <span class="badge">Haul</span>
    <h2>Pengingat Haul Zakat</h2>
    @if($haul)
      @if($haul['sisa_hari'] > 0)
        <p class="akun-angka">{{ $haul['sisa_hari'] }}<small> hari lagi</small></p>
      @elseif($haul['sisa_hari'] === 0)
        <p class="akun-angka">Hari ini</p>
      @else
        <p class="akun-angka">{{ abs($haul['sisa_hari']) }}<small> hari terlewat</small></p>
      @endif
      <ul class="akun-rincian">
        <li><span>Jatuh tempo</span><strong>{{ $haul['jatuh_tempo_teks'] }}@if(!empty($haul['jatuh_tempo_hijriah'])) ({{ $haul['jatuh_tempo_hijriah'] }})@endif</strong></li>
        <li><span>Status</span><strong>{{ $haul['wajib'] ? 'Wajib zakat' : 'Belum mencapai nisab' }}</strong></li>
        @if($haul['wajib'])<li><span>Zakat</span><strong>Rp {{ number_format($haul['zakat'], 0, ',', '.') }}</strong></li>@endif
      </ul>
    @else
      <p class="muted">Pengingat haul belum diatur. Tetapkan tanggal mulai haul agar jatuh temponya terpantau.</p>
    @endif
    <p style="margin:0"><a class="card-link" href="{{ route('kalender.index') }}">Atur pengingat haul @include('partials.ikon-panah', ['jenis' => 'kanan'])</a></p>
  </article>

  <article class="panel akun-kartu">
    <span class="badge">Keamanan</span>
    <h2>Kata Sandi</h2>
    <p class="akun-angka">{{ $passwordInfo['sisa'] }}<small> kesempatan tersisa</small></p>
    <ul class="akun-rincian">
      <li><span>Batas ubah kata sandi</span><strong>{{ $passwordInfo['maks'] }} kali / {{ $passwordInfo['jendela_hari'] }} hari</strong></li>
      <li><span>Sudah diubah</span><strong>{{ $passwordInfo['terpakai'] }} kali</strong></li>
      @if(!empty($passwordInfo['terakhir_teks']))<li><span>Terakhir diubah</span><strong>{{ $passwordInfo['terakhir_teks'] }}</strong></li>@endif
      @if(!empty($passwordInfo['boleh_lagi_teks']))<li><span>Boleh ubah lagi</span><strong>{{ $passwordInfo['boleh_lagi_teks'] }}</strong></li>@endif
    </ul>
    <p style="margin:0"><a class="card-link" href="{{ route('akun.pengaturan') }}">Kelola pengaturan akun @include('partials.ikon-panah', ['jenis' => 'kanan'])</a></p>
  </article>
</section>
</div>
</div>
@endsection
