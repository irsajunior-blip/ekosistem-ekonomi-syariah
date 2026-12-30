{{-- Menu akun: cukup empat, jelas. --}}
<nav class="akun-nav" aria-label="{{ \App\Support\Bahasa::t('akun.menu') }}">
  @auth
    @if(auth()->user()->hasVerifiedEmail())
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" {!! request()->routeIs('dashboard') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('akun.dashboard') }}</a>
    @else
      <a href="{{ route('verification.notice') }}" class="{{ request()->routeIs('verification.*') ? 'active' : '' }}">{{ \App\Support\Bahasa::t('akun.verify') }}</a>
    @endif
  @endauth
  <a href="{{ route('akun.profil') }}" class="{{ request()->routeIs('akun.profil') ? 'active' : '' }}" {!! request()->routeIs('akun.profil') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('akun.profile') }}</a>
  <a href="{{ route('akun.pengaturan') }}" class="{{ request()->routeIs('akun.pengaturan') ? 'active' : '' }}" {!! request()->routeIs('akun.pengaturan') ? 'aria-current="page"' : '' !!}>{{ \App\Support\Bahasa::t('akun.settings') }}</a>
  <form method="post" action="{{ route('logout') }}" class="akun-nav-keluar">
    @csrf
    <button type="submit">{{ \App\Support\Bahasa::t('akun.logout') }}</button>
  </form>
</nav>
