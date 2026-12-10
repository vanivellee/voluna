@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')
    <h4 class="mb-3">Edit Kegiatan</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.activities.form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection