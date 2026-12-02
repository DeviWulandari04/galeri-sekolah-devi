@php($location = \App\Models\SchoolLocation::current())

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>Galeri Sekolah</h4>
                <p class="small">Dokumentasi kegiatan, karya, dan cerita sekolah dalam satu tempat yang hangat.</p>
            </div>
            <div>
                <h4>Jelajahi</h4>
                <p class="small"><a href="{{ route('galeri') }}">Galeri Foto</a></p>
                <p class="small"><a href="{{ route('album.index') }}">Daftar Album</a></p>
                @if (auth('admin')->check())
                    <p class="small"><a href="{{ route('unggah.create') }}">Unggah Foto</a></p>
                @endif
                <p class="small"><a href="{{ route('peta') }}">Peta Sekolah</a></p>
                <p class="small"><a href="{{ route('admin.login') }}">Area Admin</a></p>
            </div>
            <div>
                <h4>Lokasi</h4>
                <p class="small">{{ $location->name }}</p>
                <p class="small">{{ $location->address }}</p>
                <p class="small"><a href="{{ $location->google_maps_url }}" target="_blank" rel="noopener">Lihat di Google Maps &rarr;</a></p>
            </div>
        </div>
        <div class="footer-bottom">&copy; {{ date('Y') }} Galeri Sekolah. Dibuat dengan Laravel.</div>
    </div>
</footer>
