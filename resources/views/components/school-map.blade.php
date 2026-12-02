@php
    $mapData = [
        'name' => $location->name,
        'address' => $location->address,
        'lat' => (float) $location->latitude,
        'lng' => (float) $location->longitude,
    ];
@endphp

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Peta Sekolah</span>
            <h2>Temukan lokasi kami</h2>
            <p>Lihat posisi sekolah pada peta interaktif dan dapatkan petunjuk arah langsung ke titik yang benar.</p>
        </div>

        <div class="peta-layout">
            <div id="map"></div>
            <div class="card map-info">
                <div>
                    <span class="eyebrow">Lokasi</span>
                    <h2>{{ $location->name }}</h2>
                </div>
                <div>
                    <p class="muted small">Alamat sekolah</p>
                    <p>{{ $location->address }}</p>
                </div>
                <a class="btn btn-primary btn-block"
                   href="https://www.google.com/maps/dir/?api=1&destination={{ $location->latitude }},{{ $location->longitude }}"
                   target="_blank" rel="noopener">Petunjuk Arah &rarr;</a>
                <a class="btn btn-outline btn-block" href="{{ $location->google_maps_url }}" target="_blank" rel="noopener">Buka di Google Maps</a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        if (!window.L) return;
        const info = @json($mapData);

        const map = L.map('map').setView([info.lat, info.lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        const icon = L.divIcon({
            className: '',
            html: '<div class="map-pin"></div>',
            iconSize: [34, 34],
            iconAnchor: [17, 34],
            popupAnchor: [0, -32],
        });

        const content = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = info.name;
        const address = document.createElement('div');
        address.textContent = info.address;
        content.appendChild(title);
        content.appendChild(address);

        L.marker([info.lat, info.lng], { icon: icon })
            .addTo(map)
            .bindPopup(content)
            .openPopup();
    })();
</script>
@endpush
