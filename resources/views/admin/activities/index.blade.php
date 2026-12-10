@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Kelola Kegiatan</h4>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">+ Tambah Kegiatan</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Batas Daftar</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td>{{ $activities->firstItem() + $loop->index }}</td>
                            <td>{{ $activity->title }}</td>
                            <td>{{ $activity->category->name }}</td>
                            <td>{{ $activity->registration_deadline->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $activity->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($activity->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $activities->links() }}
    </div>
@endsection