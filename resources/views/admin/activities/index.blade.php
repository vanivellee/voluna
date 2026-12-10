@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')
@section('page_title', 'Dashboard Kelola Kegiatan')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="v-stat">
                <div class="v-stat-label">Total Kegiatan</div>
                <div class="v-stat-value">{{ $totalCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="v-stat">
                <div class="v-stat-label">Status Aktif</div>
                <div class="v-stat-value">{{ $activeCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="v-stat">
                <div class="v-stat-label">Status Selesai</div>
                <div class="v-stat-value">{{ $finishedCount }}</div>
            </div>
        </div>
    </div>

    <div class="v-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h2 class="v-panel-title">Daftar Kegiatan Volunteer</h2>
            <a href="{{ route('admin.activities.create') }}" class="btn btn-v-primary">+ Tambah Kegiatan Baru</a>
        </div>

        <div class="table-responsive">
            <table class="table v-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Kegiatan</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Batas Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td>{{ $activities->firstItem() + $loop->index }}</td>
                            <td class="v-title-cell">{{ $activity->title }}</td>
                            <td>{{ $activity->category->name }}</td>
                            <td>{{ $activity->location }}</td>
                            <td>{{ $activity->registration_deadline->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="v-status v-status-{{ $activity->status }}">{{ ucfirst($activity->status) }}</span>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.activities.edit', $activity) }}" class="btn-v-edit">Edit</a>
                                <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-v-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $activities->links() }}
    </div>
@endsection