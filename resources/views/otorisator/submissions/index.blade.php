<x-otorisator-layout>

{{-- Header --}}
<div class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface">Pengajuan Dokumen</h1>
    <p class="text-sm text-on-surface-variant mt-1">
        Daftar pengajuan yang menunggu tanda tangan <span class="font-semibold text-primary">{{ auth()->user()->positionTitle() }}</span>
    </p>
</div>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">{{ session('success') }}</div>
@endif

{{-- Filter Bar --}}
<form method="GET" action="{{ route('otorisator.submissions.index') }}" id="filter-form">
    <section class="mb-5 flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
        {{-- Search --}}
        <div class="relative w-full md:w-80 flex-shrink-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input type="text" name="search" id="search-input" value="{{ request('search') }}"
                   placeholder="Cari nama dokumen atau No KTN..."
                   class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            {{-- Filter Tanggal --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Tanggal:</label>
                <input type="date" name="date" id="date-input" value="{{ request('date') }}"
                       onchange="document.getElementById('filter-form').submit()"
                       class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>

            {{-- Filter Pengaju --}}
            <div class="flex items-center gap-2">
                <label class="text-label-md text-on-surface-variant whitespace-nowrap">Pengaju:</label>
                <select name="user_id" id="user-select" onchange="document.getElementById('filter-form').submit()"
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    <option value="">Semua</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            @if (request()->hasAny(['search', 'date', 'user_id']))
                <a href="{{ route('otorisator.submissions.index') }}"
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
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Nama Dokumen</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">No KTN</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Pengaju</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="px-5 py-3.5 text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse ($submissions as $submission)
                    <tr class="hover:bg-surface-container/40 transition-colors group">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 bg-primary/10 text-primary">
                                    <span class="material-symbols-outlined text-[18px]">description</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-on-surface truncate">{{ $submission->document_type }}</p>
                                    <p class="text-xs text-on-surface-variant mt-0.5">
                                        <span class="inline-flex items-center gap-1 text-amber-600 font-medium">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                            Menunggu TTD
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-xs font-mono text-on-surface-variant">{{ $submission->no_ktn ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-on-surface">{{ $submission->user->name ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm text-on-surface-variant">{{ $submission->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('otorisator.submissions.show', $submission) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary hover:bg-primary-container text-white text-xs font-semibold rounded-lg transition">
                                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">open_in_new</span>
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center">
                            <span class="material-symbols-outlined text-4xl text-on-surface-variant/30 block mb-2">inbox</span>
                            <p class="text-sm text-on-surface-variant">Tidak ada pengajuan yang menunggu tanda tangan Anda.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($submissions->hasPages())
        <div class="px-5 py-4 border-t border-outline-variant/50">
            {{ $submissions->withQueryString()->links() }}
        </div>
    @endif
</div>

</x-otorisator-layout>
