@extends('layouts.app')

@section('title', 'Ganti Username - Saka Wira Kartika')
@section('meta_description', 'Atur username untuk masuk ke portal anggota Saka Wira Kartika.')
@section('robots', 'noindex,nofollow')

@section('content')
<section class="login-page relative isolate flex min-h-[calc(100svh-8rem)] items-center justify-center overflow-hidden px-4 py-8 sm:px-6 sm:py-12">
  <div class="pointer-events-none absolute -left-20 top-10 h-64 w-64 rounded-full border border-brass-300/20 sm:left-[6%] sm:top-16"></div>
  <div class="pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full border border-saka-300/20 sm:right-[7%]"></div>
  <div class="login-shell swk-reveal relative w-full max-w-5xl overflow-hidden rounded-[1.75rem] border border-white/20 shadow-[0_32px_90px_rgba(8,24,16,.3)] sm:rounded-[2rem]" data-reveal>
    <div class="grid lg:min-h-[540px] lg:grid-cols-[.9fr_1.1fr]">
      <aside class="login-story relative isolate hidden flex-col justify-between overflow-hidden p-10 text-saka-50 lg:flex xl:p-12">
        <img src="{{ asset('images/swk-hero.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-saka-900/95 via-saka-900/90 to-saka-800/85"></div>
        <div class="pointer-events-none absolute -right-20 -top-16 -z-10 h-72 w-72 rounded-full border border-brass-200/25"></div>
        <div class="flex items-center gap-3"><span class="grid h-12 w-12 place-items-center rounded-2xl border border-brass-200/25 bg-white/10 text-brass-200 shadow-lg"><i data-lucide="user-round-cog" class="h-6 w-6"></i></span><div><p class="text-sm font-bold tracking-wide">Saka Wira Kartika</p><p class="mt-1 text-[10px] font-semibold uppercase tracking-[.18em] text-brass-100/75">Pramuka Matra Darat - TNI AD</p></div></div>
        <div class="relative mt-12 max-w-md"><span class="inline-flex items-center gap-2 rounded-full border border-brass-200/25 bg-black/15 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.18em] text-brass-200"><i data-lucide="at-sign" class="h-3.5 w-3.5"></i>Identitas masuk</span><h2 class="mt-6 text-3xl font-bold leading-tight tracking-tight xl:text-4xl">Pilih username yang mudah kamu ingat.</h2><p class="mt-4 text-sm leading-7 text-saka-100/85">Perubahan hanya berlaku untuk username. Nama, NTA, angkatan, dan peran akun tetap sama.</p><div class="mt-8 flex items-start gap-3 rounded-xl border border-white/10 bg-white/[.06] p-4"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brass-300/10 text-brass-200"><i data-lucide="shield-check" class="h-4 w-4"></i></span><p class="text-xs leading-5 text-saka-50/90">Username baru hanya dapat dipakai oleh akunmu. NTA yang sudah terdaftar tetap bisa digunakan untuk masuk.</p></div></div>
        <p class="border-t border-white/15 pt-5 text-xs text-brass-100/80">Jangan bagikan username dan password kepada orang lain.</p>
      </aside>

      <div class="login-form-panel p-6 sm:p-10 lg:flex lg:flex-col lg:justify-center lg:p-12 xl:p-14">
        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-saka-900/10 bg-white/45 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.14em] text-saka-700 lg:hidden"><i data-lucide="user-round-cog" class="h-3.5 w-3.5"></i>Pengaturan akun</span>
        <div class="mt-6 flex items-start gap-4 lg:mt-0"><span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-saka-800 text-brass-200 shadow-lg"><i data-lucide="at-sign" class="h-6 w-6"></i></span><div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Identitas akun</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-saka-900 sm:text-3xl">Ganti username</h1></div></div>
        <p class="mt-4 max-w-lg text-sm leading-6 text-stone-600">Masukkan username baru dan konfirmasi dengan password saat ini.</p>
        <form method="POST" action="{{ route('account.username.update') }}" class="mt-7 space-y-5 sm:mt-8">
          @csrf
          @method('PATCH')
          <div><label for="username" class="mb-2 block text-[13px] font-semibold text-saka-900">Username baru</label><div class="relative"><i data-lucide="user-round" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400"></i><input id="username" name="username" type="text" value="{{ old('username', auth()->user()->username) }}" autocomplete="username" minlength="3" maxlength="60" pattern="[a-zA-Z0-9._-]+" required class="login-input w-full rounded-xl border py-3.5 pl-11 pr-4 text-sm"><p class="mt-2 text-xs text-stone-500">3-60 karakter; gunakan huruf, angka, titik, garis bawah, atau tanda hubung.</p></div></div>
          <div><label for="current_password" class="mb-2 block text-[13px] font-semibold text-saka-900">Password saat ini</label><div class="relative"><i data-lucide="key-round" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400"></i><input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="login-input w-full rounded-xl border py-3.5 pl-11 pr-4 text-sm"></div></div>
          <button type="submit" class="swk-button w-full rounded-xl bg-maroon-700 px-5 py-3.5 text-sm font-bold text-brass-100 shadow-lg shadow-maroon-900/15 hover:bg-maroon-800 hover:shadow-xl">Simpan username <i data-lucide="arrow-right" class="h-4 w-4"></i></button>
        </form>
        <a href="{{ auth()->user()->role === 'peserta' ? route('peserta.dashboard') : route('admin.dashboard') }}" class="mt-5 inline-flex items-center justify-center gap-2 text-xs font-semibold text-stone-500 transition hover:text-saka-800"><i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>Kembali ke dashboard</a>
      </div>
    </div>
  </div>
</section>
@endsection