@extends('layouts.app')
@section('title', 'Kerja Sama & Sponsor — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', ['jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kerja Sama & Sponsor', 'url' => null]], 'kembali' => null])

<section class="hero" aria-labelledby="judul-kerja-sama">
  <p class="hero-eyebrow">Kerja Sama &amp; Sponsor</p>
  <h1 id="judul-kerja-sama">Tumbuh Bersama Ekosistem Ekonomi Syariah</h1>
  <p>Portal literasi dan infrastruktur ekonomi syariah daerah Ponorogo–Madiun: direktori 25 lembaga, radar harian, skor kesiapan personal, jejak lokal, direktori UMKM halal, dan edukasi berdalil. Ruang sponsor kami terbatas, berlabel jelas, dan hanya untuk produk serta layanan halal.</p>
  <div class="hero-actions">
    <a class="btn btn-gold" href="#ajukan">Ajukan Kerja Sama</a>
    <a class="btn btn-outline" href="#paket">Lihat Paket Sponsor</a>
  </div>
</section>

<h2 class="section-title">Mengapa Bermitra dengan Kami</h2>
<div class="grid grid-3">
  <article class="card"><h3>Audiens Tepat</h3><p>Pembaca yang memang mencari keuangan syariah, zakat, sertifikasi halal, dan UMKM halal — bukan lalu lintas acak.</p></article>
  <article class="card"><h3>Akar Lokal, Jangkauan Nasional</h3><p>Berbasis Ponorogo–Madiun dengan data lembaga nasional: MUI, BSI, BAZNAS, BPJPH, KNEKS, dan lainnya.</p></article>
  <article class="card"><h3>Kepercayaan Terjaga</h3><p>Setiap sponsor berlabel jelas dan melewati kebijakan iklan halal. Kepercayaan pembaca adalah aset utama kami dan Anda.</p></article>
</div>

<h2 class="section-title" id="paket">Paket Sponsor</h2>
<div class="grid grid-3">
  <article class="card paket-card">
    <span class="badge">UMKM Lokal</span>
    <h3>UMKM Halal Lokal</h3>
    <p class="paket-harga">Mulai Rp150 ribu<small> / bulan</small></p>
    <ul class="layanan">
      <li>Profil usaha di direktori UMKM halal</li>
      <li>Slot sponsor di halaman UMKM halal lokal</li>
      <li>Pendampingan awal sertifikasi halal</li>
    </ul>
    <a class="card-link" href="#ajukan">Pilih paket ini →</a>
  </article>
  <article class="card paket-card paket-utama">
    <span class="badge">Paling Diminati</span>
    <h3>Lembaga &amp; Brand</h3>
    <p class="paket-harga">Mulai Rp500 ribu<small> / bulan</small></p>
    <ul class="layanan">
      <li>Slot sponsor beranda dan radar harian</li>
      <li>Konten edukasi bersama yang berdalil</li>
      <li>Laporan tayang dan klik berkala</li>
    </ul>
    <a class="card-link" href="#ajukan">Pilih paket ini →</a>
  </article>
  <article class="card paket-card">
    <span class="badge">Eksklusif</span>
    <h3>Sponsor Utama</h3>
    <p class="paket-harga">Kesepakatan khusus</p>
    <ul class="layanan">
      <li>Satu sponsor utama di seluruh portal</li>
      <li>Program bersama: pelatihan, pendampingan UMKM, literasi</li>
      <li>Penyebutan di materi dan kegiatan ekosistem</li>
    </ul>
    <a class="card-link" href="#ajukan">Diskusikan kebutuhan Anda →</a>
  </article>
</div>
<p class="muted">Harga pembuka masa awal dan dapat disesuaikan dengan cakupan tayang. Kami tidak menjanjikan angka penjualan; yang kami jaga adalah penempatan yang rapi, label yang jujur, dan audiens yang tepat.</p>

<section class="panel" aria-labelledby="judul-kebijakan">
  <h2 id="judul-kebijakan">Kebijakan Iklan Halal</h2>
  <div class="grid grid-3">
    <div class="prinsip-item"><h3>Yang Kami Terima</h3><p>Produk dan layanan halal: UMKM halal, lembaga keuangan syariah berizin, pendidikan, buku, dan layanan yang bermanfaat.</p></div>
    <div class="prinsip-item"><h3>Yang Kami Tolak</h3><p>Judi dan taruhan, pinjaman ribawi dan pinjol ilegal, produk tidak halal, investasi bodong, dan klaim keuntungan pasti.</p></div>
    <div class="prinsip-item"><h3>Label yang Jujur</h3><p>Setiap iklan berlabel “Sponsor”. Konten edukasi tidak dijual dan tidak diubah oleh sponsor.</p></div>
  </div>
</section>

<section class="panel" id="ajukan" aria-labelledby="judul-ajukan">
  <h2 id="judul-ajukan">Ajukan Kerja Sama</h2>
  <p class="muted">Isi formulir singkat ini. Pengajuan Anda masuk langsung ke pengelola portal dan kami hubungi melalui kontak yang Anda cantumkan.</p>
  @if($errors->any())
    <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  <form method="post" action="{{ route('kerja-sama.store') }}" class="form akun-form">
    @csrf
    <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
    <div class="akun-form-grid">
      <label>Nama Anda
        <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100" autocomplete="name" placeholder="Nama penanggung jawab">
      </label>
      <label>Nama Usaha / Lembaga
        <input type="text" name="usaha" value="{{ old('usaha') }}" required maxlength="150" placeholder="Mis. Keripik Bu Sari, Ponorogo">
      </label>
    </div>
    <div class="akun-form-grid">
      <label>Kontak (WhatsApp / Email)
        <input type="text" name="kontak" value="{{ old('kontak') }}" required maxlength="150" placeholder="Nomor WhatsApp atau email aktif">
      </label>
      <label>Paket yang Diminati
        <select name="paket" required>
          @foreach(['UMKM Lokal', 'Lembaga & Brand', 'Sponsor Utama', 'Lainnya'] as $paket)
            <option value="{{ $paket }}" @selected(old('paket') === $paket)>{{ $paket }}</option>
          @endforeach
        </select>
      </label>
    </div>
    <label>Ceritakan Kebutuhan Anda
      <textarea name="pesan" maxlength="1000" placeholder="Produk/layanan Anda, target pembaca, dan durasi yang diinginkan">{{ old('pesan') }}</textarea>
    </label>
    <label class="check">
      <input type="checkbox" name="setuju" value="1" required>
      <span>Produk/layanan kami halal dan kami menyetujui kebijakan iklan halal portal ini.</span>
    </label>
    <button class="btn btn-primary" type="submit">Kirim Pengajuan</button>
  </form>
</section>
@endsection
