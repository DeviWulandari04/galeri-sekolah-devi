@extends('layouts.admin')

@section('title', 'Edit Album')
@section('heading', 'Edit Album')

@section('content')
<div class="admin-card" style="max-width:720px">
    <form method="POST" action="{{ route('admin.albums.update', $album) }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="form-row">
            <label for="title">Judul Album</label>
            <input id="title" name="title" value="{{ old('title', $album->title) }}" maxlength="120" required>
            @error('title') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" maxlength="1000">{{ old('description', $album->description) }}</textarea>
            @error('description') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <p class="hint">Slug saat ini: <strong>{{ $album->slug }}</strong> (akan disesuaikan otomatis jika judul diubah).</p>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.albums.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
