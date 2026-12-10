<div class="card h-100 shadow-sm border-0">
    @if ($activity->poster)
        <img src="{{ asset('storage/' . $activity->poster) }}" class="card-img-top" alt="{{ $activity->title }}" style="height: 180px; object-fit: cover;">
    @else
        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center" style="height: 180px;">
            <i class="bi bi-image text-secondary fs-1"></i>
        </div>
    @endif

    <div class="card-body d-flex flex-column">
        <span class="badge bg-primary-subtle text-primary align-self-start mb-2">{{ $activity->category->name }}</span>
        <h5 class="card-title">{{ $activity->title }}</h5>
        <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> {{ $activity->location }}</p>
        <p class="text-muted small mb-3"><i class="bi bi-calendar-event"></i> {{ $activity->start_date->format('d M Y') }}</p>
        <a href="{{ route('activities.show', $activity) }}" class="btn btn-outline-primary mt-auto">Lihat Detail</a>
    </div>
</div>