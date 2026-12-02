@extends('layouts.admin')

@section('title', 'Kelola Foto')
@section('heading', 'Kelola Foto')

@section('content')
<form method="GET" action="{{ route('admin.photos.index') }}" class="filters">
    <select name="album_id">
        <option value="">Semua album</option>
        @foreach ($albums as $album)
            <option value="{{ $album->id }}" @selected(request('album_id') == $album->id)>{{ $album->title }}</option>
        @endforeach
    </select>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul foto...">
    <button class="btn btn-outline btn-sm" type="submit">Filter</button>
</form>

<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap">
    <p class="muted small" style="margin:0">Total {{ $photos->total() }} foto. Centang foto untuk menghapus sekaligus.</p>
    <form id="bulk-form" method="POST" action="{{ route('admin.photos.bulk-delete') }}" data-confirm="Hapus semua foto yang dipilih?">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">Hapus Foto Terpilih</button>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th><input type="checkbox" id="check-all" aria-label="Pilih semua"></th>
                <th>#</th><th>Foto</th><th>Album</th><th>Suka</th><th>Komentar</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($photos as $photo)
            <tr>
                <td><input type="checkbox" class="row-check" name="ids[]" value="{{ $photo->id }}" form="bulk-form" aria-label="Pilih {{ $photo->title }}"></td>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <img src="{{ $photo->url }}" alt="{{ $photo->title }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px" loading="lazy">
                        <strong>{{ $photo->title }}</strong>
                    </div>
                </td>
                <td class="small muted">{{ $photo->album?->title }}</td>
                <td>{{ $photo->likes_count }}</td>
                <td>{{ $photo->comments_count }}</td>
                <td>
                    <div class="table-actions">
                        <a href="{{ route('foto.show', $photo) }}" target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                        <a href="{{ route('admin.photos.edit', $photo) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" data-confirm="Hapus foto &quot;{{ $photo->title }}&quot;?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">Belum ada foto.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@include('components.pagination', ['paginator' => $photos])
@endsection
