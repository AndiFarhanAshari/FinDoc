<x-admin-layout>

<div class="mb-5 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-on-surface">Pengajuan Dokumen</h1>
        <p class="text-sm text-on-surface-variant mt-1">Kelola semua pengajuan dari pengguna.</p>
    </div>
</div>

{{-- Flash --}}
@if (session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">{{ session('success') }}</div>
@endif

{{-- Filter & Search --}}
<form method="GET" action="{{ route('admin.submissions.index') }}" class="flex flex-wrap items-center gap-3 mb-5">
    <div class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama dokumen, No KTN/Kuitansi, atau nama user..."
            class="pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg w-72 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
    </div>
    <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" title="Filter berdasarkan tanggal"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-primary">
    <select name="status" onchange="this.form.submit()"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-primary">
        <option value="">Semua Status</option>
        <option value="in_review" {{ request('status') === 'in_review' ? 'selected' : '' }}>Diproses</option>
        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
        <option value="revision"  {{ request('status') === 'revision'  ? 'selected' : '' }}>Revisi</option>
        <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Ditolak</option>
    </select>
    <select name="user_id" onchange="this.form.submit()"
        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-primary">
        <option value="">Semua Pengaju</option>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
    @if (request()->hasAny(['search', 'date', 'status', 'user_id']))
        <a href="{{ route('admin.submissions.index') }}"
           class="text-xs text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">close</span>
            Reset
        </a>
    @endif
</form>

{{-- Batch Update Form (tersembunyi, diisi via JS) --}}
<form id="batchStageForm" method="POST" action="{{ route('admin.submissions.batch-stage') }}" class="hidden">
    @csrf
    <div id="batchSubmissionIds"></div>
</form>

{{-- Tabel --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm" x-data="stageTable()">
    <div class="overflow-x-auto">
        <table class="w-full text-left" style="min-width: 1100px;">
            <thead class="bg-surface-container-low">
                {{-- Baris header atas: kolom utama + grup Tahapan --}}
                <tr class="text-label-md text-on-surface-variant border-b border-outline-variant/40">
                    <th class="pl-6 pr-2 py-3 w-44 font-semibold text-on-surface" rowspan="2">Dokumen &amp; Pengaju</th>
                    <th class="px-2 py-3 w-36 font-semibold text-on-surface" rowspan="2">Jenis Pertanggungan &amp; Tanggal</th>
                    <th class="px-2 py-3 w-20 font-semibold text-on-surface" rowspan="2">Status</th>
                    <th class="px-4 py-2 text-center border-l border-outline-variant/40" colspan="5">
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-xs font-semibold tracking-wide text-on-surface">Tahapan</span>
                            <button type="button"
                                    class="text-[10px] font-bold px-2 py-0.5 bg-primary text-white rounded-full hover:bg-primary/90 transition whitespace-nowrap shadow-sm"
                                    x-show="Object.values(checkedStages).some(list => list.length > 0)"
                                    x-cloak
                                    x-on:click="applyAllBatch()">
                                Selesaikan
                            </button>
                        </div>
                    </th>
                    <th class="px-4 py-3 text-right w-20 border-l border-outline-variant/40 font-semibold text-on-surface" rowspan="2">Aksi</th>
                </tr>
                {{-- Baris header bawah: 5 sub-kolom tahapan dengan Select All --}}
                <tr class="text-label-sm text-on-surface-variant bg-surface-container-low/80">
                    @php
                        $stageShortLabels = [
                            1 => ['Verifikasi', 'Berkas'],
                            2 => ['Pengesahan', 'TTD'],
                            3 => ['Posisi', 'Keuangan'],
                            4 => ['Verifikasi', 'Keuangan'],
                            5 => ['Selesai', ''],
                        ];
                    @endphp
                    @foreach ($stageShortLabels as $order => $parts)
                        <th class="px-2 py-2 text-center w-24 {{ $order === 1 ? 'border-l border-outline-variant/40' : '' }}">
                            <div class="flex flex-col items-center gap-1">
                                <div class="leading-tight text-center text-on-surface font-semibold">
                                    <span class="block text-[10px] leading-tight">{{ $parts[0] }}</span>
                                    @if($parts[1])
                                        <span class="block text-[10px] leading-tight">{{ $parts[1] }}</span>
                                    @endif
                                </div>
                                {{-- Select All checkbox untuk kolom ini --}}
                                <label class="flex items-center justify-center cursor-pointer group" title="Pilih semua untuk tahapan ini">
                                    <input type="checkbox"
                                           class="stage-select-all w-3.5 h-3.5 rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer"
                                           data-stage="{{ $order }}"
                                           x-on:change="toggleSelectAll($event, {{ $order }})">
                                </label>
                            </div>
                        </th>
                    @endforeach
                </tr>
            </thead>

            @forelse ($submissions as $submission)
                @php
                    $stagesMap = $submission->stages->keyBy('order');
                @endphp
                <tbody class="border-b border-surface-variant last:border-b-0">
                    <tr class="hover:bg-surface-container-low/50 transition-colors">

                        {{-- Kolom 1: Dokumen & Pengaju --}}
                        <td class="pl-6 pr-2 py-3">
                            <p class="text-sm font-semibold text-on-surface leading-snug truncate max-w-[170px]" title="{{ $submission->document_type }}">{{ $submission->document_type }}</p>
                            <div class="flex items-center gap-1.5 mt-1">
                                <div class="w-5 h-5 rounded-full bg-primary/10 flex items-center justify-center text-primary text-[10px] font-bold flex-shrink-0">
                                    {{ strtoupper(substr($submission->user->name ?? '?', 0, 1)) }}
                                </div>
                                <span class="text-xs text-on-surface-variant truncate max-w-[150px]">{{ $submission->user->name ?? '-' }}</span>
                            </div>
                        </td>

                        {{-- Kolom 2: Jenis Pertanggungan & Tanggal --}}
                        <td class="px-2 py-3">
                            <span class="block text-xs font-medium text-on-surface">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</span>
                            <span class="block text-xs text-on-surface-variant mt-0.5">{{ $submission->created_at->format('d M Y') }}</span>
                        </td>

                        {{-- Kolom 3: Status --}}
                        <td class="px-2 py-3">
                            @switch($submission->status)
                            @case('in_review')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700">
                                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span> Diproses
                                </span>
                                @break
                            @case('completed')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-green-50 text-green-700">
                                    <span class="material-symbols-outlined text-[11px]" style="font-variation-settings: 'FILL' 1;">check_circle</span> Selesai
                                </span>
                                @break
                            @case('revision')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">
                                    <span class="material-symbols-outlined text-[11px]">refresh</span> Revisi
                                </span>
                                @break
                            @case('rejected')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-600">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Ditolak
                                </span>
                                @break
                            @default
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">-</span>
                            @endswitch
                        </td>

                        {{-- Kolom 4-8: Tahapan (5 sub-kolom inline) --}}
                        @foreach (\App\Models\Submission::STAGES as $stageOrder => $stageName)
                            @php
                                $stg        = $stagesMap->get($stageOrder);
                                $isDone     = $stg && $stg->status === 'completed';
                                $isActive   = $stg && $stg->status === 'in_progress';
                                $isRevision = $stg && $stg->status === 'revision';
                                $isRejected = $stg && $stg->status === 'rejected';
                                $canShortcut = in_array($submission->status, ['in_review', 'completed']);
                            @endphp
                            <td class="px-2 py-3 text-center {{ $stageOrder === 1 ? 'border-l border-outline-variant/30' : '' }} relative">
                                <div class="flex flex-col items-center gap-1.5 w-full">
                                    
                                    <div class="relative flex items-center justify-center w-full h-6">
                                        {{-- Connector kiri --}}
                                        @if ($stageOrder > 1)
                                            <div class="absolute left-[-8px] right-1/2 top-[11px] h-[2px] {{ $isDone || $isActive ? 'bg-primary' : 'bg-outline-variant/30' }} z-0"></div>
                                        @endif
                                        
                                        {{-- Connector kanan --}}
                                        @if ($stageOrder < count(\App\Models\Submission::STAGES))
                                            <div class="absolute left-1/2 right-[-8px] top-[11px] h-[2px] {{ $isDone ? 'bg-primary' : 'bg-outline-variant/30' }} z-0"></div>
                                        @endif

                                        <div class="relative z-10">
                                            {{-- Shortcut button (lingkaran tahapan) --}}
                                            @if ($canShortcut)
                                                <form method="POST"
                                                      action="{{ route('admin.submissions.shortcut-stage', $submission) }}"
                                                      class="inline-flex"
                                                      title="Selesaikan hingga: {{ $stageName }}">
                                                    @csrf
                                                    <input type="hidden" name="stage_order" value="{{ $stageOrder }}">
                                                    <button type="submit"
                                                            class="w-6 h-6 rounded-full flex items-center justify-center transition-all duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/40 group relative
                                                            {{ $isDone     ? 'bg-primary shadow-sm shadow-primary/30'
                                                            : ($isActive   ? 'bg-primary ring-2 ring-primary/30 ring-offset-1'
                                                            : ($isRevision ? 'bg-amber-500'
                                                            : ($isRejected ? 'bg-error'
                                                            : 'bg-surface-container border-2 border-outline-variant/50 hover:border-primary/60 hover:bg-primary/5'))) }}"
                                                            onclick="return confirm('Tandai hingga tahap &quot;{{ $stageName }}&quot;? Tahapan sebelumnya akan otomatis diselesaikan.')">
                                                        @if ($isDone)
                                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                        @elseif ($isActive)
                                                            <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                                        @elseif ($isRevision)
                                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h5M20 20v-5h-5M4 4l16 16"/>
                                                            </svg>
                                                        @elseif ($isRejected)
                                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                                            </svg>
                                                        @else
                                                            <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary/40 transition-colors duration-200"></span>
                                                        @endif
                                                        @if ($isActive)
                                                            <span class="absolute inset-0 rounded-full bg-primary/20 animate-ping"></span>
                                                        @endif
                                                    </button>
                                                </form>
                                            @else
                                                <div class="w-6 h-6 rounded-full flex items-center justify-center
                                                    {{ $isDone     ? 'bg-primary'
                                                    : ($isActive   ? 'bg-primary'
                                                    : ($isRevision ? 'bg-amber-500'
                                                    : ($isRejected ? 'bg-error'
                                                    : 'bg-surface-container border-2 border-outline-variant/30 opacity-40'))) }}">
                                                    @if ($isDone)
                                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    @elseif ($isActive)
                                                        <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Checkbox batch select --}}
                                    @if ($canShortcut)
                                        <input type="checkbox"
                                               class="stage-checkbox w-3 h-3 rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer relative z-10"
                                               data-stage="{{ $stageOrder }}"
                                               data-submission="{{ $submission->id }}"
                                               x-on:change="onCheckboxChange($event, {{ $stageOrder }}, {{ $submission->id }})">
                                    @else
                                        <span class="w-3 h-3 block relative z-10"></span>
                                    @endif
                                </div>
                            </td>
                        @endforeach

                        {{-- Kolom Aksi --}}
                        <td class="px-4 py-3 text-right whitespace-nowrap border-l border-outline-variant/30">
                            <a href="{{ route('admin.submissions.show', $submission) }}"
                               class="inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 bg-primary/10 text-primary rounded-lg hover:bg-primary/20 transition">
                                <span class="material-symbols-outlined text-sm">open_in_new</span>
                                Detail
                            </a>
                        </td>
                    </tr>
                </tbody>
            @empty
                <tbody>
                    <tr>
                        <td colspan="9" class="px-6 py-16 text-center text-sm text-on-surface-variant">
                            Tidak ada pengajuan yang ditemukan.
                        </td>
                    </tr>
                </tbody>
            @endforelse
        </table>
    </div>

    {{-- Pagination --}}
    @if ($submissions->hasPages())
    <div class="px-6 py-4 border-t border-surface-variant flex items-center justify-between">
        <span class="text-xs text-on-surface-variant">
            Showing {{ $submissions->firstItem() }}–{{ $submissions->lastItem() }} of {{ $submissions->total() }}
        </span>
        <div class="flex gap-1">
            @if (!$submissions->onFirstPage())
                <a href="{{ $submissions->previousPageUrl() }}" class="px-3 py-1.5 text-xs border border-outline-variant rounded-lg hover:bg-surface-container-low text-on-surface-variant">← Prev</a>
            @endif
            @if ($submissions->hasMorePages())
                <a href="{{ $submissions->nextPageUrl() }}" class="px-3 py-1.5 text-xs border border-outline-variant rounded-lg hover:bg-surface-container-low text-on-surface-variant">Next →</a>
            @endif
        </div>
    </div>
    @endif
</div>

<script>
function stageTable() {
    return {
        // Menyimpan array submission IDs yang dicheck per stage
        checkedStages: { 1: [], 2: [], 3: [], 4: [], 5: [] },

        toggleSelectAll(event, stageOrder) {
            const checked = event.target.checked;
            const checkboxes = document.querySelectorAll(`.stage-checkbox[data-stage="${stageOrder}"]`);

            checkboxes.forEach(cb => {
                cb.checked = checked;
                const submissionId = parseInt(cb.dataset.submission);
                if (checked) {
                    if (!this.checkedStages[stageOrder].includes(submissionId)) {
                        this.checkedStages[stageOrder].push(submissionId);
                    }
                }
            });

            if (!checked) {
                this.checkedStages[stageOrder] = [];
            }
        },

        onCheckboxChange(event, stageOrder, submissionId) {
            const checked = event.target.checked;
            const list = this.checkedStages[stageOrder];

            if (checked) {
                if (!list.includes(submissionId)) {
                    list.push(submissionId);
                }
            } else {
                this.checkedStages[stageOrder] = list.filter(id => id !== submissionId);

                // Uncheck Select All jika ada yang di-uncheck
                const selectAll = document.querySelector(`.stage-select-all[data-stage="${stageOrder}"]`);
                if (selectAll) selectAll.checked = false;
            }
        },

        applyAllBatch() {
            let total = 0;
            let stagesToApply = {};
            for (let i = 1; i <= 5; i++) {
                if (this.checkedStages[i] && this.checkedStages[i].length > 0) {
                    total += this.checkedStages[i].length;
                    stagesToApply[i] = this.checkedStages[i];
                }
            }

            if (total === 0) return;

            const confirmed = confirm(`Terapkan tahapan untuk ${total} pengajuan yang dipilih?\n\nTahapan sebelumnya akan otomatis diselesaikan.`);
            if (!confirmed) return;

            const form = document.getElementById('batchStageForm');
            const idsContainer = document.getElementById('batchSubmissionIds');

            idsContainer.innerHTML = '';

            for (let stageOrder in stagesToApply) {
                stagesToApply[stageOrder].forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `selections[${stageOrder}][]`;
                    input.value = id;
                    idsContainer.appendChild(input);
                });
            }

            form.submit();
        }
    };
}
</script>

</x-admin-layout>
