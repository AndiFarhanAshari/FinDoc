{{-- resources/views/user/agenda/index.blade.php --}}
<x-user-layout>

<div x-data="{ openCreateModal: {{ (request('create') || $errors->any()) ? 'true' : 'false' }} }">

{{-- ===== Page Header ===== --}}
<div class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface">Agenda Kegiatan</h1>
    <div class="flex items-center gap-1.5 text-body-sm text-on-surface-variant mt-1">
        <span class="text-primary font-medium">Semua Agenda Kegiatan Anda</span>
    </div>
</div>

{{-- Flash message --}}
@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-body-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

{{-- ===== Search & Filter Bar ===== --}}
<form method="GET" action="{{ route('user.agenda.index') }}" id="filter-form">
    <section class="mb-5 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">

        {{-- Search --}}
        <div class="relative w-full md:w-80 flex-shrink-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input
                type="text"
                name="search"
                id="search-input"
                value="{{ request('search') }}"
                placeholder="Cari nama kegiatan atau lokasi..."
                class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-body-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
            >
        </div>

        {{-- Filters & Create Button --}}
        <div class="flex items-center gap-3 flex-wrap">

            {{-- Sort --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Urutkan:</label>
                <select
                    name="sort"
                    id="sort-select"
                    onchange="document.getElementById('filter-form').submit()"
                    class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                >
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            {{-- Status Filter --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Status:</label>
                <select
                    name="status"
                    id="status-select"
                    onchange="document.getElementById('filter-form').submit()"
                    class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                >
                    <option value="" {{ !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="menunggu"  {{ request('status') === 'menunggu'  ? 'selected' : '' }}>Menunggu</option>
                    <option value="diterima"  {{ request('status') === 'diterima'  ? 'selected' : '' }}>Diterima</option>
                    <option value="ditolak"   {{ request('status') === 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="selesai"   {{ request('status') === 'selesai'   ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            {{-- Jenis Filter --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Jenis:</label>
                <select
                    name="jenis"
                    id="jenis-select"
                    onchange="document.getElementById('filter-form').submit()"
                    class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                >
                    <option value="" {{ !request('jenis') ? 'selected' : '' }}>Semua Jenis</option>
                    @foreach (\App\Models\Agenda::JENIS_KEGIATAN as $key => $label)
                        <option value="{{ $key }}" {{ request('jenis') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Reset filter --}}
            @if (request()->hasAny(['search', 'status', 'jenis', 'sort']))
                <a href="{{ route('user.agenda.index') }}"
                   class="flex items-center gap-1 px-3 py-2 text-label-md text-on-surface-variant hover:text-error border border-outline-variant/60 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                    Reset
                </a>
            @endif

            {{-- Buat Agenda button --}}
            <button
                type="button"
                @click="openCreateModal = true"
                class="flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-on-primary text-label-md rounded-lg transition-all shadow-sm ml-auto md:ml-0 flex-shrink-0 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Buat Agenda
            </button>
        </div>
    </section>
</form>

{{-- ===== Agenda Table ===== --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Nama Kegiatan</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Jenis</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Jadwal</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Lokasi</th>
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
                    $statusClass = match($agenda->status) {
                        'menunggu'   => 'bg-amber-50 text-amber-700 border-amber-200',
                        'diterima'   => 'bg-blue-50 text-blue-700 border-blue-200',
                        'ditolak'    => 'bg-red-50 text-red-600 border-red-200',
                        'dibatalkan' => 'bg-surface-container text-on-surface-variant border-outline-variant',
                        'selesai'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        default      => 'bg-surface-container text-on-surface-variant border-outline-variant',
                    };
                @endphp
                <tr class="hover:bg-surface-container/40 transition-colors group">

                    {{-- Nama Kegiatan + Status --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 bg-primary/10 text-primary">
                                <span class="material-symbols-outlined text-[18px]">{{ $jenisIcon }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-body-sm font-semibold text-on-surface truncate max-w-[200px]">{{ $agenda->nama_kegiatan }}</p>
                                <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full border {{ $statusClass }}">
                                    {{ $agenda->statusLabel() }}
                                </span>
                            </div>
                        </div>
                    </td>

                    {{-- Jenis --}}
                    <td class="px-5 py-4">
                        <span class="text-body-sm text-on-surface-variant">{{ $agenda->jenisKegiatanLabel() }}</span>
                    </td>

                    {{-- Jadwal --}}
                    <td class="px-5 py-4">
                        <p class="text-body-sm text-on-surface font-medium">{{ $agenda->tanggal->translatedFormat('d M Y') }}</p>
                        <p class="text-[11px] text-on-surface-variant mt-0.5">{{ $agenda->waktu }}</p>
                    </td>

                    {{-- Lokasi --}}
                    <td class="px-5 py-4">
                        <div class="flex items-start gap-1.5 max-w-[180px]">
                            <span class="material-symbols-outlined text-[14px] text-on-surface-variant mt-0.5 flex-shrink-0">location_on</span>
                            <span class="text-body-sm text-on-surface-variant line-clamp-2">{{ $agenda->lokasi }}</span>
                        </div>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('user.agenda.show', $agenda) }}"
                               class="px-3 py-1.5 text-label-md border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary rounded-lg transition-all">
                                Detail
                            </a>

                            @if ($agenda->canBeDeleted())
                                <form method="POST" action="{{ route('user.agenda.destroy', $agenda) }}"
                                      id="delete-form-{{ $agenda->id }}"
                                      onsubmit="return confirm('Yakin ingin menghapus agenda ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container/20 rounded-lg transition-all">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" class="py-16 text-center">
                        <span class="material-symbols-outlined text-5xl text-on-surface-variant/20 mb-3 block">event_busy</span>
                        <p class="text-body-sm text-on-surface-variant mb-3">
                            @if (request()->hasAny(['search', 'status', 'jenis']))
                                Tidak ada agenda yang sesuai dengan filter.
                            @else
                                Belum ada agenda yang dibuat.
                            @endif
                        </p>
                        @if (request()->hasAny(['search', 'status', 'jenis']))
                            <a href="{{ route('user.agenda.index') }}"
                               class="inline-flex items-center gap-1 text-label-md text-primary hover:underline">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                                Hapus filter
                            </a>
                        @else
                            <button
                                type="button"
                                @click="openCreateModal = true"
                                class="inline-flex items-center gap-1.5 text-label-md text-primary font-medium hover:underline cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                                Buat Agenda Pertama Anda
                            </button>
                        @endif
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Footer: pagination --}}
    @if ($agendas->count() > 0)
    <div class="flex items-center justify-between px-5 py-3 border-t border-outline-variant/20 bg-surface-container-low/50">
        <span class="text-body-sm text-on-surface-variant">
            Menampilkan {{ $agendas->firstItem() ?? 0 }}–{{ $agendas->lastItem() ?? 0 }}
            dari {{ $agendas->total() }} agenda
        </span>
        <div class="flex items-center gap-1">

            {{-- Prev --}}
            @if ($agendas->onFirstPage())
                <span class="w-7 h-7 flex items-center justify-center rounded-md border border-outline-variant/30 text-on-surface-variant/30 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                </span>
            @else
                <a href="{{ $agendas->previousPageUrl() }}"
                   class="w-7 h-7 flex items-center justify-center rounded-md border border-outline-variant hover:bg-surface-container text-on-surface-variant transition-colors">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($agendas->getUrlRange(max(1, $agendas->currentPage() - 1), min($agendas->lastPage(), $agendas->currentPage() + 1)) as $page => $url)
                <a href="{{ $url }}"
                   class="w-7 h-7 flex items-center justify-center rounded-md text-label-md transition-colors
                          {{ $page == $agendas->currentPage()
                              ? 'bg-primary text-on-primary border border-primary'
                              : 'border border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
                    {{ $page }}
                </a>
            @endforeach

            {{-- Next --}}
            @if ($agendas->hasMorePages())
                <a href="{{ $agendas->nextPageUrl() }}"
                   class="w-7 h-7 flex items-center justify-center rounded-md border border-outline-variant hover:bg-surface-container text-on-surface-variant transition-colors">
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </a>
            @else
                <span class="w-7 h-7 flex items-center justify-center rounded-md border border-outline-variant/30 text-on-surface-variant/30 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </span>
            @endif

        </div>
    </div>
    @endif
</div>

    {{-- Pop-up Modal Buat Agenda --}}
    @include('user.agenda.partials.modal-create')
</div>

{{-- Search on Enter --}}
@push('scripts')
<script>
    document.getElementById('search-input').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('filter-form').submit();
        }
    });
</script>
@endpush

</x-user-layout>
