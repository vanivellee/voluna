@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="bg-primary text-white py-5">
        <div class="container text-center py-4">
            <h1 class="display-5 fw-bold">Temukan Kegiatan Volunteer</h1>
            <p class="lead mb-4">Satu tempat untuk mencari informasi kegiatan relawan di berbagai bidang, lalu daftar langsung ke penyelenggaranya.</p>
            <a href="{{ route('activities.index') }}" class="btn btn-light btn-lg fw-semibold">Jelajahi Kegiatan</a>
        </div>
    </section>

    <div class="container py-5">
        <h4 class="fw-bold mb-3">Bidang Kegiatan</h4>
        <div class="d-flex flex-wrap gap-2 mb-5">
            @foreach ($categories as $category)
                <a href="{{ route('activities.index', ['kategori' => $category->slug]) }}" class="btn btn-outline-primary">
                    {{ $category->name }}
                    <span class="badge bg-primary ms-1">{{ $category->activities_count }}</span>
                </a>
            @endforeach
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Kegiatan Terbaru</h4>
            <a href="{{ route('activities.index') }}" class="text-decoration-none">Lihat semua &rarr;</a>
        </div>

        <div class="row g-4">
            @forelse ($latestActivities as $activity)
                <div class="col-md-6 col-lg-4">
                    @include('activities.card')
                </div>
            @empty
                <p class="text-muted">Belum ada kegiatan yang tersedia.</p>
            @endforelse
        </div>
    </div>
@endsection