{{-- Foto profil pengguna, atau inisial nama bila belum ada foto.
     Cara pakai: @include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar']) --}}
@php $fotoProfil = isset($pengguna) && method_exists($pengguna, 'avatarUrl') ? $pengguna->avatarUrl() : null; @endphp
@if($fotoProfil)
  <img class="{{ $kelas ?? 'dash-avatar' }} avatar-foto" src="{{ $fotoProfil }}" alt="Foto profil {{ $pengguna->name ?? '' }}" width="72" height="72">
@else
  <div class="{{ $kelas ?? 'dash-avatar' }}" aria-hidden="true">{{ strtoupper(substr($pengguna->name ?? 'P', 0, 1)) }}</div>
@endif
