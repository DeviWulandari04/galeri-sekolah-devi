@extends('layouts.public')

@section('title', $album->title.' | Galeri Sekolah')
@section('hide-footer', '1')

@section('content')
<section class="section">
    <div class="container">
        <a href="{{ route('album.index') }}" class="btn btn-ghost btn-sm">&larr; Kembali ke daftar album</a>

        <div class="section-head" style="margin-top:22px">
            <span class="eyebrow">Album &middot; {{ $album->photos_count }} foto</span>
            <h2>{{ $album->title }}</h2>
            <p>{{ $album->description ?: 'Album ini belum memiliki deskripsi.' }}</p>
            <p class="small muted">Dibuat {{ $album->created_at->diffForHumans() }}</p>
        </div>

        @if ($album->photos->isEmpty())
            <div class="empty">
                <h3>Album ini belum memiliki foto</h3>
                <p class="muted">Foto ditambahkan oleh admin melalui halaman unggah.</p>
            </div>
        @else
            <div class="grid auto-grid-photo">
                @foreach ($album->photos as $photo)
                    @include('components.photo-card', ['photo' => $photo])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
