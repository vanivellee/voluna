@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4">Daftar Kegiatan</h2>

        <form action="{{ route('activities.index') }}" method="GET" class="card card-body shadow-sm border-0 mb-4">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Cari judul, penyelenggara, atau kata kunci..." value="{{ request('q') }}">
                </div>
                <div class="col-md-2">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="lokasi" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location }}" @selected(request('lokasi') === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}" title="Kegiatan mulai dari tanggal">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                </div>
            </div>

            @if (request()->filled('q') || request()->filled('kategori') || request()->filled('lokasi') || request()->filled('tanggal'))
                <div class="mt-2">
                    <a href="{{ route('activities.index') }}" class="small text-decoration-none">&times; Reset pencarian</a>
                </div>
            @endif
        </form>

        <p class="text-muted">Menampilkan {{ $activities->total() }} kegiatan</p>

        <div class="row g-4">
            @forelse ($activities as $activity)
                <div class="col-md-6 col-lg-4">
                    @include('activities.card')
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-search fs-1 d-block mb-2"></i>
                    Kegiatan tidak ditemukan. Coba kata kunci atau filter lain.
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $activities->links() }}
        </div>
    </div>
@endsection