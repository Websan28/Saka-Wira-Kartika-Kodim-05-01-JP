@php
  $currentUser = auth()->user();
  $isParticipant = $currentUser?->role === 'peserta';
  $isStaff = $currentUser && ! $isParticipant;
  $canSeeCash = $currentUser && in_array($currentUser->role, ['super_admin', 'ketua', 'bendahara'], true);
  $roleLabel = match ($currentUser?->role) {
      'super_admin' => 'Super Admin Sistem',
      'ketua' => 'Ketua Dewan Saka',
      'bendahara' => 'Bendahara Saka',
      'sekretaris' => 'Sekretaris / Piket',
      'pj_krida' => 'PJ Krida',
      'peserta' => 'Peserta',
      default => null,
  };
  $nav = 'rounded-lg px-3 py-2 text-sm font-medium text-saka-100 transition hover:bg-saka-700 hover:text-brass-200';
  $navActive = 'swk-nav-active rounded-lg bg-saka-700 px-3 py-2 text-sm font-semibold text-saka-50';
@endphp
<header class="sticky top-0 z-50 border-b border-saka-700 bg-saka-800 shadow-[0_4px_24px_rgba(25,42,34,.24)] backdrop-blur-xl">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex min-h-[72px] items-center justify-between gap-4">
      <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3 rounded-xl" aria-label="Saka Wira Kartika, beranda">
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-saka-800 shadow-md shadow-saka-900/15 transition duration-300 group-hover:-rotate-3 group-hover:shadow-lg">
          <svg viewBox="0 0 36 36" class="h-6 w-6" fill="none" aria-hidden="true"><polygon points="18,3 32,13 27,31 9,31 4,13" stroke="#D4AF37" stroke-width="2" fill="#8B1E1E"/><polygon points="18,9 20.4,15.2 27,15.6 21.8,19.6 23.5,26 18,22.2 12.5,26 14.2,19.6 9,15.6 15.6,15.2" fill="#E5B80B"/></svg>
        </span>
        <span class="leading-tight"><span class="block text-sm font-bold tracking-tight text-saka-50 sm:text-base">Saka Wira Kartika</span><span class="mt-1 block text-[9px] font-semibold uppercase tracking-[.15em] text-saka-100 sm:text-[10px]">Pramuka Matra Darat <span class="text-brass-300">·</span> TNI AD</span></span>
      </a>

      <nav class="hidden items-center gap-1 xl:flex" aria-label="Navigasi utama">
        @if($isParticipant)
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home','public.*') ? $navActive : $nav }}">Beranda</a>
          <a href="{{ route('peserta.dashboard') }}" class="{{ request()->routeIs('peserta.dashboard') ? $navActive : $nav }}">Dashboard</a>
          <a href="{{ route('peserta.lms') }}" class="{{ request()->routeIs('peserta.lms') ? $navActive : $nav }}">Materi &amp; Kuis</a>
          <a href="{{ route('peserta.dashboard') }}#kas" class="{{ $nav }}">Uang Kas</a>
        @elseif($isStaff)
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home','public.*') ? $navActive : $nav }}">Beranda</a>
          <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? $navActive : $nav }}">Panel Pengurus</a>
          @if($canSeeCash)<a href="{{ route('admin.dashboard') }}#kas-admin" class="{{ $nav }}">Keuangan</a>@endif
          @if(in_array($currentUser->role, ['super_admin','ketua','sekretaris'], true))<a href="{{ route('admin.dashboard') }}#anggota" class="{{ $nav }}">Keanggotaan</a>@endif
          @if(in_array($currentUser->role, ['super_admin','ketua','pj_krida'], true))<a href="{{ route('admin.dashboard') }}#kurikulum" class="{{ $nav }}">Kurikulum</a>@endif
        @else
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? $navActive : $nav }}">Beranda</a>
          <a href="{{ route('home') }}#tentang" class="{{ $nav }}">Tentang</a>
          <a href="{{ route('home') }}#krida" class="{{ $nav }}">Lima Krida</a>
          <a href="{{ route('home') }}#kegiatan" class="{{ $nav }}">Kegiatan</a>
          <a href="{{ route('home') }}#pendaftaran" class="{{ $nav }}">Pendaftaran</a>
        @endif
      </nav>

      <div class="flex shrink-0 items-center gap-2 sm:gap-3">
        @auth
          <div class="hidden max-w-44 text-right leading-tight sm:block"><div class="truncate text-xs font-bold text-saka-50">{{ $currentUser->name }}</div><div class="mt-1 truncate text-[10px] font-medium text-brass-200">{{ $roleLabel }}</div></div>
          @if(!$currentUser->must_change_password)<a href="{{ route('account.username') }}" class="hidden rounded-lg px-2.5 py-2 text-xs font-semibold text-saka-100 hover:bg-saka-700 hover:text-brass-200 xl:inline-flex">Username</a>@endif<a href="{{ route('password.change') }}" class="hidden rounded-lg px-2.5 py-2 text-xs font-semibold text-saka-100 hover:bg-saka-700 hover:text-brass-200 xl:inline-flex">Password</a>
          <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-saka-400 px-3 py-2 text-xs font-semibold text-saka-100 transition hover:border-brass-300 hover:bg-saka-700"><i data-lucide="log-out" class="h-3.5 w-3.5"></i><span>Keluar</span></button></form>
        @else
          <a href="{{ route('login') }}" class="swk-button rounded-lg bg-maroon-700 px-4 py-2.5 text-sm font-semibold text-brass-100 shadow-sm hover:bg-maroon-800 hover:shadow-md">Masuk Akun</a>
        @endauth
        <button id="btn-mobile-menu" type="button" aria-label="Buka menu" aria-controls="mobile-menu" aria-expanded="false" class="rounded-lg p-2 text-saka-100 transition hover:bg-saka-700 xl:hidden"><i data-lucide="menu" class="h-5 w-5"></i></button>
      </div>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-saka-600 py-3 xl:hidden" aria-label="Navigasi seluler">
      <div class="grid gap-1">
        @if($isParticipant)
          <a class="{{ $nav }}" href="{{ route('home') }}">Beranda</a>
          <a class="{{ $nav }}" href="{{ route('peserta.dashboard') }}">Dashboard</a>
          <a class="{{ $nav }}" href="{{ route('peserta.lms') }}">Materi &amp; Kuis</a>
          <a class="{{ $nav }}" href="{{ route('peserta.dashboard') }}#kas">Uang Kas</a>
          @if(!$currentUser->must_change_password)
            <a class="{{ $nav }}" href="{{ route('account.username') }}">Ganti username</a>
          @endif
          <a class="{{ $nav }}" href="{{ route('password.change') }}">Ganti password</a>
        @elseif($isStaff)
          <a class="{{ $nav }}" href="{{ route('home') }}">Beranda</a>
          <a class="{{ $nav }}" href="{{ route('admin.dashboard') }}">Panel Pengurus</a>
          @if($canSeeCash)
            <a class="{{ $nav }}" href="{{ route('admin.dashboard') }}#kas-admin">Keuangan</a>
          @endif
          @if(!$currentUser->must_change_password)
            <a class="{{ $nav }}" href="{{ route('account.username') }}">Ganti username</a>
          @endif
          <a class="{{ $nav }}" href="{{ route('password.change') }}">Ganti password</a>
        @else
          <a class="{{ $nav }}" href="{{ route('home') }}">Beranda</a>
          <a class="{{ $nav }}" href="{{ route('home') }}#tentang">Tentang</a>
          <a class="{{ $nav }}" href="{{ route('home') }}#krida">Lima Krida</a>
          <a class="{{ $nav }}" href="{{ route('home') }}#kegiatan">Kegiatan</a>
          <a class="{{ $nav }}" href="{{ route('home') }}#pendaftaran">Pendaftaran</a>
        @endif
      </div>
    </nav>
  </div>
</header>
