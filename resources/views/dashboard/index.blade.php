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
        ['route' => 'zakat.index', 'ikon' => 'kalkulator', 'judul' => 'Kalkulator Zakat', 'teks' => 'Hitung zakat mal, penghasilan, dan perdagangan berdasarkan nisab terkini.'],
        ['route' => 'skor.index', 'ikon' => 'akun', 'judul' => 'Skor Kesiapan', 'teks' => 'Ukur kesiapan keuangan syariah Anda dan terima peta jalan perbaikannya.'],
        ['route' => 'radar.index', 'ikon' => 'bintang', 'judul' => 'Radar Harian', 'teks' => 'Pantau pergerakan dan kabar terbaru ekosistem ekonomi syariah.'],
        ['route' => 'jejak.index', 'ikon' => 'beranda', 'judul' => 'Jejak Ponorogo–Madiun', 'teks' => 'Jelajahi jejak dan potensi ekonomi syariah di wilayah Anda.'],
        ['route' => 'simulasi.index', 'ikon' => 'keuangan', 'judul' => 'Simulasi Akad', 'teks' => 'Bandingkan murabahah, mudharabah, musyarakah, dan ijarah secara interaktif.'],
        ['route' => 'tanya.index', 'ikon' => 'edukasi', 'judul' => 'Tanya Syariah', 'teks' => 'Temukan jawaban atas pertanyaan seputar keuangan dan muamalah syariah.'],
        ['route' => 'faraid.index', 'ikon' => 'kalkulator', 'judul' => 'Kalkulator Faraid', 'teks' => 'Hitung pembagian waris menurut ketentuan faraid dengan runtut.'],
        ['route' => 'kalender.index', 'ikon' => 'bintang', 'judul' => 'Kalender Syariah', 'teks' => 'Penanggalan Hijriah, hari penting Islam, dan pengingat haul zakat.'],
        ['route' => 'halal.panduan', 'ikon' => 'pasar', 'judul' => 'Panduan Sertifikasi Halal', 'teks' => 'Langkah dan syarat pengajuan sertifikasi halal bagi produk Anda.'],
        ['route' => 'umkm-halal.index', 'ikon' => 'pasar', 'judul' => 'UMKM Halal Lokal', 'teks' => 'Direktori UMKM halal Ponorogo–Madiun dan peluang kemitraannya.'],
        ['route' => 'lembaga.index', 'ikon' => 'lembaga', 'judul' => 'Direktori Lembaga', 'teks' => 'MUI, BSI, BAZNAS, BPJPH, KNEKS, dan seluruh lembaga ekosistem syariah.'],
        ['route' => 'edukasi.index', 'ikon' => 'edukasi', 'judul' => 'Edukasi', 'teks' => 'Materi akad dan fatwa DSN-MUI untuk memperdalam literasi syariah.'],
        ['route' => 'keuangan.index', 'ikon' => 'keuangan', 'judul' => 'Keuangan Syariah', 'teks' => 'Perbankan, pembiayaan, dan simulasi murabahah dalam satu halaman.'],
        ['route' => 'ziswaf.index', 'ikon' => 'ziswaf', 'judul' => 'ZISWAF', 'teks' => 'Salurkan zakat, infak, sedekah, dan wakaf lewat BAZNAS, LAZNAS, dan BWI.'],
        ['route' => 'pasar.index', 'ikon' => 'pasar', 'judul' => 'Pasar Halal & UMKM', 'teks' => 'Pasar modal syariah, produk halal, dan penguatan UMKM.'],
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

<section class="panel">
  <div class="dash-top">
    <div class="dash-top-main">
      @include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar'])
      <div class="dash-top-teks">
        <h1 class="page-title" style="margin:0">Assalamu'alaikum, {{ $user->name ?? 'Pengguna' }}</h1>
        @if($user->memberIdLabel())<p class="akun-id">{{ $user->memberIdLabel() }}</p>@endif
        @if(!empty($user->bio))<p class="akun-bio">{{ $user->bio }}</p>@endif
        <p class="muted dash-meta" style="margin-bottom:0">
          @if(!empty($user->city))<span>{{ $user->city }}</span>@endif
          @if(!empty($user->email))<span>{{ $user->email }}</span>@endif
          @if(!empty($user->created_at))<span>Anggota sejak {{ $user->created_at->translatedFormat('d F Y') }}</span>@endif
        </p>
      </div>
    </div>
    <form class="dash-logout" method="post" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-outline-dark" type="submit">Keluar dari Akun</button>
    </form>
  </div>
</section>

@include('partials.akun-nav')

<section class="dash-grid-2" aria-label="Ringkasan pribadi">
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
    <p style="margin:18px 0 0"><a class="card-link" href="{{ route('zakat.index') }}">Hitung zakat baru →</a></p>
  @endif
</section>

<h2 class="section-title">Akses Cepat Semua Fitur</h2>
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

<section class="panel dash-bawah">
  <div>
    <h2 style="margin-bottom:4px">Akun Anda</h2>
    <p class="muted" style="margin:0">
      {{ $user->name ?? 'Pengguna' }}@if(!empty($user->email)) · {{ $user->email }}@endif
      @if(!empty($user->created_at)) · Anggota sejak {{ $user->created_at->translatedFormat('d F Y') }}@endif
    </p>
  </div>
  <form method="post" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-outline-dark" type="submit">Keluar dari Akun</button>
  </form>
</section>

<section class="panel" aria-label="Hapus akun">
  <h2 style="margin-bottom:4px">Hapus Akun</h2>
  <p class="muted">Menghapus akun akan menghapus data pribadi Anda di portal ini, termasuk riwayat zakat, skor kesiapan, dan pengingat haul. Tindakan ini tidak dapat dibatalkan.</p>
  @error('password')<div class="alert alert-error" role="alert">{{ $message }}</div>@enderror
  <form method="post" action="{{ route('account.destroy') }}" class="form" onsubmit="return confirm('Hapus akun beserta seluruh data pribadi Anda?');">
    @csrf
    <label>Konfirmasi kata sandi
      <input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi Anda">
    </label>
    <button class="btn btn-outline-dark" type="submit">Hapus Akun Saya</button>
  </form>
</section>
@endsection
