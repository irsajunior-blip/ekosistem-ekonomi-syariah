@extends('layouts.app')
@section('title', 'Dashboard — Ekosistem Ekonomi Syariah')
@section('content')
@php
    $dbReady = $dbReady ?? false;
    $skor = $skor ?? null;
    $haul = $haul ?? null;
    $riwayat = $riwayat ?? collect();
    $adaRiwayat = is_object($riwayat) && method_exists($riwayat, 'isNotEmpty') ? $riwayat->isNotEmpty() : ! empty($riwayat);
    $fitur = [
        ['route' => 'zakat.index', 'ikon' => 'kalkulator', 'judul' => 'Kalkulator Zakat', 'teks' => 'Hitung zakat Anda berdasarkan nisab terkini.'],
        ['route' => 'skor.index', 'ikon' => 'akun', 'judul' => 'Skor Kesiapan', 'teks' => 'Ukur kesiapan keuangan syariah Anda.'],
        ['route' => 'radar.index', 'ikon' => 'bintang', 'judul' => 'Radar Harian', 'teks' => 'Kabar terbaru ekosistem ekonomi syariah.'],
        ['route' => 'tanya.index', 'ikon' => 'edukasi', 'judul' => 'Tanya Syariah', 'teks' => 'Jawaban berdalil untuk pertanyaan Anda.'],
        ['route' => 'edukasi.index', 'ikon' => 'edukasi', 'judul' => 'Edukasi', 'teks' => 'Materi ekonomi syariah yang singkat dan jelas.'],
        ['route' => 'lembaga.index', 'ikon' => 'lembaga', 'judul' => 'Lembaga', 'teks' => 'MUI, BSI, BAZNAS, dan lembaga lainnya.'],
    ];
