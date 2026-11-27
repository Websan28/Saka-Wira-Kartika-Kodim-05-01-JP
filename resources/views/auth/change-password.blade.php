@extends('layouts.app')

@section('title', 'Perbarui Password Â· Saka Wira Kartika')

@section('content')
<section class="flex min-h-[calc(100vh-10rem)] items-center justify-center px-4 py-12 sm:px-6">
  <div class="swk-reveal w-full max-w-lg" data-reveal><div class="swk-card rounded-3xl border border-stone-200 bg-surface/90 p-6 shadow-2xl shadow-saka-900/10 backdrop-blur sm:p-9" data-tilt>
    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-brass-50 text-brass-600"><i data-lucide="key-round" class="h-6 w-6"></i></div>
    <p class="mt-6 text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Keamanan akun</p><h1 class="mt-2 text-2xl font-bold text-saka-900">Buat password baru</h1><p class="mt-2 text-sm leading-6 text-stone-500">Demi keamanan, perbarui password akun Anda sebelum melanjutkan.</p>
    <form method="POST" action="{{ route('password.change.update') }}" class="mt-7 space-y-4">
      @csrf @method('PUT')
      <div><label for="current_password" class="mb-1.5 block text-xs font-semibold text-stone-700">Password saat ini</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="w-full rounded-xl border border-stone-300 px-3.5 py-3 text-sm"></div>
      <div><label for="password" class="mb-1.5 block text-xs font-semibold text-stone-700">Password baru</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="10" required class="w-full rounded-xl border border-stone-300 px-3.5 py-3 text-sm"><p class="mt-1.5 text-[11px] text-stone-400">Gunakan minimal 10 karakter.</p></div>
      <div><label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-stone-700">Ulangi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="10" required class="w-full rounded-xl border border-stone-300 px-3.5 py-3 text-sm"></div>
      <button type="submit" class="swk-button w-full rounded-xl bg-maroon-700 px-5 py-3 text-sm font-bold text-brass-100 shadow-md hover:bg-maroon-800">Simpan password baru <i data-lucide="arrow-right" class="h-4 w-4"></i></button>
    </form>
  </div></div>
</section>
@endsection
