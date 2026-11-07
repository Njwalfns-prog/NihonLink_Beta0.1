<x-app-layout>
    <x-slot name="header">
        <h2>Pengajuan Tempat Menunggu Persetujuan</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="dashboard-alert dashboard-alert--success" role="status">{{ session('status') }}</div>
            @endif

            @forelse ($places as $place)
                <article class="dashboard-card" style="padding:1.5rem; margin-bottom:1rem;">
                    <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <div>
                            <h3 class="dashboard-card__title">{{ $place->name }}</h3>
                            <p>{{ ucfirst($place->category) }} · Diajukan {{ $place->created_at->format('d M Y') }}</p>
                            <p style="color:#6b7280;">Pengaju: {{ $place->submitter?->name ?? 'Akun dihapus' }}</p>
                        </div>
                        <p>Koordinat: {{ $place->latitude }}, {{ $place->longitude }}</p>
                    </div>

                    @if ($place->description)
                        <p style="margin-top:1rem;">{{ $place->description }}</p>
                    @endif
                    @if ($place->image)
                        <img src="{{ asset('storage/' . $place->image) }}" alt="Foto {{ $place->name }}" style="max-width:20rem; max-height:14rem; object-fit:cover; border-radius:.5rem; margin-top:1rem;">
                    @endif

                    <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
                        <form method="POST" action="{{ route('admin.places.approve', $place) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn--primary">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.places.reject', $place) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn--outline-dark">Tolak</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="dashboard-card" style="padding:2rem;">
                    <h3 class="dashboard-card__title">Tidak ada pengajuan tertunda</h3>
                    <p>Pengajuan baru dari user akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
