<x-app-layout>
    <x-slot name="header">
        <div class="suggestion-page-heading">
            <h2 class="place-suggestion-title">Ajukan Tempat Baru</h2>
            <p>Bantu komunitas menemukan tempat menarik di sekitar mereka.</p>
        </div>
    </x-slot>

    <div class="suggestion-page">
        <div class="suggestion-card">
            <a href="{{ route('home') }}" class="suggestion-back-link"><span aria-hidden="true">←</span> Kembali ke Beranda</a>

            <div class="suggestion-notice">
                <p>Setiap tempat akan diperiksa admin sebelum ditampilkan di peta publik.</p>
            </div>

            <form method="POST" action="{{ route('places.store') }}" enctype="multipart/form-data" class="suggestion-form">
                @csrf

                <div class="suggestion-field">
                    <label for="place-name">Nama Tempat</label>
                    <input id="place-name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Kedai Sakura" required>
                    @error('name') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-field">
                    <label for="place-category">Kategori</label>
                    <input id="place-category" type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Kuliner, komunitas, toko" required>
                    @error('category') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-field">
                    <label for="place-description">Deskripsi <span>(opsional)</span></label>
                    <textarea id="place-description" name="description" rows="4" placeholder="Ceritakan sedikit tentang tempat ini">{{ old('description') }}</textarea>
                    @error('description') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-coordinates">
                    <div class="suggestion-field">
                        <label for="latitude">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}" placeholder="Pilih titik pada peta" required>
                        @error('latitude') <p class="suggestion-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="suggestion-field">
                        <label for="longitude">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}" placeholder="Pilih titik pada peta" required>
                        @error('longitude') <p class="suggestion-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="suggestion-field">
                    <div class="suggestion-map-heading">
                        <label for="map">Titik Lokasi</label>
                        <span>Klik peta untuk memilih lokasi</span>
                    </div>
                    <div id="map" class="suggestion-map"></div>
                </div>

                <div class="suggestion-field">
                    <label for="place-image">Foto Tempat <span>(opsional)</span></label>
                    <input id="place-image" type="file" name="image" accept="image/*">
                    @error('image') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-actions">
                    <a href="{{ route('home') }}" class="suggestion-cancel">Batal</a>
                    <button type="submit" class="suggestion-submit">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map', { zoomControl: false }).setView([-2.5, 118.0], 5);
        const zoomControl = L.control.zoom({ position: 'topright' }).addTo(map);
        zoomControl._zoomInButton.textContent = 'Perbesar';
        zoomControl._zoomInButton.setAttribute('aria-label', 'Perbesar peta');
        zoomControl._zoomOutButton.textContent = 'Perkecil';
        zoomControl._zoomOutButton.setAttribute('aria-label', 'Perkecil peta');

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;
        map.on('click', (event) => {
            const lat = event.latlng.lat.toFixed(6);
            const lng = event.latlng.lng.toFixed(6);
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            if (marker) marker.setLatLng(event.latlng);
            else marker = L.marker(event.latlng).addTo(map);
        });

        function syncMapFromInputs() {
            const lat = Number.parseFloat(document.getElementById('latitude').value);
            const lng = Number.parseFloat(document.getElementById('longitude').value);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) return;
            const point = L.latLng(lat, lng);
            if (marker) marker.setLatLng(point);
            else marker = L.marker(point).addTo(map);
            map.setView(point, map.getZoom());
        }

        document.getElementById('latitude').addEventListener('input', syncMapFromInputs);
        document.getElementById('longitude').addEventListener('input', syncMapFromInputs);
        syncMapFromInputs();
    </script>
</x-app-layout>
