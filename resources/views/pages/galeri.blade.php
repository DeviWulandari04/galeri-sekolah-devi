@extends('layouts.public')

@section('title', 'Galeri Foto | Galeri Sekolah')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Galeri Foto</span>
            <h2>Semua momen sekolah</h2>
            <p>{{ $photos->total() }} foto telah dibagikan oleh komunitas sekolah.</p>
        </div>

        @if ($photos->isEmpty())
            <div class="empty">
                <h3>Galeri masih kosong</h3>
                <p class="muted">Foto akan ditambahkan oleh admin galeri sekolah.</p>
                @if (auth('admin')->check())
                    <a href="{{ route('unggah.create') }}" class="btn btn-primary">Unggah Foto</a>
                @else
                    <a href="{{ route('album.index') }}" class="btn btn-primary">Lihat Album</a>
                @endif
            </div>
        @else
            <div class="grid auto-grid-photo">
                @foreach ($photos as $photo)
                    @include('components.photo-card', ['photo' => $photo])
                @endforeach
            </div>
            @include('components.pagination', ['paginator' => $photos])
        @endif
    </div>
</section>
@endsection
