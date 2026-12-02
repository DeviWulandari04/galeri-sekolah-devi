@extends('layouts.admin')

@section('title', 'Peta Sekolah')
@section('heading', 'Pengelolaan Peta Sekolah')

@section('content')
<div class="grid grid-2">
    <div class="admin-card">
        <h3>Informasi Lokasi</h3>
        <p class="muted small">Perubahan langsung tampil di halaman peta pengunjung.</p>

        <form method="POST" action="{{ route('admin.location.update') }}" class="form-grid" style="margin-top:18px">
            @csrf
            @method('PUT')
            <div class="form-row">
                <label for="name">Nama Sekolah</label>
                <input id="name" name="name" value="{{ old('name', $location->name) }}" maxlength="150" required>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-row">
                <label for="address">Alamat Sekolah</label>
                <textarea id="address" name="address" maxlength="500" required>{{ old('address', $location->address) }}</textarea>
                @error('address') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-row">
                <label for="google_maps_url">Link Google Maps</label>
                <input id="google_maps_url" type="url" name="google_maps_url" value="{{ old('google_maps_url', $location->google_maps_url) }}" required>
                @error('google_maps_url') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label for="latitude">Latitude</label>
                    <input id="latitude" type="number" step="any" name="latitude" value="{{ old('latitude', $location->latitude) }}" required>
                    @error('latitude') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-row">
                    <label for="longitude">Longitude</label>
                    <input id="longitude" type="number" step="any" name="longitude" value="{{ old('longitude', $location->longitude) }}" required>
                    @error('longitude') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <div class="admin-card">
        <h3>Pratinjau</h3>
        <p><strong>{{ $location->name }}</strong></p>
        <p class="muted">{{ $location->address }}</p>
        <p class="small muted">Koordinat: {{ $location->latitude }}, {{ $location->longitude }}</p>
        <a href="{{ route('peta') }}" target="_blank" class="btn btn-outline btn-sm">Lihat halaman peta &rarr;</a>
        <a href="{{ $location->google_maps_url }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Buka link Google Maps &rarr;</a>
    </div>
</div>
@endsection
