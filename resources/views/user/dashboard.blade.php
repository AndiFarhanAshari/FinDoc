{{-- resources/views/user/dashboard.blade.php --}}
<x-user-layout>

<div x-data="{ openCreateModal: {{ (request('create') || $errors->any()) ? 'true' : 'false' }} }">

{{-- Header Section --}}
<header class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface mb-1">Selamat datang, {{ auth()->user()->name }}</h1>
    <p class="text-sm text-on-surface-variant">Kelola verifikasi dokumen Anda dari sini.</p>
</header>

{{-- Kalender Agenda Section --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-6">
    {{-- Kiri: Kalender --}}
    <section class="lg:col-span-9">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-surface-variant flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">calendar_month</span>
                        Kalender Agenda
                    </h2>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-on-surface-variant font-medium">
                        {{ now()->translatedFormat('F Y') }}
                    </span>
                    <a href="{{ route('user.agenda.index') }}" class="text-primary text-xs font-medium hover:underline border-l border-outline-variant pl-3">
                        Lihat Semua
                    </a>
                </div>
            </div>
            <div class="p-5">
                {{-- Kalender Grid --}}
                <div class="grid grid-cols-7 gap-px bg-outline-variant/30 border border-outline-variant/30 rounded-lg overflow-hidden">
                    {{-- Headers --}}
                    @php
                        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                        $firstDay = now()->startOfMonth();
                        $lastDay = now()->endOfMonth();
                        $startOffset = $firstDay->dayOfWeekIso - 1; // 0 for Monday
                        $daysInMonth = $lastDay->day;
                    @endphp
                    @foreach($days as $day)
                        <div class="bg-surface-container-low py-2 text-center text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider">{{ $day }}</div>
                    @endforeach

                    {{-- Empty slots for start --}}
                    @for($i = 0; $i < $startOffset; $i++)
                        <div class="bg-surface-container-lowest min-h-[90px] p-2"></div>
                    @endfor

                    {{-- Days --}}
                    @for($i = 1; $i <= $daysInMonth; $i++)
                        @php
                            $date = now()->startOfMonth()->addDays($i - 1);
                            $dateString = $date->format('Y-m-d');
                            $agendasForDay = collect($agendasThisMonth)->filter(fn($a) => $a->tanggal->format('Y-m-d') === $dateString);
                            $isToday = $date->isToday();
                            $isPast = $date->startOfDay()->isPast() && !$isToday;
                        @endphp
                        <div class="bg-surface-container-lowest min-h-[90px] p-2 relative {{ $isToday ? 'bg-primary/5 ring-1 ring-inset ring-primary/20' : '' }}">
                            <span class="text-xs font-semibold {{ $isToday ? 'text-primary bg-primary/10 px-1.5 py-0.5 rounded' : ($isPast ? 'text-on-surface-variant/50' : 'text-on-surface-variant') }}">{{ $i }}</span>
                            <div class="mt-1.5 space-y-1.5">
                                @foreach($agendasForDay as $ag)
                                    @php
                                        $bgClass = match($ag->status) {
                                            'selesai' => 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100',
                                            'diterima' => 'bg-blue-50 border-blue-200 text-blue-700 hover:bg-blue-100',
                                            'ditolak' => 'bg-red-50 border-red-200 text-red-700 hover:bg-red-100',
                                            default => 'bg-surface-container border-outline-variant text-on-surface-variant hover:bg-surface-container-high',
                                        };
                                    @endphp
                                    <a href="{{ route('user.agenda.show', $ag) }}" class="block px-2 py-1.5 rounded border {{ $bgClass }} transition-all hover:opacity-80 hover:shadow-sm">
                                        <p class="text-[10px] font-bold truncate leading-tight">{{ $ag->nama_kegiatan }}</p>
                                        <p class="text-[9px] opacity-80 mt-0.5">{{ $ag->waktu }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endfor

                    {{-- Empty slots for end --}}
                    @php
                        $endOffset = (7 - (($startOffset + $daysInMonth) % 7)) % 7;
                    @endphp
                    @for($i = 0; $i < $endOffset; $i++)
                        <div class="bg-surface-container-lowest min-h-[90px] p-2"></div>
                    @endfor
                </div>

                {{-- Agenda Terdekat Lainnya --}}
                @if($upcomingAgendas->isNotEmpty())
                    <div class="mt-5 pt-5 border-t border-surface-variant">
                        <h3 class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-3">Agenda Terdekat Lainnya</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($upcomingAgendas as $upc)
                                <a href="{{ route('user.agenda.show', $upc) }}" class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-lowest border border-outline-variant hover:border-primary/40 hover:shadow-sm transition-all group">
                                    <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex flex-col items-center justify-center flex-shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                                        <span class="text-[10px] font-medium leading-none uppercase">{{ $upc->tanggal->translatedFormat('M') }}</span>
                                        <span class="text-sm font-bold leading-none mt-0.5">{{ $upc->tanggal->format('d') }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-on-surface truncate">{{ $upc->nama_kegiatan }}</p>
                                        <p class="text-[10px] text-on-surface-variant mt-0.5 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[10px]">schedule</span>
                                            {{ $upc->waktu }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Kanan: Sidebar Agenda Stats --}}
    <aside class="lg:col-span-3 flex flex-col gap-6">
        <div class="flex flex-col gap-4">
            <h2 class="sr-only">Statistik Agenda</h2>
            {{-- Tombol Buat Agenda Terbaru --}}
            <button type="button"
               id="btn-buat-agenda-terbaru"
               @click="openCreateModal = true"
               class="w-full text-left bg-primary hover:bg-[#005a3e] text-on-primary p-4 rounded-xl flex items-center justify-between shadow-sm hover:shadow-md active:scale-[0.99] transition-all duration-200 group border border-primary/20 cursor-pointer">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center flex-shrink-0 text-white group-hover:bg-white/25 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">add_circle</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-white/80 font-medium">Kegiatan Baru</p>
                        <p class="text-sm font-bold text-white leading-tight truncate">Buat Agenda Terbaru</p>
                    </div>
                </div>
                <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 text-white/80 group-hover:text-white group-hover:bg-white/20 group-hover:translate-x-0.5 transition-all">
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </div>
            </button>

            {{-- Total --}}
            <div class="bg-white border border-outline-variant p-4 rounded-xl flex items-center gap-3 shadow-sm">
                <div class="bg-surface-container p-2 rounded-lg flex-shrink-0">
                    <span class="material-symbols-outlined text-on-surface-variant text-xl">calendar_month</span>
                </div>
                <div>
                    <p class="text-xs text-on-surface-variant font-medium">Total Agenda</p>
                    <p class="text-2xl font-bold text-on-surface leading-tight">{{ number_format($agendaStats['total']) }}</p>
                </div>
            </div>
            {{-- Selesai --}}
            <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl flex items-center gap-3">
                <div class="bg-emerald-100 p-2 rounded-lg flex-shrink-0">
                    <span class="material-symbols-outlined text-emerald-700 text-xl">verified</span>
                </div>
                <div>
                    <p class="text-xs text-emerald-700 font-medium">Selesai</p>
                    <p class="text-2xl font-bold text-emerald-700 leading-tight">{{ number_format($agendaStats['selesai']) }}</p>
                </div>
            </div>

            {{-- Diterima --}}
            <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl flex items-center gap-3">
                <div class="bg-blue-100 p-2 rounded-lg flex-shrink-0">
                    <span class="material-symbols-outlined text-blue-700 text-xl">check_circle</span>
                </div>
                <div>
                    <p class="text-xs text-blue-700 font-medium">Diterima</p>
                    <p class="text-2xl font-bold text-blue-700 leading-tight">{{ number_format($agendaStats['diterima']) }}</p>
                </div>
            </div>

            {{-- Ditolak --}}
            <div class="bg-red-50 border border-red-200 p-4 rounded-xl flex items-center gap-3">
                <div class="bg-red-100 p-2 rounded-lg flex-shrink-0">
                    <span class="material-symbols-outlined text-red-600 text-xl">cancel</span>
                </div>
                <div>
                    <p class="text-xs text-red-700 font-medium">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600 leading-tight">{{ number_format($agendaStats['ditolak']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm p-4">
            <h2 class="text-sm font-semibold text-on-surface flex items-center mb-4">
                <span class="material-symbols-outlined text-primary text-[18px] mr-2">event_available</span>
                Agenda Terdekat
            </h2>
            <div class="flex flex-col gap-3">
                @forelse($closestAgendas as $agenda)
                    <a href="{{ route('user.agenda.show', $agenda) }}" class="block p-3 rounded-lg bg-surface-container-low/30 hover:bg-surface-container-low transition-all group">
                        <div class="flex gap-3">
                            <div class="flex flex-col items-center justify-center bg-primary/10 text-primary rounded-lg min-w-[50px] px-2 py-1.5 flex-shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                                <span class="text-[10px] font-bold uppercase tracking-wider">{{ $agenda->tanggal->translatedFormat('M') }}</span>
                                <span class="text-lg font-bold leading-none mt-0.5">{{ $agenda->tanggal->format('d') }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-on-surface truncate">{{ $agenda->nama_kegiatan }}</p>
                                <div class="flex items-center gap-1 mt-1 text-[11px] text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[13px]">schedule</span>
                                    <span>{{ $agenda->waktu }}</span>
                                </div>
                                <div class="flex items-start gap-1 mt-0.5 text-[11px] text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[13px] mt-0.5">location_on</span>
                                    <span class="line-clamp-2">{{ $agenda->lokasi }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-6">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant/30 mb-2">event_busy</span>
                        <p class="text-xs text-on-surface-variant">Tidak ada agenda terdekat yang sudah disetujui.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </aside>
</div>

{{-- Dokumen Section --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
    <section class="lg:col-span-9">

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mb-4 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-surface-variant flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-semibold text-on-surface">Pengajuan Pertanggungan Terbaru</h2>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('user.documents.index') }}"
                       class="text-primary text-xs font-medium hover:underline">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[560px]">
                    <thead class="bg-surface-container-low">
                        <tr class="text-xs font-medium text-on-surface-variant uppercase tracking-wide">
                            <th class="px-5 py-3">Nama Pertanggungan</th>
                            <th class="px-5 py-3">Jenis Pertanggungan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>            <tbody class="divide-y divide-surface-variant">
                        @forelse ($submissions as $submission)
                            <tbody x-data="{ showStages: false }" class="divide-y divide-surface-variant border-b border-surface-variant/40">
                                <tr class="hover:bg-surface-container-low/50 transition-colors">

                                    {{-- Nama Dokumen --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="material-symbols-outlined text-base text-on-surface-variant">description</span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-on-surface truncate max-w-[200px]">{{ $submission->document_type }}</p>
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
                                        <div class="inline-flex items-center justify-end gap-2">
                                            {{-- Tombol Tahapan --}}
                                            <button
                                                type="button"
                                                @click="showStages = !showStages"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-outline-variant rounded-lg text-on-surface hover:bg-surface-container-low transition"
                                                :class="showStages ? 'bg-primary/10 border-primary text-primary font-semibold' : ''"
                                            >
                                                <span class="material-symbols-outlined text-sm">view_timeline</span>
                                                <span>Tahapan</span>
                                                <span class="material-symbols-outlined text-xs transition-transform duration-200" :class="showStages ? 'rotate-180' : ''">expand_more</span>
                                            </button>

                                            {{-- Tombol Detail --}}
                                            <a href="{{ route('user.documents.show', $submission) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-outline-variant rounded-lg text-on-surface hover:bg-surface-container-low transition">
                                                <span class="material-symbols-outlined text-sm">visibility</span>
                                                Detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Progress Tahapan (Dropdown / Expandable Horizontal Stepper) --}}
                                <tr x-show="showStages"
                                    x-transition
                                    style="display: none;"
                                    class="!border-t-0 bg-surface-container-low/30"
                                >
                                    <td class="px-5 py-5 bg-surface-container-lowest border-t border-dashed border-outline-variant/40" colspan="4">
                                        <div class="flex items-start w-full px-2 py-1">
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
                                                                <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center text-white shadow-sm">
                                                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1, 'wght' 600;">check</span>
                                                                </div>
                                                            @elseif ($isActive)
                                                                <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center text-white ring-4 ring-primary/20 relative">
                                                                    <div class="w-2 h-2 bg-white rounded-full"></div>
                                                                    <span class="absolute inset-0 rounded-full bg-primary/20 animate-ping"></span>
                                                                </div>
                                                            @elseif ($isRevision)
                                                                <div class="w-6 h-6 rounded-full bg-amber-500 flex items-center justify-center text-white shadow-sm">
                                                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'wght' 600;">refresh</span>
                                                                </div>
                                                            @elseif ($isRejected)
                                                                <div class="w-6 h-6 rounded-full bg-error flex items-center justify-center text-white shadow-sm">
                                                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'wght' 600;">close</span>
                                                                </div>
                                                            @else
                                                                <div class="w-6 h-6 rounded-full bg-outline-variant/40 flex items-center justify-center">
                                                                    <div class="w-2 h-2 bg-outline-variant rounded-full"></div>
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

                                                    <span class="text-[10px] font-semibold {{ $isDone ? 'text-primary' : ($isActive ? 'text-on-surface font-bold' : 'text-on-surface-variant/70') }} uppercase tracking-wide text-center leading-tight max-w-[90px] mt-2">
                                                        {{ $stageName }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        @empty
                            <tbody class="divide-y divide-surface-variant">
                                <tr>
                                    <td colspan="4" class="px-5 py-14 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <span class="material-symbols-outlined text-4xl text-on-surface-variant/30">inbox</span>
                                            <p class="text-sm text-on-surface-variant">Belum ada dokumen yang diajukan.</p>
                                            <a href="{{ route('user.documents.select-type') }}"
                                               class="inline-flex items-center gap-1.5 bg-primary hover:bg-primary/90 text-on-primary px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                                <span class="material-symbols-outlined text-base">upload_file</span>
                                                Upload Sekarang
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        @endforelse
                </table>
            </div>
        </div>
    </section>

    {{-- Kanan: Stats --}}
    <aside class="lg:col-span-3 flex flex-col gap-4">

        {{-- Total Pengajuan --}}
        <div class="bg-white border border-outline-variant p-4 rounded-xl flex items-center gap-3 shadow-sm">
            <div class="bg-surface-container p-2 rounded-lg flex-shrink-0">
                <span class="material-symbols-outlined text-on-surface-variant text-xl">description</span>
            </div>
            <div>
                <p class="text-xs text-on-surface-variant font-medium">Total Pengajuan</p>
                <p class="text-2xl font-bold text-on-surface leading-tight">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        {{-- Selesai --}}
        <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl flex items-center gap-3">
            <div class="bg-emerald-100 p-2 rounded-lg flex-shrink-0">
                <span class="material-symbols-outlined text-emerald-700 text-xl">verified</span>
            </div>
            <div>
                <p class="text-xs text-emerald-700 font-medium">Selesai</p>
                <p class="text-2xl font-bold text-emerald-700 leading-tight">{{ number_format($stats['completed']) }}</p>
            </div>
        </div>

        {{-- Diproses --}}
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl flex items-center gap-3">
            <div class="bg-blue-100 p-2 rounded-lg flex-shrink-0">
                <span class="material-symbols-outlined text-blue-700 text-xl">sync</span>
            </div>
            <div>
                <p class="text-xs text-blue-700 font-medium">Diproses</p>
                <p class="text-2xl font-bold text-blue-700 leading-tight">{{ number_format($stats['in_progress']) }}</p>
            </div>
        </div>

        {{-- Revisi --}}
        <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl flex items-center gap-3">
            <div class="bg-amber-100 p-2 rounded-lg flex-shrink-0">
                <span class="material-symbols-outlined text-amber-700 text-xl">refresh</span>
            </div>
            <div>
                <p class="text-xs text-amber-700 font-medium">Revisi</p>
                <p class="text-2xl font-bold text-amber-700 leading-tight">{{ number_format($stats['revision']) }}</p>
            </div>
        </div>

        {{-- Ditolak --}}
        <div class="bg-red-50 border border-red-200 p-4 rounded-xl flex items-center gap-3">
            <div class="bg-red-100 p-2 rounded-lg flex-shrink-0">
                <span class="material-symbols-outlined text-red-600 text-xl">report</span>
            </div>
            <div>
                <p class="text-xs text-red-700 font-medium">Ditolak</p>
                <p class="text-2xl font-bold text-red-600 leading-tight">{{ number_format($stats['rejected']) }}</p>
            </div>
        </div>

    </aside>
</div>

{{-- AI Assistant Box (full width) --}}
<div class="mt-6"
     x-data="{
         messages: [],
         input: '',
         loading: false,
         async send() {
             if (!this.input.trim() || this.loading) return;
             const userMsg = this.input.trim();
             this.messages.push({ role: 'user', text: userMsg });
             this.input = '';
             this.loading = true;
             this.$nextTick(() => this.scrollToBottom());
             try {
                 const res = await fetch('{{ route('user.ai.ask') }}', {
                     method: 'POST',
                     headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                     body: JSON.stringify({ message: userMsg })
                 });
                 const data = await res.json();
                 this.messages.push({ role: 'ai', text: data.reply ?? 'Maaf, tidak ada respons.' });
             } catch {
                 this.messages.push({ role: 'ai', text: 'Terjadi kesalahan. Silakan coba lagi.' });
             } finally {
                 this.loading = false;
                 this.$nextTick(() => this.scrollToBottom());
             }
         },
         scrollToBottom() {
             const el = this.$refs.chatBody;
             if (el) el.scrollTop = el.scrollHeight;
         }
     }">

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">

        {{-- Header AI --}}
        <div class="px-5 py-4 border-b border-surface-variant flex items-center gap-3">
            {{-- Animated AI avatar --}}
            <div class="relative flex-shrink-0">
                <div class="w-8 h-8 rounded-full flex items-center justify-center"
                     style="background: linear-gradient(135deg, #1B6B3A);">
                    <span class="material-symbols-outlined text-white text-base" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                </div>
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-400 border-2 border-surface-container-lowest rounded-full animate-pulse"></span>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-on-surface">Asisten DocuFit</h2>
                <p class="text-[11px] text-on-surface-variant">Tanya apapun seputar pengurusan dokumen pertanggungan</p>
            </div>
        </div>

        {{-- Chat Body --}}
        <div x-ref="chatBody"
             class="px-5 py-4 space-y-3 overflow-y-auto"
             style="min-height: 140px; max-height: 280px;">

            {{-- Pesan awal / empty state --}}
            <template x-if="messages.length === 0">
                <div class="flex flex-col items-center justify-center py-6 gap-3 text-center">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-1"
                         style="background: linear-gradient(135deg, #e8f5ee 0%, #d1fae5 100%);">
                        <span class="material-symbols-outlined text-2xl" style="color:#1B6B3A; font-variation-settings: 'FILL' 1;">forum</span>
                    </div>
                    <p class="text-sm font-medium text-on-surface">Ada yang bisa saya bantu?</p>
                    <p class="text-xs text-on-surface-variant max-w-sm">Tanyakan seputar proses pengajuan, kelengkapan dokumen, atau status pertanggungan Anda.</p>
                </div>
            </template>

            {{-- Pesan-pesan --}}
            <template x-for="(msg, i) in messages" :key="i">
                <div class="flex gap-2.5"
                     :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">

                    {{-- Avatar AI --}}
                    <template x-if="msg.role === 'ai'">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background: linear-gradient(135deg, #1B6B3A 0%, #4ade80 100%);">
                            <span class="material-symbols-outlined text-white text-[13px]" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                        </div>
                    </template>

                    <div class="max-w-[75%] px-3.5 py-2.5 rounded-2xl text-sm leading-relaxed"
                         :class="msg.role === 'user'
                             ? 'bg-primary text-on-primary rounded-tr-sm'
                             : 'bg-surface-container text-on-surface rounded-tl-sm border border-outline-variant/40'"
                         x-text="msg.text"></div>
                </div>
            </template>

            {{-- Loading indicator --}}
            <template x-if="loading">
                <div class="flex gap-2.5 justify-start">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                         style="background: linear-gradient(135deg, #1B6B3A 0%, #4ade80 100%);">
                        <span class="material-symbols-outlined text-white text-[13px]" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                    </div>
                    <div class="bg-surface-container border border-outline-variant/40 px-4 py-3 rounded-2xl rounded-tl-sm flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-on-surface-variant/40 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-1.5 h-1.5 bg-on-surface-variant/40 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-1.5 h-1.5 bg-on-surface-variant/40 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                    </div>
                </div>
            </template>
        </div>

        {{-- Input Area --}}
        <div class="px-4 pb-4 pt-2 border-t border-surface-variant">
            <div class="flex items-center gap-2 bg-surface rounded-xl border border-outline-variant px-3 py-2 focus-within:border-primary/60 focus-within:ring-2 focus-within:ring-primary/10 transition-all">
                <input
                    type="text"
                    x-model="input"
                    @keydown.enter.prevent="send()"
                    placeholder="Ketik pertanyaan Anda..."
                    class="flex-1 text-sm bg-transparent text-on-surface placeholder-on-surface-variant/40 outline-none border-none focus:ring-0"
                    :disabled="loading"
                    id="ai-chat-input"
                >
                <button
                    type="button"
                    @click="send()"
                    :disabled="loading || !input.trim()"
                    class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-lg transition-all disabled:opacity-40 disabled:cursor-not-allowed"
                    :class="input.trim() && !loading ? 'bg-primary text-on-primary hover:bg-primary/90' : 'bg-surface-container text-on-surface-variant'"
                >
                    <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">send</span>
                </button>
            </div>
            <p class="text-[10px] text-on-surface-variant/40 mt-1.5 px-1">Asisten AI dapat membuat kesalahan. Verifikasi informasi penting.</p>
        </div>
    </div>
    {{-- Pop-up Modal Buat Agenda --}}
    @include('user.agenda.partials.modal-create')
</div>

</x-user-layout>
