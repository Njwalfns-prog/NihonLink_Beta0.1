<x-app-layout>
    <x-slot name="header">
        <h2>{{ $isAdmin ? 'Dashboard Admin' : 'Dashboard Saya' }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="dashboard-alert dashboard-alert--success" role="status">{{ session('status') }}</div>
            @endif

            <section class="dashboard-welcome">
                <div class="dashboard-welcome__text">
                    <h3 class="dashboard-welcome__title">Halo, <span>{{ auth()->user()->name }}</span>!</h3>
                    @if ($isAdmin)
                        <p class="dashboard-welcome__desc">Tinjau pengajuan lokasi dari komunitas sebelum tampil di peta.</p>
                    @else
                        <p class="dashboard-welcome__desc">Ajukan tempat menarik dan pantau status pengajuanmu di sini.</p>
                    @endif
                </div>
                @unless ($isAdmin)
                    <a href="{{ route('places.create') }}" class="btn btn--primary">＋ Ajukan Tempat</a>
                @endunless
            </section>

            @if ($isAdmin)
                <section class="dashboard-card" style="margin-top: 1.5rem; padding: 1.5rem;">
                    <div class="dashboard-card__header">
                        <h3 class="dashboard-card__title">Pengajuan menunggu persetujuan</h3>
                        <span>{{ $pendingCount }}</span>
                    </div>
                    <p class="dashboard-empty__desc">Periksa informasi dan foto lokasi sebelum menyetujui.</p>
                    <a href="{{ route('admin.places.pending') }}" class="btn btn--primary" style="margin-top: 1rem;">Lihat Pengajuan</a>
                    <a href="{{ route('admin.places.index') }}" class="btn btn--outline" style="margin-top: 1rem; margin-left: .5rem;">Kelola Tempat</a>
                </section>
            @else
                <section class="dashboard-card" style="margin-top: 1.5rem; padding: 1.5rem;">
                    <div class="dashboard-card__header">
                        <h3 class="dashboard-card__title">Pengajuan Tempat Saya</h3>
                        <span>{{ $places->count() }} pengajuan</span>
                    </div>
                    @forelse ($places as $place)
                        <article style="display:flex; justify-content:space-between; gap:1rem; align-items:center; padding:1rem 0; border-bottom:1px solid #e5e7eb;">
                            <div>
                                <h4 style="font-weight:600;">{{ $place->name }}</h4>
                                <p style="font-size:.9rem; color:#6b7280;">{{ ucfirst($place->category) }} · Diajukan {{ $place->created_at->format('d M Y') }}</p>
                            </div>
                            @php($statusLabel = ['pending' => 'Menunggu persetujuan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'])
                            <span class="dashboard-stat-card__label">{{ $statusLabel[$place->status] ?? ucfirst($place->status) }}</span>
                        </article>
                    @empty
                        <div class="dashboard-empty" style="padding:2rem 0;">
                            <p class="dashboard-empty__title">Belum ada pengajuan tempat</p>
                            <p class="dashboard-empty__desc">Tempat yang kamu ajukan akan tampil di sini beserta statusnya.</p>
                        </div>
                    @endforelse
                </section>
            @endif

            <div class="dashboard-links" style="margin-top:1.5rem;">
                <a href="{{ route('home') }}" class="dashboard-link-card"><span class="dashboard-link-card__icon">🗺️</span><span>Lihat Peta</span><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                <a href="{{ $isAdmin ? route('admin.places.index') : route('places.index') }}" class="dashboard-link-card"><span class="dashboard-link-card__icon">📍</span><span>{{ $isAdmin ? 'Kelola Tempat' : 'Daftar Tempat' }}</span><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                <a href="{{ route('profile.edit') }}" class="dashboard-link-card"><span class="dashboard-link-card__icon">⚙️</span><span>Pengaturan Profil</span><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</x-app-layout>
