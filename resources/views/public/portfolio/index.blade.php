@extends('layouts.public')

@section('title', 'Portofolio')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    // untuk chip filter
    $active = request('category'); 
    $chipBase = 'inline-flex items-center px-5 py-2 rounded-full text-sm ring-1 transition';
    $chipOn   = 'bg-emerald-600 text-white ring-emerald-600 shadow-[0_0_10px_rgba(16,185,129,.15)]';
    $chipOff  = 'bg-white text-gray-700 ring-gray-200 hover:bg-emerald-50 hover:ring-emerald-500';
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Filter kategori --}}
    <div class="flex flex-wrap items-center gap-3 mb-6">
        <a href="{{ route('site.portfolio') }}"
           class="{{ $chipBase }} {{ $active ? $chipOff : $chipOn }}">
            View All
        </a>

        @foreach($categories as $cat)
            @php $on = $active === $cat->slug; @endphp
            <a href="{{ route('site.portfolio', ['category' => $cat->slug]) }}"
               class="{{ $chipBase }} {{ $on ? $chipOn : $chipOff }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    {{-- Grid kartu portofolio --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($portfolios as $p)
            @php
                // tentukan URL gambar TANPA onerror JS
                $img = $p->image
                    ? (Str::startsWith($p->image, ['http://', 'https://', '/storage/'])
                        ? $p->image
                        : Storage::url($p->image))
                    : asset('images/placeholder.jpg');

                $slug = $p->slug ?: $p->id;
                $firstCat = $p->categories->first();
            @endphp

            <a href="{{ route('site.portfolio.show', ['slug' => $slug]) }}"
               class="group block rounded-2xl overflow-hidden bg-white ring-1 ring-gray-200 hover:ring-emerald-500 hover:shadow-lg transition">
                <div class="aspect-[16/10] overflow-hidden">
                    <img
                        src="{{ $img }}"
                        alt="{{ $p->name }}"
                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-900">{{ $p->name }}</h3>

                    @if($firstCat)
                        <span class="inline-block mt-2 rounded-full bg-emerald-50 text-emerald-700 text-xs px-3 py-1">
                            {{ $firstCat->name }}
                        </span>
                    @endif
                </div>
            </a>
        @empty
            <p class="col-span-full text-gray-500">Belum ada portofolio.</p>
        @endforelse
    </div>

    {{-- Pagination (kalau dipakai) --}}
    @if(method_exists($portfolios, 'links'))
        <div class="mt-8">
            {{ $portfolios->withQueryString()->links() }}
        </div>
    @endif
</section>
@endsection
