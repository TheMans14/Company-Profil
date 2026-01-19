@extends('layouts.public')

@section('title', 'Beranda — Euphorbia LandScape')

@section('content')
<style>
  .img-cover {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .card {
    background: #fff;
    border-radius: .75rem;
    box-shadow: 0 1px 2px rgba(0,0,0,.06), 0 1px 1px -1px rgba(0,0,0,.06);
    transition: box-shadow 0.3s ease;
  }
  .card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .chip {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    font-size: .75rem;
    padding: .25rem .5rem;
    border-radius: 9999px;
    background: #e6f9f0;
    color: #0f5132;
    border: 1px solid #bbefdf;
  }
</style>

{{-- HERO --}}
<section class="relative mb-12">
  <div class="relative h-[38vh] sm:h-[42vh] md:h-[50vh] lg:h-[56vh] overflow-hidden">
    <img class="absolute inset-0 w-full h-full object-cover"
         src="{{ asset('images/hero-garden.jpg') }}" alt="Hero background">
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 to-black/30"></div>

    <div class="relative max-w-7xl mx-auto h-full flex items-center px-4 sm:px-6 lg:px-8">
      <div class="text-white">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold drop-shadow-lg">
          Euphorbia LandScape
        </h1>
        <p class="mt-3 max-w-3xl text-white/90">
          Landscape Construction . Maintenance . Design & Build . Plant Supplier . Indoorplant . Nursery 
        </p>
        <div class="mt-6 flex gap-3">
          <a href="{{ route('site.contact') }}"
             class="inline-flex items-center rounded-xl px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white">
            Kontak
          </a>
          <a href="{{ route('site.about') }}"
             class="inline-flex items-center rounded-xl px-4 py-2 bg-white/95 hover:bg-white text-emerald-700">
            Tentang Kami
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ABOUT --}}
@php
  use Illuminate\Support\Str;
  $aboutText = Str::limit(strip_tags(
      data_get($about, 'content') ?? data_get($about, 'description') ?? ''
  ), 260);
  $aboutImage = $about && data_get($about,'image')
    ? Storage::url(data_get($about,'image'))
    : asset('images/hero-garden.jpg');
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
  <div class="grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h2 class="text-2xl md:text-3xl font-bold mb-4">Tentang Perusahaan</h2>
      <p class="text-gray-700">{{ $aboutText ?: 'Euphorbia LandScape adalah perusahaan yang bergerak di bidang kontraktor pertamanan.' }}</p>
      <a href="{{ route('site.about') }}" class="inline-block mt-5 text-emerald-700 hover:text-emerald-800 font-medium">
        Baca selengkapnya →
      </a>
    </div>
    <div>
      <img src="{{ $aboutImage }}" class="rounded-lg shadow-lg w-full" alt="Tentang perusahaan">
    </div>
  </div>
</section>

{{-- PROYEK --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl md:text-3xl font-bold">Proyek On Progress</h2>
    <a href="{{ route('site.projects') }}" class="text-emerald-700 hover:text-emerald-800 font-medium">Lihat semua</a>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($projects ?? [] as $p)
      @php
        $pTitle = data_get($p,'title') ?? data_get($p,'name') ?? 'Project';
        $pImg   = data_get($p,'image') ?? data_get($p,'cover') ?? null;
        $pImg   = $pImg ? Storage::url($pImg) : asset('images/placeholder-wide.jpg');
      @endphp
      <article class="card overflow-hidden">
        <div class="aspect-[16/9] relative">
          <img class="img-cover" src="{{ $pImg }}" alt="{{ $pTitle }}" loading="lazy">
        </div>
        <div class="p-4">
          <span class="chip mb-3">ON PROGRESS</span>
          <h3 class="font-semibold">{{ $pTitle }}</h3>
        </div>
      </article>
    @empty
      <p class="text-stone-600 mt-4">Belum ada proyek on progress.</p>
    @endforelse
  </div>
</section>

{{-- PORTOFOLIO --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl md:text-3xl font-bold">Portofolio</h2>
    <a href="{{ route('site.portfolio') }}" class="text-emerald-700 hover:text-emerald-800 font-medium">Lihat semua</a>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse (($portfolios ?? collect())->take(3) as $pf)
      @php
        $pfTitle = data_get($pf,'title') ?? data_get($pf,'name') ?? 'Portofolio';
        $pfImg   = data_get($pf,'image') ?? data_get($pf,'cover') ?? null;
        $pfImg   = $pfImg ? Storage::url($pfImg) : asset('images/placeholder-wide.jpg');
      @endphp
      <article class="card overflow-hidden">
        <div class="aspect-[16/9] relative">
          <img class="img-cover" src="{{ $pfImg }}" alt="{{ $pfTitle }}" loading="lazy">
        </div>
        <div class="p-4">
          <h3 class="font-semibold">{{ $pfTitle }}</h3>
        </div>
      </article>
    @empty
      <p class="text-stone-600 mt-4">Belum ada portofolio.</p>
    @endforelse
  </div>
</section>

{{-- KATALOG TANAMAN --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl md:text-3xl font-bold">Katalog Tanaman</h2>
    <a href="{{ route('site.plants') }}" class="text-emerald-700 hover:text-emerald-800 font-medium">Lihat katalog</a>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse (($plants ?? collect())->take(3) as $pl)
      @php
        $plTitle = data_get($pl,'title') ?? data_get($pl,'name') ?? 'Tanaman';
        $plImg   = data_get($pl,'image') ?? data_get($pl,'photo') ?? null;
        $plImg   = $plImg ? Storage::url($plImg) : asset('images/placeholder-square.jpg');
      @endphp
      <article class="card overflow-hidden">
        <div class="aspect-square relative">
          <img class="img-cover" src="{{ $plImg }}" alt="{{ $plTitle }}" loading="lazy">
        </div>
        <div class="p-4">
          <h3 class="font-semibold">{{ $plTitle }}</h3>
        </div>
      </article>
    @empty
      <p class="text-stone-600 mt-4">Belum ada tanaman pilihan.</p>
    @endforelse
  </div>
</section>
@endsection
