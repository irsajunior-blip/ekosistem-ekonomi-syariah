{{-- Sidebar identitas akun: foto, nama, ID Anggota, navigasi. --}}
<aside class="akun-side">
  <div class="akun-side-kartu">
    <div class="akun-side-atas">
      <span class="akun-side-avatar">@include('partials.avatar', ['pengguna' => $user, 'kelas' => 'dash-avatar akun-avatar-besar'])</span>
      <div class="akun-side-teks">
        <p class="akun-side-nama">{{ $user->name }}</p>
        @if($user->memberIdLabel())<p class="akun-id">{{ $user->memberIdLabel() }}</p>@endif
      </div>
    </div>
    @if(!empty($user->bio))<p class="akun-side-bio">{{ $user->bio }}</p>@endif
    <ul class="akun-side-meta">
      @if(!empty($user->city))<li>{{ $user->city }}</li>@endif
      <li class="akun-side-email">{{ $user->email }}</li>
      @if(!empty($user->created_at))<li>Anggota sejak {{ $user->created_at->translatedFormat('d F Y') }}</li>@endif
      <li><span class="akun-chip {{ $user->hasVerifiedEmail() ? 'akun-chip-ok' : 'akun-chip-warn' }}">{{ $user->hasVerifiedEmail() ? 'Email terverifikasi' : 'Email belum terverifikasi' }}</span></li>
    </ul>
    @isset($kelengkapan)
    <div class="akun-side-progres">
      <p><span>Kelengkapan profil</span><strong>{{ $kelengkapan['persen'] }}%</strong></p>
      <div class="akun-progress" role="img" aria-label="Kelengkapan profil {{ $kelengkapan['persen'] }} persen"><span style="width:{{ $kelengkapan['persen'] }}%"></span></div>
      @if(!empty($kelengkapan['kurang']))<small>Lengkapi: {{ implode(', ', $kelengkapan['kurang']) }}.</small>@endif
    </div>
    @endisset
  </div>
  @include('partials.akun-nav')
  <form method="post" action="{{ route('logout') }}" class="akun-side-keluar">
    @csrf
    <button class="btn btn-outline-dark btn-block" type="submit">Keluar dari Akun</button>
  </form>
</aside>
