@extends('layouts.app')
@section('title', 'Profil — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', [
    'jejak' => [['label' => 'Beranda', 'url' => route('home')], ['label' => 'Akun', 'url' => route('dashboard')], ['label' => 'Profil', 'url' => null]],
    'kembali' => ['label' => 'Kembali ke Dashboard', 'url' => route('dashboard')],
])
<div class="akun-shell">
@include('partials.akun-side')
<div class="akun-utama">
  <header class="akun-judul">
    <p class="akun-eyebrow">Akun Saya</p>
    <h1 class="page-title">Profil</h1>
    <p class="lead">Nama, bio, kota, dan foto yang tampil di dashboard Anda.</p>
  </header>
  <section class="panel akun-panel">
    @if($errors->any())
      <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ route('akun.profil.update') }}" class="form akun-form" enctype="multipart/form-data">
      @csrf
      <div class="akun-foto-baris">
        @include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar akun-avatar-pratinjau'])
        <label class="akun-unggah">Foto Profil
          <input type="file" name="foto" id="foto-input" accept="image/jpeg,image/png,image/webp">
          <small>JPG, PNG, atau WebP, maksimal 2 MB. Foto dipotong persegi dan diperkecil otomatis.</small>
        </label>
      </div>
      <input type="hidden" name="avatar_data" id="avatar-data">
      <div class="akun-form-grid">
        <label>Nama
          <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name">
        </label>
        <label>Kota
          <input type="text" name="city" value="{{ old('city', $user->city) }}" maxlength="80" autocomplete="address-level2" placeholder="Mis. Ponorogo">
        </label>
      </div>
      <label>Bio Singkat
        <input type="text" name="bio" value="{{ old('bio', $user->bio) }}" maxlength="160" placeholder="Mis. Mahasiswa Ekonomi Syariah, Ponorogo">
        <small>Maksimal 160 karakter.</small>
      </label>
      <div class="akun-form-aksi">
        <button class="btn btn-primary" type="submit">Simpan Profil</button>
        @if($user->avatarUrl())
          <button class="btn btn-outline-dark" type="submit" form="hapus-foto">Hapus Foto</button>
        @endif
      </div>
    </form>
    @if($user->avatarUrl())
      <form id="hapus-foto" method="post" action="{{ route('akun.foto.hapus') }}" onsubmit="return confirm('Hapus foto profil Anda?');">@csrf</form>
    @endif
  </section>
</div>
</div>
<script>
// Perkecil foto di peramban menjadi JPEG persegi 256x256 sebelum
// dikirim, agar unggahan ringan dan tersimpan terkompresi.
(function () {
  var input = document.getElementById('foto-input');
  var hidden = document.getElementById('avatar-data');
  if (!input || !hidden) return;
  input.addEventListener('change', function () {
    hidden.value = '';
    var file = input.files && input.files[0];
    if (!file) return;
    var url = URL.createObjectURL(file);
    var img = new Image();
    img.onload = function () {
      try {
        var sisi = Math.min(img.naturalWidth, img.naturalHeight);
        var canvas = document.createElement('canvas');
        canvas.width = 256; canvas.height = 256;
        var ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, 256, 256);
        ctx.drawImage(img, (img.naturalWidth - sisi) / 2, (img.naturalHeight - sisi) / 2, sisi, sisi, 0, 0, 256, 256);
        hidden.value = canvas.toDataURL('image/jpeg', 0.82);
        document.querySelectorAll('.akun-avatar-pratinjau').forEach(function (el) {
          if (el.tagName === 'IMG') { el.src = hidden.value; }
        });
      } catch (e) { /* server tetap memproses berkas aslinya */ }
      URL.revokeObjectURL(url);
    };
    img.src = url;
  });
})();
</script>
@endsection
