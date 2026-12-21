{{-- resources/views/otorisator/dashboard-agenda.blade.php --}}
<x-otorisator-layout>

{{-- Header --}}
<header class="mb-6">
    <h1 class="text-xl font-bold text-on-surface">Dashboard Otorisator</h1>
    <p class="text-sm text-on-surface-variant mt-1">Kelola dan pantau agenda kegiatan yang membutuhkan persetujuan Anda.</p>
</header>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

{{-- Statistik --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-amber-600 text-2xl" style="font-variation-settings: 'FILL' 1;">schedule</span>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wide">Menunggu</p>
            <p class="text-3xl font-bold text-on-surface">{{ number_format($stats['menunggu']) }}</p>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-blue-600 text-2xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wide">Diterima</p>
            <p class="text-3xl font-bold text-on-surface">{{ number_format($stats['diterima']) }}</p>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-emerald-600 text-2xl" style="font-variation-settings: 'FILL' 1;">task_alt</span>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wide">Selesai</p>
            <p class="text-3xl font-bold text-on-surface">{{ number_format($stats['selesai']) }}</p>
        </div>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-red-600 text-2xl" style="font-variation-settings: 'FILL' 1;">cancel</span>
        </div>
        <div>
            <p class="text-xs text-red-700 font-medium uppercase tracking-wide">Ditolak</p>
            <p class="text-3xl font-bold text-red-700">{{ number_format($stats['ditolak']) }}</p>
        </div>
    </div>
</div>

{{-- Agenda Terbaru --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between">
        <div>
            <h2 class="text-base font-semibold text-on-surface">Agenda Menunggu Persetujuan</h2>
            <p class="text-xs text-on-surface-variant mt-0.5">Agenda yang memerlukan persetujuan Anda</p>
        </div>
        <a href="{{ route('otorisator.agenda.index') }}" class="text-sm text-primary hover:underline font-medium">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[560px]">
            <thead class="bg-surface-container-low">
                <tr class="text-label-md text-on-surface-variant">
                    <th class="px-6 py-3">Nama Kegiatan</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Pengaju</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-variant">
                @forelse ($pendingAgendas as $agenda)
                    @php
                        $jenisIcon = match($agenda->jenis_kegiatan) {
                            'rapat' => 'groups',
                            'perjalanan_dinas' => 'directions_car',
                            'workshop_seminar' => 'school',
                            'logistik' => 'inventory_2',
                            'lainnya' => 'more_horiz',
                            default => 'event_note',
                        };
                    @endphp
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary text-[16px]" style="font-variation-settings: 'FILL' 1;">{{ $jenisIcon }}</span>
                                </div>
                                <p class="text-sm font-medium text-on-surface">{{ $agenda->nama_kegiatan }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs text-on-surface-variant">{{ $agenda->jenisKegiatanLabel() }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-on-surface">{{ $agenda->user->name ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-on-surface">{{ $agenda->tanggal->format('d M Y') }}</p>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('otorisator.agenda.show', $agenda) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition">
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">open_in_new</span>
                                Tinjau
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant/30 block mb-2">event_available</span>
                            <p class="text-sm text-on-surface-variant">Tidak ada agenda yang menunggu persetujuan saat ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</x-otorisator-layout>
