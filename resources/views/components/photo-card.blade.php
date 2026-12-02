<a href="{{ route('foto.show', $photo) }}" class="card photo-card">
    <div class="thumb thumb-photo">
        <img src="{{ $photo->url }}" alt="{{ $photo->title }}" loading="lazy">
    </div>
    <div class="card-body">
        <p class="card-title">{{ $photo->title }}</p>
        <div class="card-meta">
            <span>{{ $photo->album?->title }}</span>
            <span>&hearts; {{ $photo->likes_count ?? 0 }} &middot; &#128172; {{ $photo->comments_count ?? 0 }}</span>
        </div>
    </div>
</a>
