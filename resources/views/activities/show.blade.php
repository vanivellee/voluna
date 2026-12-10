@extends('layouts.app')

@section('title', $activity->title)

@section('content')
    <div class="container py-5">
        <a href="{{ route('activities.index') }}" class="text-decoration-none d-inline-block mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar kegiatan
        </a>

        <div class="row g-4">
            <div class="col-lg-5">
                @if ($activity->poster)
                    <img src="{{ asset('storage/' . $activity->poster) }}" alt="{{ $activity->title }}" class="img-fluid rounded shadow-sm w-100">
                @else
                    <div class="bg-secondary-subtle rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                        <i class="bi bi-image text-secondary" style="font-size: 4rem;"></i>
                    </div>
                @endif
            </div>

            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary mb-2">{{ $activity->category->name }}</span>
                @if ($activity->status === 'selesai')
                    <span class="badge bg-secondary mb-2">Pendaftaran Ditutup</span>
                @endif

                <h1 class="fw-bold h2">{{ $activity->title }}</h1>

                <ul class="list-unstyled text-muted mb-4">
                    <li class="mb-1"><i class="bi bi-building"></i> {{ $activity->organizer }}</li>
                    <li class="mb-1"><i class="bi bi-geo-alt"></i> {{ $activity->location }}</li>
                    <li class="mb-1"><i class="bi bi-calendar-event"></i> {{ $activity->start_date->format('d M Y') }} &ndash; {{ $activity->end_date->format('d M Y') }}</li>
                    <li class="mb-1"><i class="bi bi-alarm"></i> Batas daftar: {{ $activity->registration_deadline->format('d M Y') }}</li>
                </ul>

                @if ($activity->status === 'aktif')
                    <a href="{{ $activity->registration_url }}" target="_blank" rel="noopener" class="btn btn-primary btn-lg w-100 mb-4">
                        Daftar Sekarang <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                @else
                    <button class="btn btn-secondary btn-lg w-100 mb-4" disabled>Pendaftaran Sudah Ditutup</button>
                @endif

                <h5 class="fw-bold">Deskripsi</h5>
                <p style="white-space: pre-line;">{{ $activity->description }}</p>

                <h5 class="fw-bold mt-4">Persyaratan</h5>
                <ul>
                    @foreach (preg_split('/\r\n|\r|\n/', $activity->requirements) as $requirement)
                        @if (trim($requirement) !== '')
                            <li>{{ $requirement }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection