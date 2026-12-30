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
    <a class="btn btn-outline" href="#kontak">Hubungi Kami</a>
  </div>
</section>

<h2 class="section-title">Mengapa Bermitra dengan Kami</h2>
<div class="grid grid-3">
  <article class="card"><h3>Audiens Tepat</h3><p>Pembaca yang memang mencari keuangan syariah, zakat, sertifikasi halal, dan UMKM halal — bukan lalu lintas acak.</p></article>
  <article class="card"><h3>Akar Lokal, Jangkauan Nasional</h3><p>Berbasis Ponorogo–Madiun dengan data lembaga nasional: MUI, BSI, BAZNAS, BPJPH, KNEKS, dan lainnya.</p></article>
  <article class="card"><h3>Kepercayaan Terjaga</h3><p>Setiap sponsor berlabel jelas dan melewati kebijakan iklan halal. Kepercayaan pembaca adalah aset utama kami dan Anda.</p></article>
</div>

<h2 class="section-title">Bentuk Kerja Sama yang Terbuka</h2>
<div class="grid grid-3">
  <article class="card">
    <span class="badge">Sponsor</span>
    <h3>Ruang Sponsor Berlabel</h3>
    <p>Penempatan sponsor yang rapi dan berlabel jelas untuk produk serta layanan halal, disesuaikan dengan kebutuhan dan audiens yang ingin Anda jangkau.</p>
  </article>
  <article class="card">
    <span class="badge">UMKM &amp; Lembaga</span>
    <h3>Profil dan Program Bersama</h3>
    <p>Profil UMKM halal atau lembaga, konten edukasi bersama yang berdalil, serta program literasi dan pendampingan yang bermanfaat bagi masyarakat.</p>
  </article>
  <article class="card">
    <span class="badge">Pendampingan</span>
    <h3>Pendampingan dan Pelatihan</h3>
    <p>Pendampingan awal sertifikasi halal dan pelatihan ekonomi syariah untuk UMKM, sekolah, pesantren, komunitas, dan lembaga.</p>
  </article>
</div>

<section class="panel" aria-labelledby="judul-kemitraan-berbayar">
  <h2 id="judul-kemitraan-berbayar">Kemitraan Berbayar</h2>
  <p>Dengan hormat, kami membuka kemitraan berbayar bagi UMKM, lembaga, dan brand halal yang ingin tumbuh bersama Ekosistem Ekonomi Syariah. Kami tidak menetapkan paket dan harga yang seragam karena setiap pengajuan memiliki kebutuhan, cakupan, dan durasi yang berbeda.</p>
  <p>Bentuk kerja sama, penempatan, jadwal tayang, serta nilai kemitraan akan dibahas langsung berdasarkan pengajuan Anda dan disepakati bersama sebelum kerja sama dimulai. Silakan sampaikan kebutuhan Anda melalui email, WhatsApp, atau formulir pengajuan resmi di halaman ini. Kami tidak menjanjikan angka penjualan; yang kami jaga adalah penempatan yang rapi, label yang jujur, dan audiens yang tepat.</p>
</section>

<section class="panel" aria-labelledby="judul-kebijakan">
  <h2 id="judul-kebijakan">Kebijakan Iklan Halal</h2>
  <div class="grid grid-3">
    <div class="prinsip-item"><h3>Yang Kami Terima</h3><p>Produk dan layanan halal: UMKM halal, lembaga keuangan syariah berizin, pendidikan, buku, dan layanan yang bermanfaat.</p></div>
    <div class="prinsip-item"><h3>Yang Kami Tolak</h3><p>Judi dan taruhan, pinjaman ribawi dan pinjol ilegal, produk tidak halal, investasi bodong, dan klaim keuntungan pasti.</p></div>
    <div class="prinsip-item"><h3>Label yang Jujur</h3><p>Setiap iklan berlabel “Sponsor”. Konten edukasi tidak dijual dan tidak diubah oleh sponsor.</p></div>
  </div>
</section>

<section class="panel" id="kontak" aria-labelledby="judul-kontak">
  <h2 id="judul-kontak">Hubungi Kami</h2>
  @if($kontakEmail || $kontakWhatsappUrl)
    <p class="muted">Untuk kemitraan berbayar, silakan hubungi kami melalui kontak berikut. Ceritakan kebutuhan Anda, lalu bentuk dan nilai kerja sama akan kita bahas serta sepakati bersama.</p>
    <div class="hero-actions">
      @if($kontakEmail)
        <a class="btn btn-primary" href="mailto:{{ $kontakEmail }}?subject={{ rawurlencode('Pengajuan kemitraan berbayar — Ekosistem Ekonomi Syariah') }}">Email: {{ $kontakEmail }}</a>
      @endif
      @if($kontakWhatsappUrl)
        <a class="btn btn-gold" href="{{ $kontakWhatsappUrl }}" target="_blank" rel="noopener">WhatsApp: {{ $kontakWhatsapp }}</a>
      @endif
    </div>
  @else
    <p class="muted">Untuk kemitraan berbayar, silakan sampaikan pengajuan Anda melalui formulir resmi di bawah ini. Kontak langsung melalui email dan WhatsApp akan ditampilkan di halaman ini setelah diatur oleh pemilik portal.</p>
  @endif
</section>

<section class="panel" id="ajukan" aria-labelledby="judul-ajukan">
  <h2 id="judul-ajukan">Ajukan Kerja Sama</h2>
  <p class="muted">Isi formulir singkat ini sebagai jalur pengajuan resmi. Pengajuan Anda diterima pemilik portal, lalu kami hubungi melalui kontak yang Anda cantumkan untuk membahas bentuk dan kesepakatan kerja samanya.</p>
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
      <label>Bentuk Kerja Sama yang Diajukan
        <select name="jenis" required>
          @foreach($jenisKerjaSama as $jenis)
            <option value="{{ $jenis }}" @selected(old('jenis') === $jenis)>{{ $jenis }}</option>
          @endforeach
        </select>
      </label>
    </div>
    <label>Ceritakan Kebutuhan Anda
      <textarea name="pesan" maxlength="1000" placeholder="Produk/layanan Anda, kebutuhan kerja sama, target pembaca, dan durasi yang diinginkan">{{ old('pesan') }}</textarea>
    </label>
    <label class="check">
      <input type="checkbox" name="setuju" value="1" required>
      <span>Produk/layanan kami halal dan kami menyetujui kebijakan iklan halal portal ini.</span>
    </label>
    <button class="btn btn-primary" type="submit">Kirim Pengajuan</button>
  </form>
</section>
@endsection
