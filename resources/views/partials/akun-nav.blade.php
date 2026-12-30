{{-- Navigasi akun: Dashboard, Profil, Insight, Pengaturan. --}}
<nav class="akun-nav" aria-label="Navigasi akun">
  @auth
    @if(auth()->user()->hasVerifiedEmail())
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" {!! request()->routeIs('dashboard') ? 'aria-current="page"' : '' !!}>Dashboard</a>
    @else
      <a href="{{ route('verification.notice') }}" class="{{ request()->routeIs('verification.*') ? 'active' : '' }}">Verifikasi Email</a>
    @endif
  @endauth
  <a href="{{ route('akun.profil') }}" class="{{ request()->routeIs('akun.profil') ? 'active' : '' }}" {!! request()->routeIs('akun.profil') ? 'aria-current="page"' : '' !!}>Profil</a>
  <a href="{{ route('akun.insight') }}" class="{{ request()->routeIs('akun.insight') ? 'active' : '' }}" {!! request()->routeIs('akun.insight') ? 'aria-current="page"' : '' !!}>Insight</a>
  <a href="{{ route('akun.pengaturan') }}" class="{{ request()->routeIs('akun.pengaturan') ? 'active' : '' }}" {!! request()->routeIs('akun.pengaturan') ? 'aria-current="page"' : '' !!}>Pengaturan</a>
</nav>
