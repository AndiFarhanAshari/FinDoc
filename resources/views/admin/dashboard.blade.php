@php use App\Models\Submission; @endphp
<x-admin-layout>

{{-- Header --}}
<header class="mb-6">
    <h1 class="text-2xl font-bold text-on-surface">Dashboard Admin</h1>
    <p class="text-sm text-on-surface-variant mt-1">Kelola dan pantau seluruh pengajuan dokumen pengguna.</p>
</header>

{{-- Statistik --}}
<div class="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">

    {{-- Total Pengajuan --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-primary text-2xl">description</span>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wide">Total Pengajuan</p>
            <p class="text-3xl font-bold text-on-surface">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">
                Hari ini:
                <span class="font-semibold text-primary">{{ $stats['today'] }}</span>
            </p>
        </div>
    </div>

    {{-- Selesai --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-green-600 text-2xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-green-700 font-medium uppercase tracking-wide">Selesai</p>
            <p class="text-3xl font-bold text-green-700">{{ number_format($stats['selesai']) }}</p>
        </div>
    </div>

    {{-- Diproses --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-blue-600 text-2xl">autorenew</span>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-blue-700 font-medium uppercase tracking-wide">Diproses</p>
            <p class="text-3xl font-bold text-blue-700">{{ number_format($stats['diproses']) }}</p>
        </div>
    </div>

    {{-- Revisi --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-amber-600 text-2xl">edit_note</span>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-amber-700 font-medium uppercase tracking-wide">Revisi</p>
            <p class="text-3xl font-bold text-amber-700">{{ number_format($stats['revisi']) }}</p>
        </div>
    </div>

    {{-- Ditolak --}}
    <div class="bg-red-50 border border-red-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-red-600 text-2xl">cancel</span>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-red-700 font-medium uppercase tracking-wide">Ditolak</p>
            <p class="text-3xl font-bold text-red-700">{{ number_format($stats['ditolak']) }}</p>
        </div>
    </div>

</div>

{{-- Tabel Daftar Pengajuan --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between">
        <h2 class="text-base font-semibold text-on-surface">Daftar Pengajuan Terbaru</h2>
        <a href="{{ route('admin.submissions.index') }}" class="text-sm text-primary hover:underline font-medium">Lihat Semua</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[640px]">
            <thead class="bg-surface-container-low">
                <tr class="text-label-md text-on-surface-variant">
                    <th class="px-6 py-3">Nama Dokumen</th>
                    <th class="px-6 py-3">Jenis Pertanggungan</th>
                    <th class="px-6 py-3">Pengaju</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-variant">
                @forelse ($submissions as $submission)
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-on-surface">{{ $submission->document_type }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">{{ $submission->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs text-on-surface-variant">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-on-surface">{{ $submission->user->name ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @switch($submission->status)
                                @case('pending')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> Menunggu
                                    </span>
                                    @break
                                @case('in_review')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">
                                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span> Diproses
                                    </span>
                                    @break
                                @case('completed')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-green-50 text-green-700">
                                        <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">check_circle</span> Selesai
                                    </span>
                                    @break
                                @case('revision')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">
                                        <span class="material-symbols-outlined text-[12px]">refresh</span> Revisi
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-red-50 text-red-600">
                                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Ditolak
                                    </span>
                                    @break
                            @endswitch
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.submissions.show', $submission) }}"
                               class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline">
                                <span class="material-symbols-outlined text-sm">open_in_new</span>
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-sm text-on-surface-variant">
                            Belum ada pengajuan dokumen.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</x-admin-layout>
