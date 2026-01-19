@extends('layouts.admin')

@section('content')
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Proyek</h3>
  <a href="{{ route('admin.projects.create') }}" class="btn btn-success">+ Tambah Proyek</a>
</div>

<table class="table table-bordered align-middle">
  <thead>
    <tr>
      <th>Nama</th>
      <th>Kategori</th>
      <th>Status</th>
      <th style="width:260px">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($projects as $p)
      <tr>
        <td>{{ $p->name }}</td>
        <td>{{ $p->category === \App\Models\Project::CATEGORY_DESIGN_BUILD ? 'Perancangan & Pembangunan' : 'Pemeliharaan' }}</td>
        <td>{{ $p->status === \App\Models\Project::STATUS_COMPLETED ? 'Completed' : 'In Progress' }}</td>
        <td>
          <a href="{{ route('admin.projects.edit',$p) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

          @if($p->status !== \App\Models\Project::STATUS_COMPLETED)
            <form action="{{ route('admin.projects.complete',$p) }}" method="POST" class="d-inline">
              @csrf
              <button class="btn btn-sm btn-success">Tandai Selesai</button>
            </form>
          @endif

          <form action="{{ route('admin.projects.destroy',$p) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-muted">Belum ada proyek.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $projects->links() }}
@endsection