@endphp
<style>
.dash-top{display:flex;gap:20px;align-items:center;flex-wrap:wrap}
.dash-top-main{display:flex;gap:18px;align-items:center;flex:1 1 320px;min-width:0;max-width:100%}
.dash-top-teks{flex:1 1 auto;min-width:0}
.dash-top-main h1{font-size:clamp(1.45rem,6.8vw,2.7rem);overflow-wrap:break-word;text-wrap:balance}
.dash-meta span{overflow-wrap:anywhere}
@media (max-width:560px){.dash-top{gap:14px}.dash-top-main{gap:14px;flex-basis:100%}}
.dash-meta{display:flex;gap:6px 18px;flex-wrap:wrap;margin-top:6px}
.dash-logout{flex:none}
.dash-grid-2{display:grid;grid-template-columns:1fr;gap:20px;margin:22px 0}
.dash-kartu{margin:0;display:flex;flex-direction:column}
.dash-kartu h2{margin-bottom:4px}
.dash-kartu .dash-aksi{margin-top:auto;padding-top:18px;display:flex;gap:12px;flex-wrap:wrap}
.dash-angka-besar{font-size:3rem;font-weight:800;line-height:1;color:var(--zamrud-900)}
.dash-angka-besar small{font-size:1.05rem;font-weight:700;color:var(--muted)}
.dash-skor-baris{display:flex;align-items:flex-end;gap:16px;flex-wrap:wrap;margin:14px 0 6px}
.dash-progress{height:10px;border-radius:5px;background:var(--zamrud-100);overflow:hidden;margin:14px 0 8px}
.dash-progress>span{display:block;height:100%;border-radius:5px;background:var(--zamrud-700)}
.dash-rincian{margin:14px 0 0;padding:0;list-style:none}
.dash-rincian li{display:flex;justify-content:space-between;gap:18px;padding:9px 0;border-bottom:1px dashed var(--garis)}
.dash-rincian li:last-child{border-bottom:none}
.dash-rincian span{color:var(--muted)}
.dash-rincian strong{text-align:right;color:var(--zamrud-950);overflow-wrap:break-word}
.dash-kosong{color:var(--tinta-2);margin:10px 0 0}
.dash-quick{grid-template-columns:repeat(auto-fill,minmax(215px,1fr))}
.dash-quick .quick-card{padding:22px}
.dash-quick .card-icon{width:50px;height:50px;border-radius:14px;margin-bottom:13px}
.dash-quick h3{font-size:1.05rem;margin-bottom:5px}
.dash-quick p{font-size:.94rem}
.dash-status{display:flex;gap:12px;align-items:flex-start;margin:0}
.dash-status-dot{flex:none;width:10px;height:10px;border-radius:50%;background:var(--emas-500);margin-top:8px}
.dash-bawah{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
@media (min-width:860px){.dash-grid-2{grid-template-columns:1fr 1fr}}
</style>

<div class="akun-shell">
@include('partials.akun-side')
<div class="akun-utama">
  <header class="akun-judul">
    <h1 class="page-title">Assalamu'alaikum, {{ $user->name ?? 'Pengguna' }}</h1>
    <p class="lead">Ini ringkasan akun Anda. Semua yang penting ada di halaman ini.</p>
  </header>
  @isset($ringkasanAnggota)
  <section class="panel akun-panel akun-admin panel-anggota" aria-label="Jumlah anggota terdaftar">
    <h2>Anggota terdaftar</h2>
    <p class="muted panel-anggota-teks">Panel khusus pemilik. ID Unique menunjukkan urutan anggota yang sudah daftar.</p>
    <div class="anggota-statistik">
      <div class="anggota-stat"><strong>{{ $ringkasanAnggota['total'] }}</strong><span>Total anggota</span></div>
      <div class="anggota-stat"><strong>{{ $ringkasanAnggota['terverifikasi'] }}</strong><span>Terverifikasi</span></div>
      <div class="anggota-stat"><strong>{{ $ringkasanAnggota['belum_terverifikasi'] }}</strong><span>Belum terverifikasi</span></div>
      <div class="anggota-stat"><strong>{{ $ringkasanAnggota['google'] }}</strong><span>Login Google</span></div>
    </div>
    <p class="panel-anggota-aksi"><a class="btn btn-primary" href="{{ route('dashboard.anggota') }}">Lihat Daftar Anggota</a></p>
  </section>
  @endisset
  @isset($pengajuanKerjaSama)
  <section class="panel akun-panel akun-admin" aria-label="Pengajuan sponsor masuk">
    <h2>Pengajuan sponsor masuk</h2>
    @if($pengajuanKerjaSama->isEmpty())
      <p class="muted" style="margin:0">Belum ada yang mengajukan jadi sponsor. Kalau ada yang mengisi formulir di halaman <a href="{{ route('kerja-sama.index') }}">Kerja Sama</a>, namanya akan muncul di sini.</p>
    @else
      <ul class="akun-rincian">
        @foreach($pengajuanKerjaSama as $k)
          <li><span>{{ $k->nama }} · {{ $k->usaha }} · {{ $k->paket }}</span><strong>{{ $k->kontak }}</strong></li>
        @endforeach
      </ul>
    @endif
  </section>
  @endisset


<section class="panel akun-panel" aria-label="Ringkasan akun saya">
  <h2>Ringkasan akun saya</h2>
  <ul class="akun-rincian">
    @if(!empty($ringkasan['kelengkapan']))
    <li><span>Profil terisi</span><strong>{{ $ringkasan['kelengkapan']['persen'] }}%@if(!empty($ringkasan['kelengkapan']['kurang'])) · kurang {{ implode(', ', $ringkasan['kelengkapan']['kurang']) }}@endif</strong></li>
    @endif
    @if(!empty($ringkasan['anggota_sejak']))
    <li><span>Anggota sejak</span><strong>{{ $ringkasan['anggota_sejak'] }}</strong></li>
    @endif
    <li><span>Hitungan zakat tersimpan</span><strong>{{ $ringkasan['zakat_jumlah'] ?? 0 }} kali · total Rp {{ number_format($ringkasan['zakat_total'] ?? 0, 0, ',', '.') }}</strong></li>
    <li><span>Kesempatan ubah kata sandi</span><strong>{{ $ringkasan['password_sisa'] ?? 3 }} kali lagi bulan ini</strong></li>
  </ul>
</section>

<section class="dash-grid-2" aria-label="Skor dan pengingat haul">
  <article class="panel dash-kartu">
    <span class="badge">Skor Kesiapan</span>
    <h2>Kesiapan Keuangan Syariah</h2>
    @if(!empty($skor) && isset($skor['skor']))
      <div class="dash-skor-baris">
        <span class="dash-angka-besar">{{ $skor['skor'] }}<small> / 100</small></span>
        @if(!empty($skor['kategori']))<span class="badge" style="margin-bottom:6px">{{ $skor['kategori'] }}</span>@endif
      </div>
      <div class="dash-progress" role="img" aria-label="Skor kesiapan {{ $skor['skor'] }} dari 100">
        <span style="width:{{ max(0, min(100, (int) $skor['skor'])) }}%"></span>
      </div>
      <p class="muted" style="margin:0">
        @if(!empty($skor['dihitung_pada']))Terakhir dihitung {{ $skor['dihitung_pada'] }}.@endif
        @if(isset($skor['selisih']) && $skor['selisih'] !== null)
          @if($skor['selisih'] > 0) Naik {{ $skor['selisih'] }} poin dari perhitungan sebelumnya.
          @elseif($skor['selisih'] < 0) Turun {{ abs($skor['selisih']) }} poin dari perhitungan sebelumnya.
          @else Sama dengan perhitungan sebelumnya.
          @endif
        @endif
      </p>
      <div class="dash-aksi">
        <a class="btn btn-primary" href="{{ route('skor.index') }}">Lihat Peta Jalan</a>
        <a class="btn btn-outline-dark" href="{{ route('skor.index') }}">Hitung Ulang</a>
      </div>
    @else
      <p class="dash-kosong">Anda belum menghitung skor kesiapan. Jawab pertanyaan singkat seputar praktik keuangan syariah Anda, lalu terima skor beserta peta jalan perbaikan yang terurut dari langkah paling berdampak.</p>
      <div class="dash-aksi">
        <a class="btn btn-primary" href="{{ route('skor.index') }}">Hitung Skor Kesiapan</a>
      </div>
    @endif
  </article>

  <article class="panel dash-kartu">
    <span class="badge">Pengingat Haul</span>
    <h2>Jatuh Tempo Haul Zakat</h2>
    @if(!empty($haul) && isset($haul['sisa_hari']))
      <div class="dash-skor-baris">
        @if($haul['sisa_hari'] > 0)
          <span class="dash-angka-besar">{{ $haul['sisa_hari'] }}<small> hari lagi</small></span>
        @elseif($haul['sisa_hari'] === 0)
          <span class="dash-angka-besar">Hari ini</span>
        @else
          <span class="dash-angka-besar">{{ abs($haul['sisa_hari']) }}<small> hari terlewat</small></span>
        @endif
        @if(isset($haul['wajib']) && $haul['wajib'] !== null)
          <span class="badge" style="margin-bottom:6px">{{ $haul['wajib'] ? 'Wajib zakat' : 'Belum mencapai nisab' }}</span>
        @endif
      </div>
      <ul class="dash-rincian">
        @if(!empty($haul['jatuh_tempo_teks']))
          <li><span>Jatuh tempo</span><strong>{{ $haul['jatuh_tempo_teks'] }}@if(!empty($haul['jatuh_tempo_hijriah'])) ({{ $haul['jatuh_tempo_hijriah'] }})@endif</strong></li>
        @endif
        @if(!empty($haul['mulai_teks']))
          <li><span>Haul dimulai</span><strong>{{ $haul['mulai_teks'] }}@if(!empty($haul['mulai_hijriah'])) ({{ $haul['mulai_hijriah'] }})@endif</strong></li>
        @endif
        @if(isset($haul['harta']) && $haul['harta'] !== null)
          <li><span>Nilai harta</span><strong>Rp {{ number_format((float) $haul['harta'], 0, ',', '.') }}</strong></li>
        @endif
        @if(isset($haul['nisab']) && $haul['nisab'] !== null)
          <li><span>Nisab saat diatur</span><strong>Rp {{ number_format((float) $haul['nisab'], 0, ',', '.') }}</strong></li>
        @endif
        @if(!empty($haul['wajib']) && isset($haul['zakat']) && $haul['zakat'] !== null)
          <li><span>Zakat yang wajib dikeluarkan</span><strong>Rp {{ number_format((float) $haul['zakat'], 0, ',', '.') }}</strong></li>
        @endif
      </ul>
      <div class="dash-aksi">
        <a class="btn btn-primary" href="{{ route('kalender.index') }}">Kelola Pengingat Haul</a>
        <a class="btn btn-outline-dark" href="{{ route('zakat.index') }}">Hitung Zakat</a>
      </div>
    @else
      <p class="dash-kosong">Pengingat haul belum diatur. Tetapkan tanggal mulai haul dan nilai harta Anda di Kalender Syariah, dan jatuh tempo beserta perkiraan zakatnya akan terpantau dari dashboard ini.</p>
      <div class="dash-aksi">
        <a class="btn btn-primary" href="{{ route('kalender.index') }}">Atur Pengingat Haul</a>
      </div>
    @endif
  </article>
</section>

<h2 class="section-title">Riwayat Hitungan Zakat</h2>
<section class="panel">
  @if(! $adaRiwayat)
    <p class="muted" style="margin:0">Belum ada hitungan tersimpan. <a href="{{ route('zakat.index') }}">Hitung zakat pertama Anda</a>, hasilnya akan muncul di sini.</p>
  @else
    <div style="overflow-x:auto">
    <table class="table">
      <tr><th>Tanggal</th><th>Jenis</th><th>Dasar</th><th>Status</th><th>Zakat</th></tr>
      @foreach($riwayat as $r)
      <tr>
        <td>{{ $r->created_at?->translatedFormat('d M Y') }}</td>
        <td>{{ ucfirst($r->jenis ?? '-') }}</td>
        <td>Rp {{ number_format((float) ($r->dasar ?? 0), 0, ',', '.') }}</td>
        <td>{{ !empty($r->wajib) ? 'Wajib zakat' : 'Belum wajib' }}</td>
        <td><strong>Rp {{ number_format((float) ($r->zakat ?? 0), 0, ',', '.') }}</strong></td>
      </tr>
      @endforeach
    </table>
    </div>
    <p style="margin:18px 0 0"><a class="card-link" href="{{ route('zakat.index') }}">Hitung zakat baru</a></p>
  @endif
</section>

<h2 class="section-title">Menu utama</h2>
<section class="quick-grid dash-quick">
  @foreach($fitur as $f)
    @if(\Illuminate\Support\Facades\Route::has($f['route']))
  <a class="quick-card" href="{{ route($f['route']) }}">
    <div class="card-icon">@include('partials.ikon', ['nama' => $f['ikon']])</div>
    <h3>{{ $f['judul'] }}</h3>
    <p>{{ $f['teks'] }}</p>
  </a>
    @endif
  @endforeach
</section>

</div>
</div>
@endsection
