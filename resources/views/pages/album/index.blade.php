@extends('layouts.public')

@section('title', 'Daftar Album | Galeri Sekolah')
@section('hide-footer', '1')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Daftar Album</span>
            <h2>Pilih album favoritmu</h2>
            <p>Setiap album berisi kumpulan foto dari satu kegiatan atau tema.</p>
        </div>

        <form method="GET" action="{{ route('album.index') }}" class="album-filter">
            <div class="album-filter-row">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau deskripsi album..." aria-label="Cari album">
                <select name="sort" aria-label="Urutkan album">
                    <option value="newest" @selected($sort === 'newest')>Terbaru</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
                    <option value="title" @selected($sort === 'title')>Judul A&ndash;Z</option>
                    <option value="photos" @selected($sort === 'photos')>Foto Terbanyak</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                @if ($search !== '' || $sort !== 'newest')
                    <a href="{{ route('album.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </div>
            @if ($search !== '')
                <p class="hint" style="margin-top:10px">Hasil pencarian untuk &ldquo;{{ $search }}&rdquo;.</p>
            @endif
        </form>

        @if ($albums->isEmpty())
            <div class="empty">
                @if ($search !== '')
                    <h3>Album tidak ditemukan</h3>
                    <p class="muted">Coba kata kunci lain atau reset pencarian.</p>
                    <a href="{{ route('album.index') }}" class="btn btn-primary">Reset Pencarian</a>
                @else
                    <h3>Belum ada album</h3>
                    <p class="muted">Album baru akan muncul di sini setelah ditambahkan oleh admin.</p>
                    @if (auth('admin')->check())
                        <a href="{{ route('unggah.create') }}" class="btn btn-primary">Buat Album</a>
                    @else
                        <a href="{{ route('galeri') }}" class="btn btn-primary">Lihat Galeri</a>
                    @endif
                @endif
            </div>
        @else
            <div class="grid auto-grid">
                @foreach ($albums as $album)
                    @include('components.album-card', ['album' => $album])
                @endforeach
            </div>
            @include('components.pagination', ['paginator' => $albums])
        @endif
    </div>
</section>
@endsection
