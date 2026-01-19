@extends('layouts.admin')

@section('title','Edit About')

@section('content')
<h1 class="h3 mb-3">Edit Profil Perusahaan</h1>

<form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="card">
  @csrf
  @method('PUT')
  <div class="card-body">

    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="title" class="form-control" value="{{ old('title', $about->title ?? 'Tentang Kami') }}" required>
      @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Deskripsi (HTML)</label>
      <textarea name="description" rows="14" class="form-control">{{ old('description', $about->description) }}</textarea>
      <div class="form-text">Boleh pakai tag HTML (h2, p, ul/li, strong, dsb).</div>
      @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Gambar (opsional)</label>
      <input type="file" name="image" class="form-control">
      <div class="form-text">Maks 2MB. JPG/PNG/WEBP.</div>
      @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    @if($about?->image_url)
      <img src="{{ $about->image_url }}" class="img-fluid rounded mb-3" alt="Preview" style="max-height:240px;object-fit:cover;">
    @endif

    <div class="d-flex gap-2">
      <a href="{{ route('admin.about.index') }}" class="btn btn-outline-secondary">Batal</a>
      <button class="btn btn-primary">Simpan</button>
    </div>
  </div>
</form>
@endsection
