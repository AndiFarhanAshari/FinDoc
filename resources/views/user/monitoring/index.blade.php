<x-user-layout>

<header class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface mb-1">Monitoring Dokumen</h1>
    <p class="text-sm text-on-surface-variant">Dokumen Anda yang sedang diproses, menunggu revisi, atau ditolak.</p>
</header>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

{{-- Tabel --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[560px]">
            <thead class="bg-surface-container-low">
                <tr class="text-xs font-medium text-on-surface-variant uppercase tracking-wide">
                    <th class="px-5 py-3">Nama Dokumen</th>
                    <th class="px-5 py-3">Jenis Pertanggungan</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-variant">
                @forelse ($submissions as $submission)
                    <tr class="hover:bg-surface-container-low/50 transition-colors">

                        {{-- Nama Dokumen --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-base text-on-surface-variant">description</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-on-surface truncate max-w-[200px]" title="{{ $submission->document_type }}">{{ $submission->document_type }}</p>
                                    <p class="text-xs text-on-surface-variant opacity-70 mt-0.5">{{ $submission->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Jenis Pertanggungan --}}
                        <td class="px-5 py-4">
                            <span class="text-xs text-on-surface-variant">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</span>
                        </td>

                        {{-- Status Badge --}}
                        <td class="px-5 py-4">
                            @if ($submission->status === 'in_review')
                                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-pulse"></span>
                                    Diproses
                                </span>
                            @elseif ($submission->status === 'completed')
                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[12px]" style="font-variation-settings:'FILL' 1;">check_circle</span>
                                    Selesai
                                </span>
                            @elseif ($submission->status === 'revision')
                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[12px]">refresh</span>
                                    Revisi
                                </span>
                            @elseif ($submission->status === 'rejected')
                                <span class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                    Menunggu
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('user.documents.show', $submission) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-outline-variant rounded-lg text-on-surface hover:bg-surface-container-low transition">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                                Detail
                            </a>
                        </td>
                    </tr>

                    {{-- Progress Tahapan --}}
                    @if (in_array($submission->status, ['in_review', 'completed']))
                        <tr class="!border-t-0">
                            <td class="px-5 pb-4 bg-surface-container-lowest" colspan="4">
                                <div class="flex items-start w-full">
                                    @foreach (\App\Models\Submission::STAGES as $num => $stageName)
                                        @php
                                            $stage      = $submission->stages->firstWhere('order', $num);
                                            $isDone     = $stage && $stage->status === 'completed';
                                            $isActive   = $stage && $stage->status === 'in_progress';
                                            $isRevision = $stage && $stage->status === 'revision';
                                            $isRejected = $stage && $stage->status === 'rejected';
                                        @endphp
                                        <div class="flex flex-col items-center flex-1">
                                            <div class="flex items-center w-full">
                                                {{-- Connector kiri --}}
                                                @if ($num > 1)
                                                    <div class="flex-1 h-[2px] {{ $isDone || $isActive ? 'bg-primary' : 'bg-outline-variant/30' }} transition-colors duration-300"></div>
                                                @else
                                                    <div class="flex-1"></div>
                                                @endif

                                                {{-- Bulatan Tahapan --}}
                                                <div class="flex-shrink-0 z-10">
                                                    @if ($isDone)
                                                        <div class="w-5 h-5 rounded-full bg-primary flex items-center justify-center text-white shadow-sm">
                                                            <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1, 'wght' 600;">check</span>
                                                        </div>
                                                    @elseif ($isActive)
                                                        <div class="w-5 h-5 rounded-full bg-primary flex items-center justify-center text-white ring-2 ring-primary/20 ring-offset-1 relative">
                                                            <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                                            <span class="absolute inset-0 rounded-full bg-primary/20 animate-ping"></span>
                                                        </div>
                                                    @elseif ($isRevision)
                                                        <div class="w-5 h-5 rounded-full bg-amber-500 flex items-center justify-center text-white shadow-sm">
                                                            <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'wght' 600;">refresh</span>
                                                        </div>
                                                    @elseif ($isRejected)
                                                        <div class="w-5 h-5 rounded-full bg-error flex items-center justify-center text-white shadow-sm">
                                                            <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'wght' 600;">close</span>
                                                        </div>
                                                    @else
                                                        <div class="w-5 h-5 rounded-full bg-outline-variant/40 flex items-center justify-center">
                                                            <div class="w-1.5 h-1.5 bg-outline-variant rounded-full"></div>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Connector kanan --}}
                                                @if ($num < count(\App\Models\Submission::STAGES))
                                                    <div class="flex-1 h-[2px] {{ $isDone ? 'bg-primary' : 'bg-outline-variant/30' }} transition-colors duration-300"></div>
                                                @else
                                                    <div class="flex-1"></div>
                                                @endif
                                            </div>

                                            <span class="text-[9px] font-semibold {{ $isDone ? 'text-primary' : ($isActive ? 'text-on-surface font-bold' : 'text-on-surface-variant/70') }} uppercase tracking-wide text-center leading-tight max-w-[80px] mt-1.5">
                                                {{ $stageName }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endif

                    {{-- Notif khusus jika revisi --}}
                    @if ($submission->status === 'revision' && $submission->revision_reason)
                        <tr class="!border-t-0">
                            <td class="px-5 pb-4 bg-surface-container-lowest" colspan="4">
                                <div class="flex items-start gap-3 px-4 py-3 bg-amber-50 border border-amber-200 rounded-lg">
                                    <span class="material-symbols-outlined text-amber-600 text-sm mt-0.5">info</span>
                                    <div>
                                        <p class="text-xs font-semibold text-amber-800">Catatan Revisi dari Admin</p>
                                        <p class="text-xs text-amber-700 mt-0.5 leading-relaxed">{{ $submission->revision_reason }}</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endif

                    {{-- Notif khusus jika ditolak --}}
                    @if ($submission->status === 'rejected' && $submission->rejection_reason)
                        <tr class="!border-t-0">
                            <td class="px-5 pb-4 bg-surface-container-lowest" colspan="4">
                                <div class="flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-lg">
                                    <span class="material-symbols-outlined text-red-500 text-sm mt-0.5">cancel</span>
                                    <div>
                                        <p class="text-xs font-semibold text-red-700">Alasan Penolakan</p>
                                        <p class="text-xs text-red-600 mt-0.5 leading-relaxed">{{ $submission->rejection_reason }}</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center">
                            <div class="w-16 h-16 mx-auto mb-4 bg-surface-container rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl text-on-surface-variant/50">check_circle</span>
                            </div>
                            <p class="text-sm font-semibold text-on-surface">Semua dokumen selesai!</p>
                            <p class="text-xs text-on-surface-variant mt-1">Tidak ada dokumen yang sedang diproses, revisi, atau ditolak.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</x-user-layout>
