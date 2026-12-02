<a href="{{ route('album.show', $album) }}" class="card album-card">
    <div class="thumb">
        @if ($album->cover_url)
            <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" loading="lazy">
        @else
            <div style="width:100%;height:100%;display:grid;place-items:center;color:#b98b62">Belum ada foto</div>
        @endif
        <span class="badge">{{ $album->photos_count ?? $album->photos()->count() }} foto</span>
    </div>
    <div class="card-body">
        <p class="card-title">{{ $album->title }}</p>
        <div class="card-meta">
            <span>{{ $album->created_at->diffForHumans() }}</span>
            <span>Lihat album &rarr;</span>
        </div>
    </div>
</a>
