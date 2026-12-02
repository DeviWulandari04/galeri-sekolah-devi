@extends('layouts.admin')

@section('title', 'Tambah Album')
@section('heading', 'Tambah Album')

@section('content')
<div class="admin-card" style="max-width:720px">
    <form method="POST" action="{{ route('admin.albums.store') }}" class="form-grid">
        @csrf
        <div class="form-row">
            <label for="title">Judul Album</label>
            <input id="title" name="title" value="{{ old('title') }}" maxlength="120" required placeholder="Contoh: Kegiatan Pramuka">
            @error('title') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div class="form-row">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" maxlength="1000" placeholder="Deskripsi singkat album">{{ old('description') }}</textarea>
            @error('description') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary">Simpan Album</button>
            <a href="{{ route('admin.albums.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
