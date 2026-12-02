@extends('layouts.public')

@section('title', 'Beranda | Galeri Sekolah')

@section('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .home-photo-section { padding-bottom: 12px; }
    </style>
@endsection

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">Galeri Sekolah</span>
            <h1>Cerita sekolah,<br><span>dalam setiap foto.</span></h1>
            <p>Selamat datang di galeri digital {{ $location->name }}. Lihat dokumentasi kegiatan, karya siswa, dan momen berharga yang dibagikan oleh komunitas sekolah.</p>
            <div class="hero-actions">
                <a href="{{ route('galeri') }}" class="btn btn-primary">Jelajahi Galeri &rarr;</a>
                @if (auth('admin')->check())
                    <a href="{{ route('unggah.create') }}" class="btn btn-outline">Unggah Foto</a>
                @else
                    <a href="{{ route('album.index') }}" class="btn btn-outline">Lihat Album</a>
                @endif
            </div>
        </div>
        <div class="hero-visual">
            @if ($photos->first())
                <img src="{{ $photos->first()->url }}" alt="{{ $photos->first()->title }}">
            @else
                <div style="height:330px;border-radius:20px;display:grid;place-items:center;background:#fff;color:#b98b62;font-weight:700">Foto pertama Anda akan tampil di sini</div>
            @endif
            <div class="hero-float">&hearts; {{ $photos->sum('likes_count') }} apresiasi</div>
        </div>
    </div>
</section>

<section class="section section--peach">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Album Pilihan</span>
            <h2>Kumpulan momen terbaru</h2>
            <p>Setiap album menyimpan cerita berbeda dari kehidupan sekolah.</p>
        </div>

        @if ($albums->isEmpty())
            <div class="empty">
                <h3>Belum ada album</h3>
                <p class="muted">Album akan tampil di sini setelah ditambahkan oleh admin.</p>
                @if (auth('admin')->check())
                    <a href="{{ route('unggah.create') }}" class="btn btn-primary">Buat Album</a>
                @else
                    <a href="{{ route('galeri') }}" class="btn btn-primary">Lihat Galeri</a>
                @endif
            </div>
        @else
            <div class="grid auto-grid">
                @foreach ($albums as $album)
                    @include('components.album-card', ['album' => $album])
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section home-photo-section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Foto Terbaru</span>
            <h2>Sekilas dari galeri</h2>
            <p>Foto terbaru dari dokumentasi sekolah.</p>
        </div>

        @if ($photos->isEmpty())
            <div class="empty">
                <h3>Belum ada foto</h3>
                <p class="muted">Foto akan tampil di sini setelah diunggah oleh admin.</p>
            </div>
        @else
            <div class="grid auto-grid-photo">
                @foreach ($photos as $photo)
                    @include('components.photo-card', ['photo' => $photo])
                @endforeach
            </div>
            <div style="text-align:center;margin-top:26px">
                <a href="{{ route('galeri') }}" class="btn btn-outline">Lihat semua foto</a>
            </div>
        @endif
    </div>
</section>

@include('components.school-map', ['location' => $location])
@endsection
