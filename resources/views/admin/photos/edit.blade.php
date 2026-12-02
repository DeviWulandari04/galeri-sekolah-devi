@extends('layouts.admin')

@section('title', 'Edit Foto')
@section('heading', 'Edit Foto')

@section('content')
<div class="admin-card" style="max-width:820px">
    <img src="{{ $photo->url }}" alt="{{ $photo->title }}" style="width:100%;max-height:340px;object-fit:contain;border-radius:12px;background:var(--peach-soft)">

    <form method="POST" action="{{ route('admin.photos.update', $photo) }}" class="form-grid" style="margin-top:22px">
        @csrf
        @method('PUT')
        <div class="form-row">
            <label for="title">Judul Foto</label>
            <input id="title" name="title" value="{{ old('title', $photo->title) }}" maxlength="150" required>
            @error('title') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row">
            <label for="album_id">Album</label>
            <select id="album_id" name="album_id" required>
                @foreach ($albums as $album)
                    <option value="{{ $album->id }}" @selected(old('album_id', $photo->album_id) == $album->id)>{{ $album->title }}</option>
                @endforeach
            </select>
            @error('album_id') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row">
            <label for="caption">Caption</label>
            <textarea id="caption" name="caption" maxlength="1000">{{ old('caption', $photo->caption) }}</textarea>
        </div>
        <div class="form-row" style="max-width:220px">
            <label for="position">Urutan</label>
            <input id="position" type="number" name="position" min="0" max="9999" value="{{ old('position', $photo->position) }}">
        </div>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.photos.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
