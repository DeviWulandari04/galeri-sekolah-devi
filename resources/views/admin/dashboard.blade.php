@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('head')
<style>
    .quick-action {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        height: 100%;
        padding: 20px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }
    .quick-action:hover {
        transform: translateY(-2px);
        border-color: var(--orange);
        box-shadow: var(--shadow);
    }
    .quick-icon {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 13px;
        background: var(--peach);
        color: var(--orange-deep);
        display: grid;
        place-items: center;
    }
    .quick-icon svg { width: 22px; height: 22px; }
    .quick-action h3 { margin: 0 0 4px; font-size: 1.02rem; }
    .quick-action p { margin: 0; color: var(--muted); font-size: 0.82rem; line-height: 1.4; }
</style>
@endsection

@section('content')
<div class="grid grid-4">
    <a href="{{ route('unggah.create') }}" class="quick-action">
        <span class="quick-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 16V4m0 0L8 8m4-4 4 4" />
                <path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" />
            </svg>
        </span>
        <span>
            <h3>Unggah Foto</h3>
        </span>
    </a>

    <a href="{{ route('admin.albums.index') }}" class="quick-action">
        <span class="quick-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <path d="M3 9h18M8 4v5" />
            </svg>
        </span>
        <span>
            <h3>Kelola Album</h3>
        </span>
    </a>

    <a href="{{ route('admin.photos.index') }}" class="quick-action">
        <span class="quick-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="2" />
                <circle cx="8.5" cy="9" r="1.5" />
                <path d="m4 17 5-5 4 4 2-2 5 5" />
            </svg>
        </span>
        <span>
            <h3>Kelola Foto</h3>
        </span>
    </a>

    <a href="{{ route('admin.comments.index') }}" class="quick-action">
        <span class="quick-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 15a3 3 0 0 1-3 3H8l-4 3V6a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v9Z" />
                <path d="M8 9h8M8 12h5" />
            </svg>
        </span>
        <span>
            <h3>Kelola Komentar</h3>
        </span>
    </a>
</div>

<div class="grid grid-2" style="margin-top:22px">
    <div class="admin-card">
        <h3>Album terbaru</h3>
        @if ($recentAlbums->isEmpty())
            <p class="muted small">Belum ada album.</p>
        @else
            <table style="min-width:0">
                <tbody>
                @foreach ($recentAlbums as $album)
                    <tr>
                        <td><strong>{{ $album->title }}</strong><br><span class="small muted">{{ $album->photos_count }} foto</span></td>
                        <td style="text-align:right"><a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-outline btn-sm">Edit</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
        <a href="{{ route('admin.albums.index') }}" class="btn btn-ghost btn-sm" style="margin-top:12px">Kelola album &rarr;</a>
    </div>

    <div class="admin-card">
        <h3>Komentar terbaru</h3>
        @if ($recentComments->isEmpty())
            <p class="muted small">Belum ada komentar.</p>
        @else
            <div class="comment-list" style="margin-top:10px">
                @foreach ($recentComments as $comment)
                    <div class="comment-item">
                        <div class="comment-head"><span class="comment-name">{{ $comment->nama }}</span><span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span></div>
                        <p class="comment-text">{{ \Illuminate\Support\Str::limit($comment->isi, 90) }}</p>
                        <p class="small muted"> pada {{ $comment->photo?->title }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('admin.comments.index') }}" class="btn btn-ghost btn-sm" style="margin-top:12px">Kelola komentar &rarr;</a>
    </div>
</div>

<div class="admin-card" style="margin-top:22px">
    <h3>Informasi Lokasi Sekolah</h3>
    <p><strong>{{ $location->name }}</strong></p>
    <p class="muted">{{ $location->address }}</p>
    <a href="{{ route('admin.location.edit') }}" class="btn btn-outline btn-sm">Ubah informasi</a>
</div>
@endsection
