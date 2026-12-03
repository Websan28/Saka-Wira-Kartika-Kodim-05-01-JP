@extends('layouts.app')

@section('title', 'Saka Wira Kartika - Pembinaan Pramuka Matra Darat')
@section('meta_description', 'Kenali lima krida Saka Wira Kartika, agenda pembinaan, dan cara mendaftar sebagai Pramuka Penegak atau Pandega.')

@section('content')
<section class="relative isolate min-h-[620px] overflow-hidden bg-saka-900 text-brass-100 sm:min-h-[680px]">
  <img src="{{ asset('images/swk-hero.jpg') }}" alt="Hutan dan pegunungan, lingkungan pembinaan keterampilan lapangan" class="absolute inset-0 -z-20 h-full w-full object-cover object-center" fetchpriority="high">
  <div class="absolute inset-0 -z-10 bg-gradient-to-r from-saka-900/95 via-saka-900/78 to-saka-900/35"></div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-t from-saka-900/55 via-transparent to-saka-900/25"></div>
  <div class="mx-auto grid min-h-[620px] max-w-7xl items-center gap-12 px-4 py-14 sm:min-h-[680px] sm:px-6 lg:grid-cols-[1.2fr_.8fr] lg:px-8">
    <div class="swk-reveal max-w-3xl" data-reveal>
      <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/20 px-3.5 py-2 text-[10px] font-bold uppercase tracking-[.2em] text-brass-200 sm:text-xs"><span class="h-1.5 w-1.5 rounded-full bg-brass-300"></span>Satuan Karya Pramuka Matra Darat</div>
      <h1 class="mt-6 max-w-[760px] text-4xl font-bold leading-[1.08] tracking-tight text-saka-50 sm:text-5xl lg:text-[3.7rem]">Tangguh dalam keterampilan.<br class="hidden sm:block">Siap mengabdi.</h1>
      <p class="mt-6 max-w-2xl text-sm leading-7 text-saka-100 sm:text-base">Saka Wira Kartika membina Pramuka Penegak dan Pandega melalui kecakapan lapangan, kedisiplinan, kepemimpinan, dan semangat Bela Negara bersama TNI Angkatan Darat.</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="#pendaftaran" class="swk-button rounded-xl bg-maroon-700 px-5 py-3 text-sm font-bold text-brass-100 shadow-lg shadow-black/15 hover:bg-maroon-800 hover:shadow-xl">Gabung Sekarang <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a>
        <a href="#krida" class="swk-button rounded-xl border border-brass-200/35 bg-surface/10 px-5 py-3 text-sm font-semibold text-saka-50 backdrop-blur hover:bg-surface/15">Jelajahi 5 Krida <i data-lucide="arrow-down" class="h-4 w-4"></i></a>
      </div>
      <div class="mt-9 flex flex-wrap gap-2 text-[10px] font-medium text-brass-100 sm:text-xs">
        <span class="rounded-full border border-white/20 bg-black/15 px-3 py-1.5">Perkasad 182/X/2007</span>
        <span class="rounded-full border border-white/20 bg-black/15 px-3 py-1.5">SK Kwarnas No. 205/2009</span>
      </div>
    </div>
    <div class="swk-reveal hidden lg:block" data-reveal>
      <div class="swk-card hero-feature-card relative ml-auto max-w-sm rounded-3xl border p-7 shadow-2xl" data-tilt>
        <div class="flex items-center justify-between border-b border-brass-200/15 pb-5"><div><div class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-200">Pembinaan</div><div class="mt-2 text-lg font-semibold text-saka-50">Kecakapan, disiplin, bakti</div></div><span class="grid h-12 w-12 place-items-center rounded-2xl border border-brass-300/40 bg-brass-300/10 text-brass-200"><i data-lucide="compass" class="h-6 w-6"></i></span></div>
        <div class="mt-5 space-y-4 text-sm text-saka-100"><div class="flex gap-3"><span class="font-bold text-brass-200">01</span><span>Belajar keterampilan lapangan yang terarah</span></div><div class="flex gap-3"><span class="font-bold text-brass-200">02</span><span>Mengembangkan kecakapan melalui lima krida</span></div><div class="flex gap-3"><span class="font-bold text-brass-200">03</span><span>Berlatih untuk siap membantu sesama</span></div></div>
        <div class="mt-7 rounded-xl border border-brass-200/15 bg-saka-900/55 px-4 py-3 text-xs italic leading-5 text-saka-100">Satyaku Kudarmakan, Darmaku Kubaktikan</div>
      </div>
    </div>
  </div>
</section>

<section id="tentang" class="feature-section mx-auto my-8 max-w-7xl rounded-3xl border bg-surface px-4 py-12 shadow-xl shadow-saka-900/10 sm:px-6 sm:py-14 lg:px-8">
  <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr] lg:items-end">
    <div class="swk-reveal" data-reveal><p class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Ruang untuk berkembang</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-saka-900 sm:text-4xl">Kenapa bergabung di Saka Wira Kartika?</h2></div>
    <p class="feature-intro-copy swk-reveal max-w-2xl text-sm leading-7 text-stone-700 lg:justify-self-end" data-reveal>Belajar dari pengalaman, mengasah kecakapan yang berguna, dan bertumbuh bersama dalam lingkungan Pramuka yang disiplin serta saling mendukung.</p>
  </div>
  @php($benefits = [
    ['icon' => 'shield-check', 'title' => 'Pembinaan berkarakter', 'text' => 'Nilai disiplin, kepemimpinan, dan bela negara tumbuh melalui latihan dan keteladanan.'],
    ['icon' => 'mountain', 'title' => 'Keterampilan nyata', 'text' => 'Kenali navigasi, pioneering, mountaineering, survival, dan penanggulangan bencana.'],
    ['icon' => 'users-round', 'title' => 'Tumbuh bersama', 'text' => 'Bangun persahabatan dan pengalaman bersama Pramuka Penegak dan Pandega.'],
    ['icon' => 'award', 'title' => 'Kecakapan terarah', 'text' => 'Pelajari Syarat Kecakapan Khusus dan siapkan diri untuk proses uji TKK.'],
  ])
  <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($benefits as $benefit)
      <article class="feature-card swk-card swk-reveal rounded-2xl border p-5 shadow-sm sm:p-6" data-reveal data-tilt><div class="mb-5 flex items-center justify-between"><span class="feature-icon grid h-12 w-12 place-items-center rounded-2xl"><i data-lucide="{{ $benefit['icon'] }}" class="h-5 w-5"></i></span><span class="feature-index">0{{ $loop->iteration }}</span></div><h3 class="text-base font-bold text-saka-900">{{ $benefit['title'] }}</h3><p class="mt-2 text-sm leading-6 text-stone-600">{{ $benefit['text'] }}</p></article>
    @endforeach
  </div>
</section>

<section id="krida" class="scroll-mt-24 border-y border-stone-200/80 bg-surface/75">
  <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div class="swk-reveal" data-reveal><p class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Bidang kecakapan</p><h2 class="mt-2 text-3xl font-bold tracking-tight text-saka-900">Lima krida resmi</h2></div><p class="swk-reveal max-w-lg text-sm leading-6 text-stone-600" data-reveal>Temukan bidang yang paling menarik untukmu. Setiap krida memiliki kecakapan khusus dan materi pembelajaran tersendiri.</p></div>
    @php($kridaIcons = ['navrat' => 'map', 'pioneering' => 'network', 'mountaineering' => 'mountain', 'survival' => 'tent-tree', 'bencana' => 'life-buoy'])
    <div class="mt-9 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
      @foreach($kridas as $index => $krida)
        <article class="swk-card swk-reveal group flex flex-col rounded-2xl border border-stone-200 bg-surface p-5 shadow-sm sm:p-6" data-reveal data-tilt>
          <div class="flex items-center justify-between"><span class="grid h-12 w-12 place-items-center rounded-2xl bg-saka-50 text-saka-700 transition group-hover:bg-saka-800 group-hover:text-brass-200"><i data-lucide="{{ $kridaIcons[$krida->slug] ?? 'compass' }}" class="h-6 w-6"></i></span><span class="font-mono text-xs font-semibold tracking-widest text-stone-400">0{{ $index + 1 }}</span></div>
          <h3 class="mt-5 text-lg font-bold text-saka-900">{{ $krida->name }}</h3><p class="mt-2 flex-1 text-sm leading-6 text-stone-600">{{ $krida->overview }}</p>
          <div class="mt-5 border-t border-stone-100 pt-4"><p class="text-[10px] font-bold uppercase tracking-[.16em] text-stone-400">Kecakapan khusus</p><ul class="mt-2 space-y-1.5 text-xs leading-5 text-stone-600">@forelse($krida->skks->take(3) as $skk)<li class="flex gap-2"><span class="text-brass-500">&#8226;</span><span>{{ $skk->title }}</span></li>@empty<li>Informasi SKK segera tersedia.</li>@endforelse</ul>
            <a href="{{ route('public.krida', $krida->slug) }}" class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-saka-700 transition hover:text-brass-600">Buka materi &amp; video <i data-lucide="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1"></i></a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

