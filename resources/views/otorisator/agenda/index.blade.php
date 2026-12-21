{{-- resources/views/otorisator/agenda/index.blade.php --}}
<x-otorisator-layout>

{{-- Header --}}
<div class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface">Agenda Kegiatan</h1>
    <p class="text-sm text-on-surface-variant mt-1">
        Daftar agenda yang menunggu persetujuan <span class="font-semibold text-primary">{{ auth()->user()->positionTitle() }}</span>
    </p>
</div>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">{{ session('success') }}</div>
@endif

{{-- Filter Bar --}}
<form method="GET" action="{{ route('otorisator.agenda.index') }}" id="filter-form">
    <section class="mb-5 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
        {{-- Search --}}
        <div class="relative w-full md:w-80 flex-shrink-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input type="text" name="search" id="search-input" value="{{ request('search') }}"
                   placeholder="Cari nama kegiatan, lokasi, atau pengaju..."
                   class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            {{-- Filter Tanggal --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Tanggal:</label>
                <input type="date" name="date" value="{{ request('date') }}"
                       onchange="document.getElementById('filter-form').submit()"
                       class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>

            {{-- Filter Jenis --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Jenis:</label>
                <select name="jenis" onchange="document.getElementById('filter-form').submit()"
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Agenda::JENIS_KEGIATAN as $key => $label)
                        <option value="{{ $key }}" {{ request('jenis') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Pengaju --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Pengaju:</label>
                <select name="user_id" onchange="document.getElementById('filter-form').submit()"
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Semua</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            @if (request()->hasAny(['search', 'date', 'jenis', 'user_id']))
                <a href="{{ route('otorisator.agenda.index') }}"
                   class="flex items-center gap-1 px-3 py-2 text-label-md text-on-surface-variant hover:text-error border border-outline-variant/60 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                    Reset
                </a>
            @endif
        </div>
    </section>
</form>

{{-- Table --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Nama Kegiatan</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Jenis</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Pengaju</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal Kegiatan</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Diajukan</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse ($agendas as $agenda)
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
                    <tr class="hover:bg-surface-container/40 transition-colors group">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 bg-primary/10 text-primary">
                                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">{{ $jenisIcon }}</span>
                                </div>
                                <p class="text-sm font-semibold text-on-surface truncate max-w-[200px]">{{ $agenda->nama_kegiatan }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-sm text-on-surface-variant">{{ $agenda->jenisKegiatanLabel() }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-on-surface">{{ $agenda->user->name ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-on-surface font-medium">{{ $agenda->tanggal->format('d M Y') }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">{{ $agenda->waktu }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-xs text-on-surface-variant">{{ $agenda->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('otorisator.agenda.show', $agenda) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition">
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">open_in_new</span>
                                Tinjau
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-16 text-center">
                            <span class="material-symbols-outlined text-5xl text-on-surface-variant/20 mb-3 block">event_available</span>
                            <p class="text-sm text-on-surface-variant">
                                @if (request()->hasAny(['search', 'date', 'jenis', 'user_id']))
                                    Tidak ada agenda yang sesuai dengan filter.
                                @else
                                    Tidak ada agenda yang menunggu persetujuan saat ini.
                                @endif
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($agendas->count() > 0)
    <div class="flex items-center justify-between px-5 py-3 border-t border-outline-variant/20 bg-surface-container-low/50">
        <span class="text-sm text-on-surface-variant">
            Menampilkan {{ $agendas->firstItem() ?? 0 }}–{{ $agendas->lastItem() ?? 0 }} dari {{ $agendas->total() }} agenda
        </span>
        <div>{{ $agendas->withQueryString()->links() }}</div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.getElementById('search-input').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); document.getElementById('filter-form').submit(); }
    });
</script>
@endpush

</x-otorisator-layout>
