<x-app-layout>
    <x-slot name="header">
        <div class="place-list-heading">
            <h2 class="place-list-title">Daftar Tempat</h2>
            <p>Jelajahi lokasi budaya Jepang yang sudah diverifikasi komunitas.</p>
        </div>
    </x-slot>

    <section class="place-list-page">
        @if (session('status'))
            <div class="place-list-alert" role="status">{{ session('status') }}</div>
        @endif

        <div class="place-list-toolbar">
            <div>
                <p class="place-list-eyebrow">PETA NIHONLINK</p>
                <h3>{{ $places->count() }} lokasi tersedia</h3>
                <p>Tempat-tempat ini sudah lolos verifikasi admin.</p>
            </div>
            <div class="place-list-actions">
                <a href="{{ route('home') }}" class="place-list-button place-list-button--secondary">Lihat Peta</a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.places.index') }}" class="place-list-button place-list-button--secondary">Kelola Tempat</a>
                        <a href="{{ route('admin.places.create') }}" class="place-list-button place-list-button--primary">Tambah Tempat</a>
                    @else
                        <a href="{{ route('places.create') }}" class="place-list-button place-list-button--primary">Ajukan Tempat</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="place-list-button place-list-button--primary">Masuk untuk Mengajukan</a>
                @endauth
            </div>
        </div>

        <div class="place-list-card">
            @if ($places->isEmpty())
                <div class="place-list-empty">
                    <h3>Belum ada tempat untuk ditampilkan</h3>
                    <p>Tempat yang disetujui admin akan muncul di sini.</p>
                </div>
            @else
                <div class="place-list-table-wrap">
                    <table class="place-list-table">
                        <thead>
                            <tr>
                                <th scope="col">Tempat</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($places as $place)
                                <tr>
                                    <td>
                                        <div class="place-list-name-cell">
                                            @if ($place->image)
                                                <img class="place-list-photo" src="{{ $place->image_url }}" alt="Foto {{ $place->name }}" loading="lazy">
                                            @else
                                                <div class="place-list-photo place-list-photo--empty" aria-label="Tidak ada foto">Tidak ada foto</div>
                                            @endif
                                            <div>
                                                <h4>{{ $place->name }}</h4>
                                                <span>Disetujui</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="place-list-category">{{ $place->category }}</span></td>
                                    <td>
                                        <a class="place-list-coordinates" href="https://www.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}" target="_blank" rel="noopener noreferrer">
                                            {{ number_format((float) $place->latitude, 5) }}, {{ number_format((float) $place->longitude, 5) }}
                                            <span>Buka peta ↗</span>
                                        </a>
                                    </td>
                                    <td><p class="place-list-description">{{ $place->description ?: 'Belum ada deskripsi.' }}</p></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
