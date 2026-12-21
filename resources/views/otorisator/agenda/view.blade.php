<x-otorisator-layout>

{{-- Breadcrumb & Back Button --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <nav class="flex items-center gap-2 text-sm text-on-surface-variant">
        <a href="{{ route('otorisator.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        @if (auth()->user()->isKaprodiD3si())
            <a href="{{ route('otorisator.agenda.index') }}" class="hover:text-primary transition-colors">Agenda</a>
        @else
            <a href="{{ route('otorisator.submissions.index') }}" class="hover:text-primary transition-colors">Pengajuan Dokumen</a>
        @endif
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface font-medium truncate max-w-[280px]">Detail Agenda</span>
    </nav>

    <button type="button" onclick="history.back()"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant text-body-sm text-on-surface hover:bg-surface-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali
    </button>
</div>

{{-- Header --}}
<div class="mb-6 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-title-lg font-semibold text-on-surface">{{ $agenda->nama_kegiatan }}</h1>
        <p class="text-body-sm text-on-surface-variant mt-1">
            Diajukan oleh <span class="font-medium text-on-surface">{{ $agenda->user->name ?? '-' }}</span>
            &bull; {{ $agenda->created_at->translatedFormat('d F Y') }}
        </p>
    </div>
    {{-- Status Badge --}}
    @php
        $statusConfig = match($agenda->status) {
            'menunggu'   => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'diterima'   => ['label' => 'Diterima', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'ditolak'    => ['label' => 'Ditolak',  'class' => 'bg-red-50 text-red-700 border-red-200'],
            'selesai'    => ['label' => 'Selesai',  'class' => 'bg-primary/10 text-primary border-primary/20'],
            'dibatalkan' => ['label' => 'Dibatalkan','class' => 'bg-surface-container text-on-surface-variant border-outline-variant'],
            default      => ['label' => ucfirst($agenda->status), 'class' => 'bg-surface-container text-on-surface-variant border-outline-variant'],
        };
    @endphp
    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full border {{ $statusConfig['class'] }}">
        {{ $statusConfig['label'] }}
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kolom Kiri: Detail Kegiatan & Hasil --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Kartu Detail Kegiatan --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant">
                <h2 class="text-sm font-semibold text-on-surface">Detail Kegiatan</h2>
                <p class="text-xs text-on-surface-variant">Informasi lengkap agenda yang diajukan</p>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Nama Kegiatan</p>
                    <p class="text-base font-bold text-on-surface">{{ $agenda->nama_kegiatan }}</p>
                </div>

                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Jenis Kegiatan</p>
                    @php
                        $jenisIcon = match($agenda->jenis_kegiatan) {
                            'rapat'            => 'groups',
                            'perjalanan_dinas' => 'directions_car',
                            'workshop_seminar' => 'school',
                            'logistik'         => 'inventory_2',
                            'lainnya'          => 'more_horiz',
                            default            => 'event_note',
                        };
                    @endphp
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary" style="font-variation-settings: 'FILL' 1;">{{ $jenisIcon }}</span>
                        <span class="text-sm text-on-surface font-medium">{{ $agenda->jenisKegiatanLabel() }}</span>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Pengaju</p>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold">
                            {{ strtoupper(substr($agenda->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm text-on-surface font-medium">{{ $agenda->user->name ?? '-' }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $agenda->user->email ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Tanggal Pelaksanaan</p>
                    <p class="text-sm text-on-surface">{{ $agenda->tanggal->translatedFormat('l, d F Y') }}</p>
                </div>

                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Waktu</p>
                    <p class="text-sm text-on-surface">{{ $agenda->waktu }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Lokasi</p>
                    <div class="flex items-start gap-1.5">
                        <span class="material-symbols-outlined text-[15px] text-on-surface-variant mt-0.5">location_on</span>
                        <p class="text-sm text-on-surface">{{ $agenda->lokasi }}</p>
                    </div>
                </div>

                @if ($agenda->deskripsi)
                <div class="sm:col-span-2">
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Deskripsi / Keterangan</p>
                    <p class="text-sm text-on-surface whitespace-pre-line">{{ $agenda->deskripsi }}</p>
                </div>
                @endif

                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Tanggal Pengajuan</p>
                    <p class="text-sm text-on-surface-variant">{{ $agenda->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>

                @if ($agenda->completed_at)
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Diselesaikan</p>
                    <p class="text-sm text-on-surface-variant">{{ $agenda->completed_at->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Hasil Pelaksanaan (jika sudah selesai) --}}
        @if ($agenda->isCompleted() || $agenda->anggaran || $agenda->keterangan_hasil || !empty($agenda->dokumentasi_files))
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-on-surface">Hasil Pelaksanaan</h2>
                    <p class="text-xs text-on-surface-variant">Laporan dan realisasi kegiatan</p>
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                    <span class="material-symbols-outlined text-[14px]">task_alt</span>
                    Terlaksana
                </span>
            </div>
            <div class="p-6 space-y-5">
                @if ($agenda->anggaran)
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Realisasi Anggaran</p>
                    <p class="text-base font-bold text-on-surface font-mono">
                        Rp {{ number_format($agenda->anggaran, 0, ',', '.') }}
                    </p>
                </div>
                @endif

                @if ($agenda->keterangan_hasil)
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-1">Keterangan Hasil</p>
                    <p class="text-sm text-on-surface whitespace-pre-line">{{ $agenda->keterangan_hasil }}</p>
                </div>
                @endif

                @if (!empty($agenda->dokumentasi_files))
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-2">Dokumentasi Kegiatan ({{ count($agenda->dokumentasi_files) }} file)</p>
                    <div class="space-y-2">
                        @foreach ($agenda->dokumentasi_files as $dok)
                        <div class="flex items-center gap-3 px-4 py-3 rounded-lg border border-outline-variant/40 bg-surface">
                            <span class="material-symbols-outlined text-xl text-primary">description</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-on-surface truncate">{{ $dok['original_name'] ?? basename($dok['path'] ?? '-') }}</p>
                                @if (!empty($dok['size']))
                                <p class="text-xs text-on-surface-variant">{{ number_format($dok['size'] / 1024, 1) }} KB</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Pertanggungan Terkait --}}
        @if ($agenda->submissions->isNotEmpty())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant">
                <h2 class="text-sm font-semibold text-on-surface">Pertanggungan Terkait</h2>
                <p class="text-xs text-on-surface-variant">{{ $agenda->submissions->count() }} pertanggungan dari agenda ini</p>
            </div>
            <div class="divide-y divide-outline-variant/30">
                @foreach ($agenda->submissions as $sub)
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <p class="text-sm font-semibold text-on-surface">{{ $sub->document_type }}</p>
                        <p class="text-xs text-on-surface-variant mt-0.5 font-mono">{{ $sub->no_ktn ?? '-' }} &bull; {{ $sub->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-semibold text-primary">Rp {{ number_format($sub->nominal ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    {{-- Kolom Kanan: Info Pengaju & Status Alur --}}
    <div class="space-y-4">

        {{-- Info Pengaju --}}
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            <h3 class="text-label-md text-on-surface-variant uppercase mb-4">Info Pengaju</h3>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                    {{ strtoupper(substr($agenda->user->name ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <p class="text-body-sm font-semibold text-on-surface">{{ $agenda->user->name ?? '-' }}</p>
                    <p class="text-xs text-on-surface-variant">{{ $agenda->user->email ?? '-' }}</p>
                </div>
            </div>
            <div class="space-y-2.5 border-t border-outline-variant/30 pt-4 text-xs">
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Diajukan</span>
                    <span class="text-on-surface font-medium">{{ $agenda->created_at->diffForHumans() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Total Agenda</span>
                    <span class="text-on-surface font-medium">{{ $agenda->user->agendas()->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Total Pertanggungan</span>
                    <span class="text-on-surface font-medium">{{ $agenda->user->submissions()->count() }}</span>
                </div>
            </div>
        </div>

        {{-- Catatan Alasan (jika ada) --}}
        @if ($agenda->alasan_penolakan)
        <div class="bg-red-50 border border-red-200 rounded-xl p-5">
            <h3 class="text-xs font-semibold text-red-700 uppercase mb-2">Alasan Penolakan</h3>
            <p class="text-sm text-red-800 whitespace-pre-line">{{ $agenda->alasan_penolakan }}</p>
        </div>
        @endif

        @if ($agenda->alasan_pembatalan)
        <div class="bg-surface-container border border-outline-variant rounded-xl p-5">
            <h3 class="text-xs font-semibold text-on-surface-variant uppercase mb-2">Alasan Pembatalan</h3>
            <p class="text-sm text-on-surface whitespace-pre-line">{{ $agenda->alasan_pembatalan }}</p>
        </div>
        @endif

    </div>

</div>

</x-otorisator-layout>
