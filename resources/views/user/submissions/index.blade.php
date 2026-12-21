{{-- resources/views/user/submissions/index.blade.php --}}
<x-user-layout>

{{-- ===== Page Header ===== --}}
<div class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface">Pertanggungan</h1>
    <div class="flex items-center gap-1.5 text-body-sm text-on-surface-variant mt-1">
        <span class="text-primary font-medium">Semua Pengajuan Pertanggungan Anda</span>
    </div>
</div>

{{-- Flash message --}}
@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-body-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

{{-- ===== Search & Filter Bar ===== --}}
<form method="GET" action="{{ route('user.documents.index') }}" id="filter-form">
    <section class="mb-5 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">

        {{-- Search --}}
        <div class="relative w-full md:w-80 flex-shrink-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input
                type="text"
                name="search"
                id="search-input"
                value="{{ request('search') }}"
                placeholder="Cari nama dokumen atau No KTN/Kuitansi..."
                class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-body-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
            >
        </div>

        {{-- Filters & Upload Button --}}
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
                    <option value="in_review" {{ request('status') === 'in_review' ? 'selected' : '' }}>Diproses</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="revision"  {{ request('status') === 'revision'  ? 'selected' : '' }}>Revisi</option>
                    <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            {{-- Reset filter (tampil jika ada filter aktif) --}}
            @if (request()->hasAny(['search', 'status', 'sort']))
                <a href="{{ route('user.documents.index') }}"
                   class="flex items-center gap-1 px-3 py-2 text-label-md text-on-surface-variant hover:text-error border border-outline-variant/60 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                    Reset
                </a>
            @endif

            {{-- Upload button --}}
            <a
                href="{{ route('user.agenda.completed') }}"
                class="flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-on-primary text-label-md rounded-lg transition-all shadow-sm ml-auto md:ml-0 flex-shrink-0">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Ajukan
            </a>
        </div>
    </section>
</form>

{{-- ===== Document Table ===== --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">

    {{-- Table Header --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-container-low border-b border-outline-variant">
                <tr>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Nama Dokumen</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Jenis Pertanggungan</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Nominal</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">

                @forelse ($submissions as $submission)
                @php
                    $iconBg = 'bg-primary/10 text-primary';
                @endphp
                <tr class="hover:bg-surface-container/40 transition-colors group">

                    {{-- Nama Dokumen + Status badge --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 {{ $iconBg }}">
                                <span class="material-symbols-outlined text-[18px]">description</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-body-sm font-semibold text-on-surface truncate">{{ $submission->document_type }}</p>
                                @switch($submission->status)
                                    @case('in_review')
                                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">Diproses</span>
                                        @break
                                    @case('completed')
                                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                                        @break
                                    @case('revision')
                                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Revisi</span>
                                        @break
                                    @case('rejected')
                                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-600 border border-red-200">Ditolak</span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant">-</span>
                                @endswitch
                            </div>
                        </div>
                    </td>

                    {{-- Jenis Pertanggungan --}}
                    <td class="px-5 py-4">
                        <span class="text-body-sm text-on-surface-variant">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</span>
                    </td>

                    {{-- Tanggal KTN --}}
                    <td class="px-5 py-4">
                        <span class="text-body-sm text-on-surface-variant">
                            {{ $submission->tanggal_ktn ? $submission->tanggal_ktn->format('d M Y') : '-' }}
                        </span>
                    </td>

                    {{-- Nominal --}}
                    <td class="px-5 py-4">
                        <span class="text-body-sm font-medium text-on-surface">
                            {{ $submission->nominal ? 'Rp ' . number_format($submission->nominal, 0, ',', '.') : '-' }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('user.documents.show', $submission) }}"
                               class="px-3 py-1.5 text-label-md border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary rounded-lg transition-all">
                                Detail
                            </a>

                            @if ($submission->status === 'completed' && $submission->result_file_path)
                                <a href="{{ route('user.submissions.download-file', [$submission, 'result']) }}"
                                   class="px-3 py-1.5 text-label-md bg-primary hover:bg-primary/90 text-on-primary rounded-lg shadow-sm transition-all">
                                    Final
                                </a>
                            @else
                                <span class="px-3 py-1.5 text-label-md bg-surface-container text-on-surface-variant/50 rounded-lg cursor-not-allowed">
                                    Final
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" class="py-16 text-center">
                        <span class="material-symbols-outlined text-5xl text-on-surface-variant/20 mb-3 block">folder_open</span>
                        <p class="text-body-sm text-on-surface-variant mb-3">
                            @if (request()->hasAny(['search', 'status']))
                                Tidak ada dokumen yang sesuai dengan filter.
                            @else
                                Belum ada dokumen yang diajukan.
                            @endif
                        </p>
                        @if (request()->hasAny(['search', 'status']))
                            <a href="{{ route('user.documents.index') }}"
                               class="inline-flex items-center gap-1 text-label-md text-primary hover:underline">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                                Hapus filter
                            </a>
                        @else
                            <a
                                href="{{ route('user.dashboard') }}"
                                class="inline-flex items-center gap-1.5 text-label-md text-primary font-medium hover:underline">
                                Upload form pertama Anda
                            </a>
                        @endif
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Footer: info + pagination --}}
    @if ($submissions->count() > 0)
    <div class="flex items-center justify-between px-5 py-3 border-t border-outline-variant/20 bg-surface-container-low/50">
        <span class="text-body-sm text-on-surface-variant">
            Menampilkan {{ $submissions->firstItem() ?? 0 }}–{{ $submissions->lastItem() ?? 0 }}
            dari {{ $submissions->total() }} dokumen
        </span>
        <div class="flex items-center gap-1">

            {{-- Prev --}}
            @if ($submissions->onFirstPage())
                <span class="w-7 h-7 flex items-center justify-center rounded-md border border-outline-variant/30 text-on-surface-variant/30 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                </span>
            @else
                <a href="{{ $submissions->previousPageUrl() }}"
                   class="w-7 h-7 flex items-center justify-center rounded-md border border-outline-variant hover:bg-surface-container text-on-surface-variant transition-colors">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($submissions->getUrlRange(max(1, $submissions->currentPage() - 1), min($submissions->lastPage(), $submissions->currentPage() + 1)) as $page => $url)
                <a href="{{ $url }}"
                   class="w-7 h-7 flex items-center justify-center rounded-md text-label-md transition-colors
                          {{ $page == $submissions->currentPage()
                              ? 'bg-primary text-on-primary border border-primary'
                              : 'border border-outline-variant text-on-surface-variant hover:bg-surface-container' }}">
                    {{ $page }}
                </a>
            @endforeach

            {{-- Next --}}
            @if ($submissions->hasMorePages())
                <a href="{{ $submissions->nextPageUrl() }}"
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

{{-- Modal Upload Dokumen --}}
<x-upload-document-modal />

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