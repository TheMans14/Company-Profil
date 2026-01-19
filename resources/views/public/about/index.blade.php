@extends('layouts.public')
@section('title','Tentang Kami')
@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
  <h1 class="text-3xl font-bold mb-6">Tentang Kami</h1>
  @if($about)
    <div class="prose prose-stone max-w-none">
      {!! nl2br(e($about->content ?? $about->description ?? '')) !!}
    </div>
  @else
    <p>Konten belum tersedia.</p>
  @endif
</section>
@endsection
