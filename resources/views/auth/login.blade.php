@extends('layouts.app')

@section('title', 'Masuk Portal - Saka Wira Kartika')
@section('meta_description', 'Masuk ke portal anggota Saka Wira Kartika untuk mengakses pembinaan, materi, jadwal, dan informasi keanggotaan.')
@section('robots', 'noindex,nofollow')

@section('content')
<section class="login-page relative isolate flex min-h-[calc(100svh-8rem)] items-center justify-center overflow-hidden px-4 py-8 sm:px-6 sm:py-12">
  <div class="pointer-events-none absolute -left-20 top-10 h-64 w-64 rounded-full border border-brass-300/20 sm:left-[6%] sm:top-16"></div>
  <div class="pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full border border-saka-300/20 sm:right-[7%]"></div>

  <div class="login-shell swk-reveal relative w-full max-w-6xl overflow-hidden rounded-[1.75rem] border border-white/20 shadow-[0_32px_90px_rgba(8,24,16,.3)] sm:rounded-[2rem]" data-reveal>
    <div class="grid lg:min-h-[620px] lg:grid-cols-[.94fr_1.06fr]">
      <aside class="login-story relative isolate hidden flex-col justify-between overflow-hidden p-10 text-saka-50 lg:flex xl:p-14">
        <img src="{{ asset('images/swk-hero.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-saka-900/95 via-saka-900/90 to-saka-800/85"></div>
        <div class="pointer-events-none absolute -right-20 -top-16 -z-10 h-72 w-72 rounded-full border border-brass-200/25"></div>
        <div class="pointer-events-none absolute -right-4 top-0 -z-10 h-44 w-44 rounded-full border border-brass-200/15"></div>

        <div class="flex items-center gap-3">
          <span class="grid h-12 w-12 place-items-center rounded-2xl border border-brass-200/25 bg-white/10 text-brass-200 shadow-lg"><i data-lucide="shield-check" class="h-6 w-6"></i></span>
          <div><p class="text-sm font-bold tracking-wide">Saka Wira Kartika</p><p class="mt-1 text-[10px] font-semibold uppercase tracking-[.18em] text-brass-100/75">Pramuka Matra Darat - TNI AD</p></div>
        </div>

        <div class="relative mt-14 max-w-lg">
          <span class="inline-flex items-center gap-2 rounded-full border border-brass-200/25 bg-black/15 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.18em] text-brass-200"><i data-lucide="compass" class="h-3.5 w-3.5"></i>Portal anggota</span>
          <h2 class="mt-6 text-3xl font-bold leading-tight tracking-tight xl:text-4xl">Belajar keterampilan. Tumbuh bersama. Siap mengabdi.</h2>
          <p class="mt-4 max-w-md text-sm leading-7 text-saka-100/85">Masuk untuk melanjutkan materi krida, melihat jadwal latihan, dan mengikuti perkembangan kecakapanmu.</p>

          <div class="mt-8 space-y-3">
            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[.06] px-4 py-3 text-sm text-saka-50/90"><span class="grid h-8 w-8 place-items-center rounded-lg bg-brass-300/10 text-brass-200"><i data-lucide="book-open-check" class="h-4 w-4"></i></span>Materi dan kuis lima krida</div>
            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[.06] px-4 py-3 text-sm text-saka-50/90"><span class="grid h-8 w-8 place-items-center rounded-lg bg-brass-300/10 text-brass-200"><i data-lucide="calendar-days" class="h-4 w-4"></i></span>Jadwal latihan dan informasi kegiatan</div>
            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[.06] px-4 py-3 text-sm text-saka-50/90"><span class="grid h-8 w-8 place-items-center rounded-lg bg-brass-300/10 text-brass-200"><i data-lucide="award" class="h-4 w-4"></i></span>Progres Syarat Kecakapan Khusus</div>
          </div>
        </div>
        <p class="border-t border-white/15 pt-5 text-xs italic tracking-wide text-brass-100/80">Satyaku Kudarmakan, Darmaku Kubaktikan</p>
      </aside>

      <div class="login-form-panel p-6 sm:p-10 lg:flex lg:flex-col lg:justify-center lg:p-12 xl:p-16">
        <div class="flex items-center justify-between gap-3">
          <span class="inline-flex items-center gap-2 rounded-full border border-saka-900/10 bg-white/45 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.14em] text-saka-700 lg:hidden"><i data-lucide="shield-check" class="h-3.5 w-3.5"></i>Akses anggota</span>
          <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-1.5 rounded-lg px-2 py-2 text-xs font-semibold text-saka-700 transition hover:bg-white/55 hover:text-maroon-700"><i data-lucide="arrow-left" class="h-3.5 w-3.5"></i><span class="hidden sm:inline">Kembali ke halaman umum</span><span class="sm:hidden">Beranda</span></a>
        </div>

        <div class="mt-8 flex items-center gap-4 lg:mt-10">
          <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-saka-800 text-brass-200 shadow-lg shadow-saka-900/15"><i data-lucide="shield-check" class="h-7 w-7"></i></span>
          <div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Ruang anggota</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-saka-900 sm:text-3xl">Masuk ke portal</h1></div>
        </div>
        <p class="mt-4 max-w-lg text-sm leading-6 text-stone-600">Gunakan username atau NTA dari pengurus. Pendaftar yang belum menerima akun dapat masuk menggunakan nama lengkap sesuai formulir.</p>

        <form method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-5 sm:mt-8">
          @csrf
          <div><label for="identifier" class="mb-2 block text-[13px] font-semibold text-saka-900">Username / NTA atau nama pendaftaran</label><div class="relative"><i data-lucide="user-round" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400"></i><input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" autocomplete="username" required autofocus placeholder="Username, NTA, atau nama lengkap" class="login-input w-full rounded-xl border px-11 py-3.5 text-sm"></div></div>
          <div><label for="password" class="mb-2 block text-[13px] font-semibold text-saka-900">Password</label><div class="relative"><i data-lucide="key-round" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400"></i><input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan password" class="login-input w-full rounded-xl border py-3.5 pl-11 pr-12 text-sm"><button type="button" id="toggle-password" aria-label="Tampilkan password" aria-pressed="false" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg p-2 text-stone-400 transition hover:bg-saka-100 hover:text-saka-800"><i data-lucide="eye" class="h-4 w-4"></i></button></div></div>
          <button type="submit" class="swk-button w-full rounded-xl bg-maroon-700 px-5 py-3.5 text-sm font-bold text-brass-100 shadow-lg shadow-maroon-900/15 hover:bg-maroon-800 hover:shadow-xl">Masuk sekarang <i data-lucide="arrow-right" class="h-4 w-4"></i></button>
        </form>

        <div class="mt-6 flex items-start gap-3 rounded-xl border border-brass-500/25 bg-brass-50/70 p-4"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brass-100 text-brass-600"><i data-lucide="life-buoy" class="h-4 w-4"></i></span><div><p class="text-xs font-bold text-saka-900">Perlu bantuan masuk?</p><p class="mt-1 text-xs leading-5 text-stone-600">Hubungi sekretariat Saka untuk bantuan akses akun.</p></div></div>
        <p class="mt-5 text-center text-[11px] leading-5 text-stone-500">Akses portal diberikan oleh pengurus sesuai status keanggotaan.</p>
      </div>
    </div>
  </div>
</section>
@push('scripts')
<script>
  document.getElementById('toggle-password')?.addEventListener('click', function () {
    const input = document.getElementById('password'); const visible = input.type === 'password'; input.type = visible ? 'text' : 'password'; this.setAttribute('aria-pressed', String(visible)); this.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password'); this.innerHTML = `<i data-lucide="${visible ? 'eye-off' : 'eye'}" class="h-4 w-4"></i>`; window.lucide?.createIcons();
  });
</script>
@endpush
@endsection