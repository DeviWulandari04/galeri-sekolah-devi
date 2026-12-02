@extends('layouts.admin')

@section('title', 'Kelola Komentar')
@section('heading', 'Kelola Komentar')

@section('content')
<form method="GET" action="{{ route('admin.comments.index') }}" class="filters">
    <select name="photo_id">
        <option value="">Semua foto</option>
        @foreach ($photos as $photo)
            <option value="{{ $photo->id }}" @selected(request('photo_id') == $photo->id)>{{ $photo->title }}</option>
        @endforeach
    </select>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari isi komentar...">
    <button class="btn btn-outline btn-sm" type="submit">Filter</button>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>#</th><th>Nama</th><th>Foto</th><th>Komentar</th><th>Waktu</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($comments as $comment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $comment->user?->name ?? $comment->nama }}</strong>
                    @if ($comment->email)<br><span class="small muted">{{ $comment->email }}</span>@endif
                </td>
                <td class="small muted">{{ $comment->photo?->title }}</td>
                <td style="max-width:360px">{{ $comment->isi }}</td>
                <td class="small muted">{{ $comment->created_at->diffForHumans() }}</td>
                <td>
                    <div class="table-actions">
                        <a href="{{ route('foto.show', $comment->photo) }}#comment-{{ $comment->id }}" target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" data-confirm="Hapus komentar dari {{ $comment->nama }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada komentar.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@include('components.pagination', ['paginator' => $comments])
@endsection
