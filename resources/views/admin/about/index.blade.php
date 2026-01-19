@extends('layouts.admin')

@section('title','About')

@section('content')
<h1 class="h3 mb-3">Profil Perusahaan</h1>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">{{ $about->title ?? 'Tentang Kami' }}</h5>
      <a href="{{ route('admin.about.edit') }}" class="btn btn-primary">Edit</a>
    </div>

    @if($about?->image_url)
      <img src="{{ $about->image_url }}" alt="About cover"
           class="img-fluid rounded mb-4" style="max-height:340px;object-fit:cover;">
    @endif

    @if($about?->description)
      {{-- Render HTML dari editor --}}
      <div class="fs-6 lh-base">
        {!! $about->description !!}
      </div>
    @else
      <p class="text-muted mb-0">Belum ada deskripsi.</p>
    @endif
  </div>
</div>
@endsection
