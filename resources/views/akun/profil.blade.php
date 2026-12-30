@extends('layouts.app')
@section('title', 'Profil — Ekosistem Ekonomi Syariah')
@section('content')
@include('partials.breadcrumb', [
    'jejak' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Akun', 'url' => route('dashboard')],
        ['label' => 'Profil', 'url' => null],
    ],
    'kembali' => ['label' => 'Kembali ke Dashboard', 'url' => route('dashboard')],
])

<section class="panel akun-kepala">
  @include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar akun-avatar-besar'])
  <div class="akun-kepala-teks">
    <h1 class="page-title" style="margin:0">{{ $user->name }}</h1>
    @if($user->memberIdLabel())<p class="akun-id">{{ $user->memberIdLabel() }}</p>@endif
    @if(!empty($user->bio))<p class="akun-bio">{{ $user->bio }}</p>@endif
    <p class="muted akun-meta">
      @if(!empty($user->city))<span>{{ $user->city }}</span>@endif
      <span>{{ $user->email }}</span>
      @if(!empty($user->created_at))<span>Anggota sejak {{ $user->created_at->translatedFormat('d F Y') }}</span>@endif
      <span>{{ $user->hasVerifiedEmail() ? 'Email terverifikasi' : 'Email belum terverifikasi' }}</span>
    </p>
  </div>
</section>

@include('partials.akun-nav')

<section class="panel">
  <h2 style="margin-bottom:4px">Kelengkapan Profil</h2>
  <p class="muted" style="margin:0">{{ $kelengkapan['terisi'] }} dari {{ $kelengkapan['total'] }} terisi ({{ $kelengkapan['persen'] }}%).@if(!empty($kelengkapan['kurang'])) Lengkapi: {{ implode(', ', $kelengkapan['kurang']) }}.@else Profil Anda sudah lengkap.@endif</p>
  <div class="akun-progress" role="img" aria-label="Kelengkapan profil {{ $kelengkapan['persen'] }} persen">
    <span style="width:{{ $kelengkapan['persen'] }}%"></span>
  </div>
</section>

<section class="panel">
  <h2 style="margin-bottom:4px">Ubah Profil</h2>
  <p class="muted">Nama, bio singkat, kota, dan foto profil tampil di dashboard Anda. Foto diperkecil otomatis agar ringan.</p>
  @if($errors->any())
    <div class="alert alert-error" role="alert"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  <form method="post" action="{{ route('akun.profil.update') }}" class="form" enctype="multipart/form-data">
    @csrf
    <div class="akun-foto-baris">
      @include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar akun-avatar-pratinjau'])
      <label class="akun-foto-label">Foto Profil
        <input type="file" name="foto" id="foto-input" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG, atau WebP, maksimal 2 MB. Foto dipotong persegi dan diperkecil otomatis.</small>
      </label>
    </div>
    <input type="hidden" name="avatar_data" id="avatar-data">
    <label>Nama
      <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name">
    </label>
    <label>Bio Singkat
      <input type="text" name="bio" value="{{ old('bio', $user->bio) }}" maxlength="160" placeholder="Mis. Mahasiswa Ekonomi Syariah, Ponorogo">
      <small>Maksimal 160 karakter.</small>
    </label>
    <label>Kota
      <input type="text" name="city" value="{{ old('city', $user->city) }}" maxlength="80" autocomplete="address-level2" placeholder="Mis. Ponorogo">
    </label>
    <button class="btn btn-primary" type="submit">Simpan Profil</button>
  </form>
  @if($user->avatarUrl())
    <form method="post" action="{{ route('akun.foto.hapus') }}" style="margin-top:14px" onsubmit="return confirm('Hapus foto profil Anda?');">
      @csrf
      <button class="btn btn-outline-dark" type="submit">Hapus Foto Profil</button>
    </form>
  @endif
</section>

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
