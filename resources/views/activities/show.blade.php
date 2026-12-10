@extends('layouts.app')

@section('title', $activity->title)

@section('content')
    <div class="container py-5">
        <div class="v-detail">
            <a href="{{ route('activities.index') }}" class="v-back-link">&larr; Kembali ke Daftar Kegiatan</a>

            @if ($activity->poster)
                <img src="{{ asset('storage/' . $activity->poster) }}" alt="{{ $activity->title }}" class="v-detail-banner">
            @else
                <div class="v-detail-banner-placeholder"></div>
            @endif

            <div class="v-detail-card">
                <div class="d-flex flex-wrap gap-2">
                    <span class="v-badge {{ $activity->category->badgeClass() }}">{{ $activity->category->name }}</span>
                    @if ($activity->status === 'aktif')
                        <span class="v-badge v-badge-green">Pendaftaran Dibuka</span>
                    @else
                        <span class="v-badge v-badge-neutral">Pendaftaran Ditutup</span>
                    @endif
                </div>

                <h1 class="v-detail-title">{{ $activity->title }}</h1>

                <div class="v-info-box">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="v-info-item">
                                <i class="bi bi-people"></i>
                                <div>
                                    <div class="v-info-label">Penyelenggara</div>
                                    <div class="v-info-value">{{ $activity->organizer }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="v-info-item">
                                <i class="bi bi-geo-alt"></i>
                                <div>
                                    <div class="v-info-label">Lokasi</div>
                                    <div class="v-info-value">{{ $activity->location }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="v-info-item">
                                <i class="bi bi-calendar3"></i>
                                <div>
                                    <div class="v-info-label">Tanggal Pelaksanaan</div>
                                    <div class="v-info-value">
                                        @if ($activity->start_date->isSameDay($activity->end_date))
                                            {{ $activity->start_date->translatedFormat('d F Y') }}
                                        @elseif ($activity->start_date->isSameMonth($activity->end_date))
                                            {{ $activity->start_date->format('d') }} &ndash; {{ $activity->end_date->translatedFormat('d F Y') }}
                                        @else
                                            {{ $activity->start_date->translatedFormat('d F Y') }} &ndash; {{ $activity->end_date->translatedFormat('d F Y') }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="v-info-item">
                                <i class="bi bi-calendar-check"></i>
                                <div>
                                    <div class="v-info-label">Batas Pendaftaran</div>
                                    <div class="v-info-value">{{ $activity->registration_deadline->translatedFormat('d F Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="v-divider">

                <h2 class="v-subheading">Deskripsi Kegiatan</h2>
                <p class="v-description">{{ $activity->description }}</p>

                <hr class="v-divider">

                <h2 class="v-subheading">Persyaratan Relawan</h2>
                <ul class="v-requirements">
                    @foreach (preg_split('/\r\n|\r|\n/', $activity->requirements) as $requirement)
                        @if (trim($requirement) !== '')
                            <li>{{ $requirement }}</li>
                        @endif
                    @endforeach
                </ul>

                <hr class="v-divider">

                <div class="text-center">
                    @if ($activity->status === 'aktif')
                        <a href="{{ $activity->registration_url }}" target="_blank" rel="noopener" class="btn btn-v-primary btn-v-lg">
                            Daftar Sekarang <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                        <p class="v-note">Anda akan diarahkan ke formulir pendaftaran resmi penyelenggara pada tab baru.</p>
                    @else
                        <button class="btn btn-v-light btn-v-lg" disabled>Pendaftaran Sudah Ditutup</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection