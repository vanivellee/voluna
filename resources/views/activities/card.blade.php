<div class="v-card {{ !empty($large) ? 'v-card-lg' : '' }}">
    @if ($activity->poster)
        <img src="{{ asset('storage/' . $activity->poster) }}" alt="{{ $activity->title }}" class="v-card-img">
    @else
        <div class="v-card-img-placeholder"></div>
    @endif

    <div class="v-card-body">
        <span class="v-badge {{ $activity->category->badgeClass() }}">{{ $activity->category->name }}</span>

        <h3 class="v-card-title">{{ $activity->title }}</h3>

        @empty($large)
            <p class="v-card-organizer">{{ $activity->organizer }}</p>
        @endempty

        <div class="v-meta"><i class="bi bi-geo-alt"></i> {{ $activity->location }}</div>
        <div class="v-meta"><i class="bi bi-calendar"></i> {{ $activity->start_date->translatedFormat('d F Y') }}</div>

        @if (!empty($large))
            <p class="v-card-text">{{ \Illuminate\Support\Str::limit($activity->description, 90) }}</p>
        @else
            <div class="mb-3"></div>
        @endif

        <a href="{{ route('activities.show', $activity) }}" class="btn btn-v-outline-blue w-100 mt-auto">Lihat Detail</a>
    </div>
</div>