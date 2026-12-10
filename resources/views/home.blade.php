@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="v-hero">
        <div class="container">
            <h1>Temukan Kegiatan Volunteer Impianmu</h1>
            <p>Voluna hadir sebagai portal informasi terpusat yang memudahkan kamu menemukan berbagai kegiatan kerelawanan dari beragam penyelenggara dalam satu tempat.</p>
            <a href="{{ route('activities.index') }}" class="btn btn-v-primary">Jelajahi Kegiatan</a>
        </div>
    </section>

    <section class="container pb-5">
        <div class="v-section-heading">
            <h2>Kegiatan Volunteer Terbaru</h2>
            <p class="mb-0">Pilih kegiatan yang sesuai dengan minat dan lokasimu</p>
        </div>

        <div class="row g-4">
            @forelse ($latestActivities as $activity)
                <div class="col-md-6 col-lg-4">
                    @include('activities.card', ['large' => true])
                </div>
            @empty
                <p class="text-center">Belum ada kegiatan yang tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection