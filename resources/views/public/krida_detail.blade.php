@extends('layouts.app')

@section('title', 'Krida '.$krida->name.' · Saka Wira Kartika')
@section('meta_description', 'Pelajari materi, syarat kecakapan khusus, modul, dan video pembelajaran Krida '.$krida->name.' Saka Wira Kartika.')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
  <a href="{{ route('home') }}#krida" class="swk-button inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-saka-100 shadow-sm backdrop-blur transition hover:-translate-y-0.5 hover:border-brass-300/50 hover:bg-white/10">
    <i data-lucide="arrow-left" class="h-4 w-4"></i><span>Kembali ke halaman umum</span>
  </a>

  <article class="krida-detail-card mt-5 overflow-hidden rounded-[1.75rem] border border-white/50 bg-surface shadow-[0_28px_80px_rgba(9,24,17,.22)]">
    <header class="krida-detail-hero relative isolate overflow-hidden px-6 py-9 sm:px-10 sm:py-12 lg:px-12 lg:py-14">
      <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_82%_18%,rgba(212,175,55,.24),transparent_32%),linear-gradient(125deg,#2E473B_0%,#20372B_58%,#182D23_100%)]"></div>
      <div class="absolute -right-14 -top-24 -z-10 h-72 w-72 rounded-full border border-brass-200/20"></div>
      <div class="absolute right-4 -top-12 -z-10 h-48 w-48 rounded-full border border-brass-200/20"></div>
      <div class="absolute bottom-0 left-0 h-px w-full bg-gradient-to-r from-transparent via-brass-300/50 to-transparent"></div>

      <div class="relative max-w-3xl" data-reveal>
        <span class="inline-flex items-center gap-2 rounded-full border border-brass-200/30 bg-black/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[.17em] text-brass-200">
          <i data-lucide="compass" class="h-3.5 w-3.5"></i>Materi khusus satu krida
        </span>
        <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-brass-100 sm:text-4xl lg:text-5xl">Krida {{ $krida->name }}</h1>
        @if($krida->overview)
          <p class="mt-4 max-w-2xl text-sm leading-7 text-white/75 sm:text-base">{{ $krida->overview }}</p>
        @endif
        <div class="mt-6 flex flex-wrap gap-2.5 text-xs font-medium text-white/75">
          <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.06] px-3 py-2"><i data-lucide="list-checks" class="h-4 w-4 text-brass-200"></i>{{ $krida->skks->count() }} kecakapan khusus</span>
          @if($youtubeId)<span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.06] px-3 py-2"><i data-lucide="play-circle" class="h-4 w-4 text-brass-200"></i>Materi video tersedia</span>@endif
        </div>
      </div>
      <div class="pointer-events-none absolute bottom-7 right-10 hidden h-20 w-20 rotate-12 items-center justify-center rounded-3xl border border-brass-200/25 bg-white/[.04] text-brass-200/70 shadow-2xl sm:flex" aria-hidden="true">
        <i data-lucide="navigation" class="h-9 w-9"></i>
      </div>
    </header>

    <div class="grid gap-8 p-5 sm:p-8 lg:grid-cols-[.88fr_1.12fr] lg:gap-10 lg:p-10">
      <section data-reveal>
        <div class="flex items-center gap-3">
          <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-saka-700 text-brass-100 shadow-lg shadow-saka-900/15"><i data-lucide="list-checks" class="h-5 w-5"></i></span>
          <div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-brass-600">Peta kecakapan</p><h2 class="mt-0.5 text-lg font-bold text-saka-900">Syarat Kecakapan Khusus</h2></div>
        </div>

        <div class="mt-5 space-y-2.5">
          @forelse($krida->skks as $index => $skk)
            <div class="krida-skk-row flex items-start gap-3.5 rounded-2xl border border-saka-900/10 bg-white/45 p-3.5 sm:p-4">
              <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-saka-700 text-[10px] font-bold tracking-wide text-brass-100 shadow-sm">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="pt-1 text-sm font-medium leading-6 text-saka-900">{{ $skk->title }}</span>
            </div>
          @empty
            <p class="rounded-2xl border border-saka-900/10 bg-white/45 p-4 text-sm leading-6 text-stone-600">Daftar SKK untuk krida ini segera tersedia.</p>
          @endforelse
        </div>

        @if(is_array($krida->sections_json) && count($krida->sections_json))
          <div class="mt-8 border-t border-saka-900/10 pt-6">
            <div class="flex items-center gap-2"><i data-lucide="book-open" class="h-4 w-4 text-brass-600"></i><p class="text-[10px] font-bold uppercase tracking-[.18em] text-brass-600">Materi inti</p></div>
            <div class="mt-3 space-y-3">
              @foreach($krida->sections_json as $section)
                <details class="group rounded-2xl border border-saka-900/10 bg-white/40 p-4 open:bg-white/70">
                  <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-bold text-saka-900"><span>{{ $section['title'] ?? 'Materi' }}</span><i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-brass-600 transition group-open:rotate-180"></i></summary>
                  <p class="mt-3 text-sm leading-6 text-stone-600">{{ $section['text'] ?? '' }}</p>
                </details>
              @endforeach
            </div>
          </div>
        @endif
      </section>

      <section class="space-y-6 sm:space-y-7" data-reveal>
        <div class="krida-module-card rounded-2xl border border-brass-500/30 p-4 sm:p-5">
          <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-center gap-3.5">
              <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-saka-700 text-brass-100 shadow-md"><i data-lucide="file-text" class="h-5 w-5"></i></span>
              <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-[.17em] text-brass-700">Modul pembelajaran</p><h2 class="mt-1 break-words text-sm font-bold leading-5 text-saka-900 sm:text-base">{{ $krida->pdf_filename ?? 'Modul Krida.pdf' }}</h2><p class="mt-1 text-xs text-stone-600">Buka atau unduh panduan materi krida.</p></div>
            </div>
            <a href="{{ asset('storage/modul/'.($krida->pdf_filename ?? 'modul.pdf')) }}" target="_blank" rel="noopener" class="swk-button inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-maroon-700 px-4 py-3 text-sm font-bold text-white shadow-md shadow-maroon-900/15 transition hover:-translate-y-0.5 hover:bg-maroon-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass-500">Buka modul<i data-lucide="external-link" class="h-4 w-4"></i></a>
          </div>
        </div>

        @if($youtubeId)
          <div>
            <div class="mb-3.5 flex items-center gap-3">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-saka-700 text-brass-100"><i data-lucide="play" class="h-4 w-4"></i></span>
              <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-[.18em] text-brass-600">Belajar visual</p><h2 class="mt-0.5 text-sm font-bold leading-5 text-saka-900 sm:text-base">{{ $krida->video_title ?: 'Video Pembelajaran Krida' }}</h2></div>
            </div>
            <div class="krida-video-frame relative aspect-video overflow-hidden rounded-2xl bg-saka-900 shadow-[0_18px_40px_rgba(19,36,27,.2)] ring-1 ring-saka-900/10">
              <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?rel=0" title="{{ $krida->video_title ?: 'Video pembelajaran '.$krida->name }}" class="absolute inset-0 h-full w-full" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
          </div>
        @endif
      </section>
    </div>
  </article>
</div>
@endsection
