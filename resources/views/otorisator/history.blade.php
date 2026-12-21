<x-otorisator-layout>

{{-- Header --}}
<div class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface">Riwayat Tanda Tangan</h1>
    <p class="text-sm text-on-surface-variant mt-1">Semua dokumen yang sudah berhasil Anda tandatangani.</p>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('otorisator.history') }}" id="filter-form-history">
    <div class="mb-5 flex flex-col md:flex-row gap-3 items-stretch md:items-center">
        <div class="relative w-full md:w-80 flex-shrink-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama dokumen..."
                   class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        </div>
        <input type="date" name="date" value="{{ request('date') }}"
               onchange="document.getElementById('filter-form-history').submit()"
               class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-container text-white text-sm font-semibold rounded-lg transition">
            Cari
        </button>
        @if (request()->hasAny(['search', 'date']))
            <a href="{{ route('otorisator.history') }}" class="px-4 py-2 border border-outline-variant text-on-surface-variant text-sm rounded-lg hover:bg-surface-container transition">Reset</a>
        @endif
    </div>
</form>

{{-- Table --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[640px]">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Nama Dokumen</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Pengaju</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Jabatan</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal TTD</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Status Dok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse ($history as $record)
                    @php
                        $sub = $record->submission;
                        $posLabel = $record->position === 'kaur' ? 'KaUr Keuangan & SDM FIT' : 'Wakil Dekan II';
                    @endphp
                    <tr class="hover:bg-surface-container/30 transition-colors">
                        <td class="px-5 py-4">
                            <p class="text-sm font-semibold text-on-surface">{{ $sub->document_type }}</p>
                            <p class="text-xs font-mono text-on-surface-variant mt-0.5">{{ $sub->no_ktn ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-on-surface">{{ $sub->user->name ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-primary/10 text-primary border border-primary/20">
                                {{ $posLabel }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-on-surface">{{ $record->signed_at->format('d M Y') }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $record->signed_at->format('H:i') }}</p>
                        </td>
                        <td class="px-5 py-4">
                            @switch($sub->status)
                                @case('completed')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-green-50 text-green-700 border border-green-200">
                                        <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">check_circle</span> Selesai
                                    </span>
                                    @break
                                @case('in_review')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span> Diproses
                                    </span>
                                    @break
                                @case('revision')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="material-symbols-outlined text-[12px]">refresh</span> Revisi
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-red-50 text-red-600 border border-red-200">
                                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Ditolak
                                    </span>
                                    @break
                                @default
                                    <span class="text-xs text-on-surface-variant">-</span>
                            @endswitch
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant/30 block mb-2">history</span>
                            <p class="text-sm text-on-surface-variant">Belum ada riwayat tanda tangan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($history->hasPages())
        <div class="px-5 py-4 border-t border-outline-variant/50">
            {{ $history->withQueryString()->links() }}
        </div>
    @endif
</div>

</x-otorisator-layout>
