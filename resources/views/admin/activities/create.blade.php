@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')
@section('page_title', 'Tambah Kegiatan Volunteer')

@section('content')
    <div class="v-panel v-form-panel">
        <form action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.activities.form')

            <hr class="v-divider mt-4 mb-3">

            <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('admin.activities.index') }}" class="btn btn-v-outline-dark">Batal</a>
                <button type="submit" class="btn btn-v-primary">Simpan Kegiatan</button>
            </div>
        </form>
    </div>
@endsection