<section id="kegiatan" class="activity-section scroll-mt-24 mx-auto my-8 max-w-7xl rounded-3xl border border-brass-500/25 bg-surface px-4 py-12 shadow-xl shadow-saka-900/10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
  <div class="swk-reveal flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal><div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Kabar saka</p><h2 class="mt-2 text-3xl font-bold tracking-tight text-saka-900">Kegiatan &amp; informasi resmi</h2></div><p class="max-w-md text-sm leading-6 text-stone-600">Ikuti agenda latihan dan cerita kegiatan dari Saka Wira Kartika.</p></div>
  @php($activityCount = $activities->take(6)->count())
  <div class="activity-grid mt-8 {{ $activityCount === 1 ? 'mx-auto w-full max-w-3xl' : 'grid gap-5 sm:grid-cols-2 xl:grid-cols-3' }}">
    @forelse($activities->take(6) as $activity)
      <article class="activity-card swk-card swk-reveal overflow-hidden rounded-2xl border border-saka-900/10 bg-surface shadow-sm" data-reveal data-tilt>
<div class="activity-photo relative isolate overflow-hidden">
          <div class="activity-photo-placeholder absolute inset-0 grid place-items-center" aria-hidden="true"><div class="text-center"><span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-white/50 bg-white/55 text-saka-700 shadow-sm"><i data-lucide="{{ $activity->type === 'formal' ? 'megaphone' : 'compass' }}" class="h-6 w-6"></i></span><p class="mt-3 text-xs font-semibold tracking-wide text-saka-800">Dokumentasi kegiatan</p><p class="mt-1 text-[10px] text-saka-700/70">Saka Wira Kartika</p></div></div>
          @if($activity->photo_path)<img src="{{ asset('storage/'.$activity->photo_path) }}" alt="Dokumentasi {{ $activity->title }}" loading="lazy" decoding="async" onerror="this.hidden=true" class="absolute inset-0 z-10 h-full w-full object-cover transition duration-500">@endif
        </div>
        <div class="p-5 sm:p-6"><div class="flex flex-wrap items-center justify-between gap-3"><span class="rounded-full px-3 py-1.5 text-[10px] font-bold {{ $activity->type === 'formal' ? 'bg-brass-50 text-brass-600' : 'bg-saka-50 text-saka-700' }}">{{ $activity->type === 'formal' ? 'Informasi Formal' : 'Krida '.($activity->krida_name ?? '') }}</span><time class="inline-flex items-center gap-1.5 text-xs font-medium text-stone-500" datetime="{{ $activity->activity_date }}"><i data-lucide="calendar-days" class="h-3.5 w-3.5 text-brass-600"></i>{{ \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d M Y') }}</time></div><h3 class="mt-4 text-lg font-bold leading-snug text-saka-900">{{ $activity->title }}</h3><p class="mt-2 line-clamp-3 text-sm leading-6 text-stone-600">{{ $activity->description }}</p><div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 border-t border-saka-900/10 pt-4 text-xs text-stone-600"><span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="h-3.5 w-3.5 text-brass-600"></i>{{ $activity->location ?: 'Lokasi menyusul' }}</span><span class="inline-flex items-center gap-1.5"><i data-lucide="clock-3" class="h-3.5 w-3.5 text-brass-600"></i>{{ $activity->time_range ?: 'Waktu menyusul' }}</span></div></div>
      </article>
    @empty
      <div class="rounded-2xl border border-dashed border-stone-300 bg-surface/70 p-8 text-center sm:col-span-2 xl:col-span-3"><i data-lucide="calendar-days" class="mx-auto h-8 w-8 text-stone-400"></i><p class="mt-3 font-semibold text-stone-700">Informasi kegiatan segera hadir</p><p class="mt-1 text-xs text-stone-500">Pengumuman dan dokumentasi akan ditampilkan di bagian ini.</p></div>
    @endforelse
  </div>
</section>

<section id="jadwal" class="schedule-section border-y border-brass-500/20">
  <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14 lg:px-8"><div class="schedule-panel rounded-3xl border border-white/50 p-5 shadow-lg shadow-saka-900/5 sm:p-7 lg:p-8"><div class="flex items-center justify-between gap-4"><div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Agenda mendatang</p><h2 class="mt-2 text-2xl font-bold text-saka-900 sm:text-3xl">Jadwal latihan</h2><p class="mt-2 text-sm text-stone-600">Catat jadwal berikutnya dan bersiap untuk berlatih bersama.</p></div><span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-saka-700 text-brass-200 shadow-md sm:h-14 sm:w-14"><i data-lucide="calendar-clock" class="h-6 w-6"></i></span></div>
    @php($schedules = $activities->where('is_schedule', true)->filter(fn($activity) => $activity->activity_date >= now()->toDateString())->sortBy('activity_date')->take(4))
    <div class="schedule-list mt-6 {{ $schedules->count() === 1 ? 'max-w-3xl' : 'grid gap-3 sm:grid-cols-2' }}">@forelse($schedules as $schedule)<article class="schedule-item swk-card flex items-center gap-4 rounded-2xl border border-saka-900/10 bg-white/60 p-4 sm:gap-5 sm:p-5" data-tilt><div class="schedule-date grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-center"><span class="text-[10px] font-bold uppercase leading-4">{{ \Carbon\Carbon::parse($schedule->activity_date)->translatedFormat('d') }}</span><span class="text-[10px] font-semibold uppercase leading-4">{{ \Carbon\Carbon::parse($schedule->activity_date)->translatedFormat('M') }}</span></div><div class="min-w-0 flex-1"><p class="text-[10px] font-bold uppercase tracking-[.14em] text-brass-600">{{ \Carbon\Carbon::parse($schedule->activity_date)->isToday() ? 'Latihan hari ini' : 'Agenda latihan' }}</p><h3 class="mt-1 truncate text-base font-bold text-saka-900 sm:text-lg">{{ $schedule->title }}</h3><div class="mt-2 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-stone-600"><span class="inline-flex items-center gap-1.5"><i data-lucide="clock-3" class="h-3.5 w-3.5 text-brass-600"></i>{{ $schedule->time_range ?: 'Waktu menyusul' }}</span><span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="h-3.5 w-3.5 text-brass-600"></i>{{ $schedule->location ?: 'Lokasi menyusul' }}</span></div></div><span class="hidden h-9 w-9 shrink-0 place-items-center rounded-full bg-saka-50 text-saka-700 sm:grid"><i data-lucide="arrow-up-right" class="h-4 w-4"></i></span></article>@empty<div class="schedule-empty rounded-2xl border border-dashed border-saka-900/15 bg-white/40 p-5 text-sm text-stone-600"><i data-lucide="calendar-check" class="mr-2 inline h-4 w-4 text-brass-600"></i>Jadwal latihan berikutnya belum diumumkan.</div>@endforelse</div>
  </div></div>
</section>

<section id="pendaftaran" class="scroll-mt-24 mx-auto my-8 max-w-7xl rounded-3xl border border-saka-300/50 bg-surface px-4 py-16 shadow-xl shadow-saka-900/10 sm:px-6 sm:py-20 lg:px-8">
  <div class="registration-card swk-reveal overflow-hidden rounded-3xl border border-white/60 bg-surface shadow-[0_24px_60px_rgba(25,42,34,.14)]" data-reveal>
    <div class="grid lg:grid-cols-[.82fr_1.18fr]">
      <div class="registration-aside relative isolate overflow-hidden bg-saka-900 p-7 text-brass-100 sm:p-10 lg:p-12"><div class="absolute -right-14 -top-12 -z-10 h-52 w-52 rounded-full border border-brass-300/20"></div><div class="absolute -right-5 -top-4 -z-10 h-32 w-32 rounded-full border border-brass-300/15"></div><div class="absolute bottom-0 left-0 -z-10 h-48 w-48 rounded-full bg-brass-300/[.06] blur-3xl"></div><div class="relative"><span class="inline-flex items-center gap-2 rounded-full border border-brass-200/25 bg-white/[.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.18em] text-brass-200"><i data-lucide="flag-triangle-right" class="h-3.5 w-3.5"></i>Mulai langkahmu</span><h2 class="mt-5 max-w-md text-3xl font-bold leading-tight tracking-tight sm:text-4xl">Bergabung dan temukan kecakapanmu.</h2><p class="mt-4 max-w-md text-sm leading-7 text-white/75">Isi formulir singkat ini. Sekretariat akan meninjau pendaftaran dan menghubungi melalui WhatsApp.</p><div class="mt-8 border-t border-white/15 pt-6"><p class="mb-4 text-[10px] font-bold uppercase tracking-[.16em] text-brass-200">Sebelum mendaftar</p><div class="space-y-4 text-sm text-white/85"><div class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brass-200"></i><span>Terbuka bagi Pramuka Penegak dan Pandega</span></div><div class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brass-200"></i><span>Pilih krida sesuai minat dan kecakapanmu</span></div><div class="flex items-start gap-3"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-brass-200"></i><span>Pengurus akan memberi informasi tahap berikutnya</span></div></div></div><div class="mt-8 flex items-center gap-3 rounded-2xl border border-brass-200/15 bg-black/10 p-4"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brass-300/10 text-brass-200"><i data-lucide="shield-check" class="h-5 w-5"></i></span><p class="text-xs leading-5 text-white/70">Data pendaftaran digunakan untuk proses verifikasi keanggotaan.</p></div></div></div>
      <div class="registration-form-panel p-6 sm:p-9 lg:p-12"><div class="mb-7 flex items-start justify-between gap-4"><div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-brass-600">Pendaftaran anggota</p><h3 class="mt-2 text-2xl font-bold tracking-tight text-saka-900 sm:text-3xl">Ceritakan tentang dirimu</h3><p class="mt-2 text-sm leading-6 text-stone-600">Lengkapi informasi berikut untuk memulai proses pendaftaran.</p></div><span class="hidden h-11 w-11 shrink-0 place-items-center rounded-2xl border border-saka-900/10 bg-white/60 text-saka-700 sm:grid"><i data-lucide="clipboard-pen-line" class="h-5 w-5"></i></span></div>
        <form method="POST" action="{{ route('public.register') }}" class="grid gap-4 sm:grid-cols-2">
          @csrf
          <div><label for="reg-name" class="mb-2 block text-[13px] font-semibold text-saka-900">Nama lengkap <span class="text-maroon-600">*</span></label><input id="reg-name" name="name" value="{{ old('name') }}" type="text" autocomplete="name" maxlength="120" required placeholder="Nama sesuai identitas" class="registration-input w-full rounded-xl border border-saka-900/15 px-4 py-3.5 text-sm"></div>
          <div><label for="reg-school" class="mb-2 block text-[13px] font-semibold text-saka-900">Sekolah / pangkalan <span class="text-maroon-600">*</span></label><input id="reg-school" name="school" value="{{ old('school') }}" type="text" maxlength="120" required placeholder="Nama sekolah atau pangkalan" class="registration-input w-full rounded-xl border border-saka-900/15 px-4 py-3.5 text-sm"></div>
          <div><label for="reg-golongan" class="mb-2 block text-[13px] font-semibold text-saka-900">Golongan <span class="text-maroon-600">*</span></label><select id="reg-golongan" name="golongan" required class="registration-input w-full rounded-xl border border-saka-900/15 bg-surface px-4 py-3.5 text-sm"><option value="Penegak" @selected(old('golongan') === 'Penegak')>Penegak</option><option value="Pandega" @selected(old('golongan') === 'Pandega')>Pandega</option></select></div>
          <div><label for="reg-krida" class="mb-2 block text-[13px] font-semibold text-saka-900">Krida pilihan <span class="text-maroon-600">*</span></label><select id="reg-krida" name="krida_id" required class="registration-input w-full rounded-xl border border-saka-900/15 bg-surface px-4 py-3.5 text-sm">@foreach($kridas as $krida)<option value="{{ $krida->id }}" @selected(old('krida_id') == $krida->id)>Krida {{ $krida->name }}</option>@endforeach</select></div>
          <div class="sm:col-span-2"><label for="reg-whatsapp" class="mb-2 block text-[13px] font-semibold text-saka-900">Nomor WhatsApp aktif <span class="text-maroon-600">*</span></label><input id="reg-whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" type="tel" autocomplete="tel" maxlength="30" required placeholder="Contoh: 0812 3456 7890" class="registration-input w-full rounded-xl border border-saka-900/15 px-4 py-3.5 text-sm"><p class="mt-2 text-xs text-stone-500">Pastikan nomor dapat menerima pesan WhatsApp.</p></div>
          <div class="sm:col-span-2"><div class="mt-1 flex flex-col gap-3 border-t border-saka-900/10 pt-5 sm:flex-row sm:items-center sm:justify-between"><p class="text-xs leading-5 text-stone-500"><i data-lucide="lock-keyhole" class="mr-1 inline h-3.5 w-3.5 text-brass-600"></i>Informasi digunakan untuk verifikasi pendaftaran.</p><button type="submit" class="registration-submit swk-button w-full rounded-xl bg-maroon-700 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-maroon-900/15 hover:bg-maroon-800 sm:w-auto">Kirim pendaftaran <i data-lucide="arrow-right" class="h-4 w-4"></i></button></div></div>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
