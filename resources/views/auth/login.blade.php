@extends('layouts.app')

@section('title', 'Masuk Portal Â· Saka Wira Kartika')

@section('content')
<section class="relative flex min-h-[calc(100vh-10rem)] items-center justify-center overflow-hidden px-4 py-12 sm:px-6">
  <div class="pointer-events-none absolute left-[8%] top-16 hidden h-40 w-40 rounded-full border border-brass-300/25 lg:block"></div><div class="pointer-events-none absolute bottom-14 right-[10%] hidden h-56 w-56 rounded-full border border-saka-300/25 lg:block"></div>
  <div class="swk-reveal relative w-full max-w-md" data-reveal>
    <div class="absolute -inset-1 rounded-[2rem] bg-gradient-to-br from-brass-300/45 via-transparent to-saka-500/35 blur-xl"></div>
    <div class="swk-card relative rounded-[1.75rem] border border-saka-200 bg-surface/95 p-6 shadow-2xl shadow-saka-900/10 backdrop-blur-xl sm:p-9" data-tilt>
      <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-saka-800 text-brass-200 shadow-lg shadow-saka-900/15"><i data-lucide="shield-check" class="h-7 w-7"></i></div>
      <div class="mt-5 text-center"><p class="text-[10px] font-bold uppercase tracking-[.22em] text-brass-600">Akses anggota</p><h1 class="mt-2 text-2xl font-bold tracking-tight text-saka-900">Masuk ke portal</h1><p class="mt-2 text-sm leading-6 text-stone-500">Gunakan username atau NTA dari admin. Jika pendaftaran masih ditinjau, masukkan nama lengkap sesuai formulir.</p></div>
      <form method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-4">
        @csrf
        <div><label for="identifier" class="mb-1.5 block text-xs font-semibold text-stone-700">Username / NTA atau nama pendaftaran</label><div class="relative"><i data-lucide="user-round" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400"></i><input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" autocomplete="username" required autofocus placeholder="Username, NTA, atau nama lengkap" class="w-full rounded-xl border border-stone-300 bg-surface py-3 pl-10 pr-3.5 text-sm"></div></div>
        <div><label for="password" class="mb-1.5 block text-xs font-semibold text-stone-700">Password</label><div class="relative"><i data-lucide="key-round" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400"></i><input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan password" class="w-full rounded-xl border border-stone-300 py-3 pl-10 pr-12 text-sm"><button type="button" id="toggle-password" aria-label="Tampilkan password" aria-pressed="false" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg p-2 text-stone-400 transition hover:bg-stone-100 hover:text-saka-800"><i data-lucide="eye" class="h-4 w-4"></i></button></div></div>
        <button type="submit" class="swk-button w-full rounded-xl bg-maroon-700 px-5 py-3 text-sm font-bold text-brass-100 shadow-lg shadow-saka-900/10 hover:bg-maroon-800 hover:shadow-xl">Masuk sekarang <i data-lucide="arrow-right" class="h-4 w-4"></i></button>
      </form>
      <div class="mt-6 rounded-xl border border-saka-100 bg-saka-50/70 p-4"><p class="text-xs font-semibold text-saka-900">Butuh bantuan masuk?</p><p class="mt-1 text-[11px] leading-5 text-stone-600">Silakan hubungi sekretariat Saka untuk bantuan akses akun.</p></div>
      <a href="{{ route('home') }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 text-xs font-semibold text-stone-500 transition hover:text-saka-800"><i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>Kembali ke halaman umum</a>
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
