@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('page_title', 'Edit Kegiatan Volunteer')

@section('content')
    <div class="v-panel v-form-panel">
        <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.activities.form')

            <hr class="v-divider mt-4 mb-3">

            <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('admin.activities.index') }}" class="btn btn-v-outline-dark">Batal</a>
                <button type="submit" class="btn btn-v-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection