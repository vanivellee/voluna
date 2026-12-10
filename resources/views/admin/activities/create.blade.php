@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')

@section('content')
    <h4 class="mb-3">Tambah Kegiatan Baru</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.activities.form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection