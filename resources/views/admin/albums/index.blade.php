@extends('layouts.admin')

@section('title', 'Kelola Album')
@section('heading', 'Kelola Album')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:18px;flex-wrap:wrap">
    <p class="muted" style="margin:0">Total {{ $albums->total() }} album di galeri.</p>
    <a href="{{ route('admin.albums.create') }}" class="btn btn-primary">+ Tambah Album</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>#</th><th>Judul</th><th>Slug</th><th>Foto</th><th>Dibuat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($albums as $album)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $album->title }}</strong></td>
                <td class="small muted">{{ $album->slug }}</td>
                <td>{{ $album->photos_count }}</td>
                <td class="small muted">{{ $album->created_at->format('d M Y') }}</td>
                <td>
                    <div class="table-actions">
                        <a href="{{ route('album.show', $album) }}" target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                        <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" data-confirm="Hapus album &quot;{{ $album->title }}&quot; beserta seluruh fotonya?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada album.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@include('components.pagination', ['paginator' => $albums])
@endsection
