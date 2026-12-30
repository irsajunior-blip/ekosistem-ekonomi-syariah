{{-- Kepala akun: foto, nama, ID Anggota, lalu menu empat item. Simple, satu kolom. --}}
<div class="akun-kepala-kartu">
  <span class="akun-side-avatar">@include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar akun-avatar-besar'])</span>
  <div class="akun-kepala-teks">
    <p class="akun-side-nama">{{ $user->name }}</p>
    @if($user->member_no)<p class="akun-id">{{ \App\Support\Bahasa::t('auth.member_id', ['id' => (int) $user->member_no]) }}</p>@endif
    <p class="akun-kepala-email">{{ $user->email }}</p>
  </div>
</div>
@include('partials.akun-nav')
