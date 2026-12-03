@extends('layouts.app')

@section('title', 'Saka Wira Kartika · Selamat Datang')
@section('meta_description', 'Portal Saka Wira Kartika: pembinaan, kecakapan, dan pengabdian generasi muda.')

@section('content')
<section class="mx-auto my-10 flex min-h-[65vh] max-w-4xl items-center justify-center rounded-3xl border border-saka-300/50 bg-surface px-4 py-16 text-center shadow-xl shadow-saka-900/10 sm:px-6"><div class="swk-reveal" data-reveal><span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-saka-800 text-brass-200 shadow-lg"><i data-lucide="compass" class="h-8 w-8"></i></span><p class="mt-6 text-[10px] font-bold uppercase tracking-[.2em] text-brass-600">Pramuka Matra Darat · TNI AD</p><h1 class="mt-3 text-3xl font-bold tracking-tight text-saka-900 sm:text-4xl">Saka Wira Kartika</h1><p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-stone-600">Portal pembinaan, kecakapan, dan pengabdian generasi muda.</p><a href="{{ route('home') }}" class="swk-button mt-7 rounded-xl bg-maroon-700 px-5 py-3 text-sm font-bold text-brass-100 hover:bg-maroon-800">Kunjungi halaman utama <i data-lucide="arrow-right" class="h-4 w-4"></i></a></div></section>
@endsection
