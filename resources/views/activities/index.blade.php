@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
    <div class="container py-5">
        <form action="{{ route('activities.index') }}" method="GET" class="v-panel">
            <h1 class="h3 mb-4">Cari Kegiatan Volunteer</h1>

            <div class="row g-3 align-items-center mb-3">
                <div class="col">
                    <div class="v-search">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" class="form-control v-input" placeholder="Cari nama kegiatan, penyelenggara, atau kata kunci..." value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-v-primary">Cari</button>
                </div>
            </div>

            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="v-label">Bidang / Kategori</label>
                    <select name="kategori" class="form-select v-input" onchange="this.form.submit()">
                        <option value="">Semua Bidang</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="v-label">Lokasi</label>
                    <select name="lokasi" class="form-select v-input" onchange="this.form.submit()">
                        <option value="">Semua Lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location }}" @selected(request('lokasi') === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="v-label">Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal" class="form-control v-input" value="{{ request('tanggal') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3 d-grid">
                    <a href="{{ route('activities.index') }}" class="btn btn-v-light">Reset Filter</a>
                </div>
            </div>
        </form>

        <p class="v-result-count">Menampilkan {{ $activities->total() }} kegiatan volunteer tersedia</p>

        <div class="row g-4">
            @forelse ($activities as $activity)
                <div class="col-md-6 col-lg-4">
                    @include('activities.card')
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-search fs-1 d-block mb-2"></i>
                    Kegiatan tidak ditemukan. Coba kata kunci atau filter lain.
                </div>
            @endforelse
        </div>

        {{ $activities->links() }}
    </div>
@endsection