{{-- resources/views/user/agenda/show.blade.php --}}
<x-user-layout>

{{-- Breadcrumb --}}
<nav class="mb-6 flex items-center gap-2 text-body-sm text-on-surface-variant">
    <a href="{{ route('user.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a href="{{ route('user.agenda.index') }}" class="hover:text-primary transition-colors">Agenda</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-on-surface font-medium truncate max-w-[200px]">{{ $agenda->nama_kegiatan }}</span>
</nav>

{{-- Flash messages --}}
@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-body-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

{{-- ===== Status Banner ===== --}}
@php
    $bannerConfig = match($agenda->status) {
        'menunggu'   => ['bg' => 'bg-amber-50 border-amber-200',   'icon' => 'schedule',     'icon_color' => 'text-amber-500', 'text_color' => 'text-amber-800'],
        'diterima'   => ['bg' => 'bg-blue-50 border-blue-200',     'icon' => 'check_circle', 'icon_color' => 'text-blue-500',  'text_color' => 'text-blue-800'],
        'ditolak'    => ['bg' => 'bg-red-50 border-red-200',       'icon' => 'cancel',       'icon_color' => 'text-red-500',   'text_color' => 'text-red-800'],
        'dibatalkan' => ['bg' => 'bg-surface-container border-outline-variant', 'icon' => 'block', 'icon_color' => 'text-on-surface-variant', 'text_color' => 'text-on-surface-variant'],
        'selesai'    => ['bg' => 'bg-emerald-50 border-emerald-200', 'icon' => 'task_alt',   'icon_color' => 'text-emerald-500','text_color' => 'text-emerald-800'],
        default      => ['bg' => 'bg-surface-container border-outline-variant', 'icon' => 'info', 'icon_color' => 'text-on-surface-variant', 'text_color' => 'text-on-surface-variant'],
    };
    $bannerMessage = match($agenda->status) {
        'menunggu'   => 'Agenda sedang menunggu persetujuan dari Otorisator.',
        'diterima'   => 'Agenda telah disetujui. Anda dapat melaksanakan kegiatan, menyelesaikannya, atau membatalkannya jika rencana berubah.',
        'ditolak'    => 'Agenda ini ditolak oleh Otorisator.' . ($agenda->alasan_penolakan ? ' Alasan: "' . $agenda->alasan_penolakan . '"' : ''),
        'dibatalkan' => 'Agenda ini telah Anda batalkan.' . ($agenda->alasan_pembatalan ? ' Alasan: "' . $agenda->alasan_pembatalan . '"' : ''),
        'selesai'    => 'Kegiatan telah terlaksana. Hasil dokumentasi dan anggaran telah terekam. Agenda siap untuk dipertanggungjawabkan.',
        default      => '',
    };
@endphp
<div class="mb-6 flex items-start gap-3 px-4 py-3.5 border rounded-xl {{ $bannerConfig['bg'] }}">
    <span class="material-symbols-outlined text-[22px] mt-0.5 {{ $bannerConfig['icon_color'] }}" style="font-variation-settings: 'FILL' 1;">{{ $bannerConfig['icon'] }}</span>
    <p class="text-body-sm {{ $bannerConfig['text_color'] }}">{{ $bannerMessage }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ===== Kolom Kiri (2/3): Data Utama + Hasil ===== --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Kartu Data Utama --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-outline-variant/50 flex items-center justify-between">
                <h2 class="text-md font-semibold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px] text-primary">edit_square</span>
                    Detail Kegiatan
                </h2>
                @php
                    $statusClass = match($agenda->status) {
                        'menunggu'   => 'bg-amber-50 text-amber-600 border-amber-300 shadow-sm',
                        'diterima'   => 'bg-blue-50 text-blue-600 border-blue-200',
                        'ditolak'    => 'bg-red-50 text-red-600 border-red-200',
                        'dibatalkan' => 'bg-surface-container text-on-surface-variant border-outline-variant',
                        'selesai'    => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                        default      => 'bg-surface-container text-on-surface-variant border-outline-variant',
                    };
                @endphp
                <span class="inline-flex items-center text-[12px] font-semibold px-3 py-1 rounded-full border {{ $statusClass }}">
                    @if($agenda->status == 'menunggu')
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></span>
                    @endif
                    {{ $agenda->statusLabel() }}
                </span>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8">
                    <div>
                        <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Nama Kegiatan</p>
                        <p class="text-md font-semibold text-on-surface">{{ $agenda->nama_kegiatan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Jenis Kegiatan</p>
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
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-emerald-200 bg-emerald-50/50">
                            <span class="material-symbols-outlined text-[16px] text-emerald-600" style="font-variation-settings: 'FILL' 1;">{{ $jenisIcon }}</span>
                            <span class="text-body-sm text-emerald-700 font-semibold">{{ $agenda->jenisKegiatanLabel() }}</span>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Tanggal Kegiatan</p>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant">calendar_today</span>
                            <p class="text-md text-on-surface font-semibold">{{ $agenda->tanggal->translatedFormat('l, d F Y') }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Waktu</p>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant">schedule</span>
                            <p class="text-md text-on-surface font-semibold">{{ $agenda->waktu }} WIB</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Lokasi</p>
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-error mt-0.5" style="font-variation-settings: 'FILL' 1;">location_on</span>
                            <p class="text-md text-on-surface font-semibold">{{ $agenda->lokasi }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Dibuat Pada</p>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant">schedule</span>
                            <p class="text-md text-on-surface-variant font-semibold">{{ $agenda->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                        </div>
                    </div>
                </div>

                @if ($agenda->deskripsi)
                <div class="mt-8">
                    <p class="text-sm text-on-surface-variant tracking-wider mb-2.5 font-medium">Deskripsi / Agenda Kegiatan</p>
                    <div class="bg-slate-50 border border-outline-variant/60 rounded-xl p-5">
                        <p class="text-body-md text-on-surface leading-relaxed whitespace-pre-line">{{ $agenda->deskripsi }}</p>
                    </div>
                </div>
                @endif

                {{-- Jika disetujui/diterima/ditolak/dibatalkan, Tindakan dimasukkan di kotak ini --}}
                @if ($agenda->isAccepted() || $agenda->canBeDeleted())
                <div class="mt-8 pt-6 border-t border-outline-variant/50">
                    <div class="flex flex-wrap justify-end gap-3">
                        @if ($agenda->isAccepted())
                        <button type="button" id="btn-batalkan-agenda"
                                onclick="document.getElementById('modal-batalkan').classList.remove('hidden')"
                                class="flex items-center gap-2 px-5 py-2.5 border border-error text-error hover:bg-error-container/20 text-label-md rounded-lg transition-all">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            Batalkan Agenda
                        </button>
                        <button type="button" id="btn-selesaikan-agenda"
                                onclick="document.getElementById('modal-selesaikan').classList.remove('hidden')"
                                class="flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-on-primary text-label-md rounded-lg transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            Selesaikan Agenda
                        </button>
                        @endif

                        @if ($agenda->canBeDeleted())
                        <form method="POST" action="{{ route('user.agenda.destroy', $agenda) }}" class="inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus agenda ini? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="flex items-center gap-2 px-5 py-2.5 border border-error text-error hover:bg-error-container/20 text-label-md rounded-lg transition-all">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                Hapus Agenda
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Jika Selesai, Hasil Kegiatan dimasukkan di kotak ini --}}
                @if ($agenda->isCompleted())
                <div class="mt-8 pt-6 border-t border-outline-variant/50">
                    <h3 class="text-sm text-on-surface tracking-wider mb-4 font-semibold text-emerald-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-emerald-600" style="font-variation-settings: 'FILL' 1;">task_alt</span>
                        Hasil Kegiatan
                    </h3>
                    <div class="bg-emerald-50/30 border border-emerald-200/60 rounded-xl p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Anggaran Keluar</p>
                                <p class="text-md font-semibold text-on-surface">
                                    Rp {{ number_format($agenda->anggaran ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Diselesaikan pada</p>
                                <p class="text-md font-semibold text-on-surface">{{ $agenda->completed_at->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                            
                            @if ($agenda->keterangan_hasil)
                            <div class="sm:col-span-2">
                                <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Laporan Hasil</p>
                                <p class="text-md font-semibold text-on-surface">{{ $agenda->keterangan_hasil }}</p>
                            </div>
                            @endif

                            @if ($agenda->dokumentasi_files && count($agenda->dokumentasi_files) > 0)
                            <div class="sm:col-span-2">
                                <p class="text-sm text-on-surface-variant tracking-wider mb-2 font-medium">Dokumentasi</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach ($agenda->dokumentasi_files as $file)
                                    <div class="flex items-center gap-3 p-3 bg-white border border-outline-variant rounded-lg shadow-sm">
                                        <span class="material-symbols-outlined text-[20px] text-primary">attach_file</span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-body-sm text-on-surface font-medium truncate">{{ $file['original_name'] }}</p>
                                            <p class="text-[11px] text-on-surface-variant">{{ number_format($file['size'] / 1024, 1) }} KB</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @else
                            <div class="sm:col-span-2">
                                <p class="text-sm text-on-surface-variant tracking-wider mb-1 font-medium">Dokumentasi</p>
                                <p class="text-body-sm text-on-surface-variant italic">Tidak ada dokumentasi yang diupload.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ===== Kolom Kanan (1/3): Panel Aksi ===== --}}
    <div class="space-y-4">

        {{-- CTA: Pertanggunkan Agenda (hanya saat selesai) --}}
        @if ($agenda->isCompleted())
        <div class="bg-surface-container-lowest border border-primary/30 rounded-xl p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px] text-primary" style="font-variation-settings: 'FILL' 1;">receipt_long</span>
                </div>
                <div>
                    <p class="text-body-sm font-semibold text-on-surface">Siap Dipertanggungjawabkan</p>
                    <p class="text-[11px] text-on-surface-variant">Agenda telah selesai</p>
                </div>
            </div>
            <p class="text-body-sm text-on-surface-variant mb-4">Pilih jenis pertanggungan yang sesuai dengan kegiatan ini untuk mengajukan beban keuangan.</p>
            <a href="{{ route('user.documents.select-type', ['agenda_id' => $agenda->id]) }}"
               id="btn-pertanggunkan-agenda"
               class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-primary hover:bg-primary/90 text-on-primary text-label-md rounded-lg transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">upload_file</span>
                Pertanggunkan Agenda
            </a>
        </div>
        @endif

        {{-- Kalender Kegiatan (Hanya jika belum selesai) --}}
        @if (!$agenda->isCompleted())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden p-5 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center border border-emerald-100">
                    <span class="material-symbols-outlined text-[20px] text-emerald-600">calendar_month</span>
                </div>
                <div>
                    <h3 class="text-body-md font-bold text-on-surface">Kalender Kegiatan</h3>
                    <p class="text-[11px] text-on-surface-variant">Jadwal & Timeline</p>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-5 px-1">
                    <div>
                        <p class="text-body-sm font-bold text-on-surface">{{ $agenda->tanggal->translatedFormat('F Y') }}</p>
                        @php
                            $isGanjil = $agenda->tanggal->month >= 8 || $agenda->tanggal->month <= 1;
                            $tahunMasuk = $agenda->tanggal->month >= 8 ? $agenda->tanggal->year : $agenda->tanggal->year - 1;
                        @endphp
                        <p class="text-[11px] text-on-surface-variant">Semester {{ $isGanjil ? 'Ganjil' : 'Genap' }} {{ $tahunMasuk }}/{{ $tahunMasuk + 1 }}</p>
                    </div>
                    <div class="flex gap-1 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[18px] cursor-pointer hover:text-primary">chevron_left</span>
                        <span class="material-symbols-outlined text-[18px] cursor-pointer hover:text-primary">chevron_right</span>
                    </div>
                </div>

                <div class="grid grid-cols-7 text-center text-xs gap-y-3">
                    <div class="text-on-surface-variant font-medium">Min</div>
                    <div class="text-on-surface-variant font-medium">Sen</div>
                    <div class="text-on-surface-variant font-medium">Sel</div>
                    <div class="text-on-surface-variant font-medium">Rab</div>
                    <div class="text-on-surface-variant font-medium">Kam</div>
                    <div class="text-on-surface-variant font-medium">Jum</div>
                    <div class="text-on-surface-variant font-medium">Sab</div>

                    @php
                        $dateForCal = $agenda->tanggal;
                        $firstDay = $dateForCal->copy()->startOfMonth();
                        $lastDay = $dateForCal->copy()->endOfMonth();
                        $startOffset = $firstDay->dayOfWeek; // 0 for Sunday
                        
                        $prevMonthDays = $firstDay->copy()->subMonth()->daysInMonth;
                    @endphp

                    {{-- Prev month trailing days --}}
                    @for($i = $startOffset - 1; $i >= 0; $i--)
                        <div class="text-on-surface-variant/40 font-medium flex items-center justify-center">{{ $prevMonthDays - $i }}</div>
                    @endfor

                    {{-- Current month days --}}
                    @for($i = 1; $i <= $lastDay->day; $i++)
                        @if($i == $agenda->tanggal->day)
                            <div class="relative flex justify-center items-center">
                                <div class="w-7 h-7 bg-[#1B6B3A] text-white rounded-full flex items-center justify-center font-bold relative z-10">{{ $i }}</div>
                                <div class="absolute -bottom-1.5 w-1 h-1 bg-[#1B6B3A] rounded-full"></div>
                            </div>
                        @else
                            <div class="text-on-surface font-medium flex items-center justify-center hover:bg-surface-container-low rounded-full cursor-pointer w-7 h-7 mx-auto">{{ $i }}</div>
                        @endif
                    @endfor

                    {{-- Next month leading days --}}
                    @php
                        $endOffset = (7 - (($startOffset + $lastDay->day) % 7)) % 7;
                    @endphp
                    @for($i = 1; $i <= $endOffset; $i++)
                        <div class="text-on-surface-variant/40 font-medium flex items-center justify-center">{{ $i }}</div>
                    @endfor
                </div>
            </div>
        </div>
        @endif

        {{-- Info Status --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 space-y-2">
            <h3 class="text-sm text-on-surface-variant tracking-wider mb-1 font-semibold">Riwayat Status</h3>
            <div class="space-y-2.5">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-primary flex-shrink-0"></span>
                    <span class="text-body-sm text-on-surface-variant">Dibuat: {{ $agenda->created_at->translatedFormat('d M Y') }}</span>
                </div>
                @if ($agenda->otorisator_action_at)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ $agenda->isRejected() ? 'bg-error' : 'bg-blue-500' }} flex-shrink-0"></span>
                    <span class="text-body-sm text-on-surface-variant">
                        {{ $agenda->isRejected() ? 'Ditolak' : 'Diterima' }}: {{ $agenda->otorisator_action_at->translatedFormat('d M Y') }}
                    </span>
                </div>
                @endif
                @if ($agenda->cancelled_at)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-on-surface-variant flex-shrink-0"></span>
                    <span class="text-body-sm text-on-surface-variant">Dibatalkan: {{ $agenda->cancelled_at->translatedFormat('d M Y') }}</span>
                </div>
                @endif
                @if ($agenda->completed_at)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                    <span class="text-body-sm text-on-surface-variant">Selesai: {{ $agenda->completed_at->translatedFormat('d M Y') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Riwayat Pertanggungan (hanya saat selesai) --}}
        @if ($agenda->isCompleted())
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
            <div class="px-4 py-3 border-b border-outline-variant/60 flex items-center gap-2">
                <h3 class="text-sm text-on-surface-variant tracking-wider mb-0.5 font-semibold">Riwayat Pertanggungan</h3>
            </div>

            @if ($agenda->submissions->isEmpty())
                <div class="px-4 py-5 text-center">
                    <span class="material-symbols-outlined text-2xl text-on-surface-variant/30 block mb-1">inbox</span>
                    <p class="text-[11px] text-on-surface-variant italic">Agenda belum dipertanggunkan.</p>
                </div>
            @else
                <div class="divide-y divide-outline-variant/40">
                    @foreach ($agenda->submissions as $submission)
                    <div class="px-4 py-3 hover:bg-surface-container/50 transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <p class="text-body-sm font-medium text-on-surface truncate">{{ $submission->document_type }}</p>
                                <p class="text-[11px] text-on-surface-variant mt-0.5">
                                    {{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? $submission->submission_type }}
                                </p>
                                <p class="text-[11px] text-on-surface-variant mt-0.5">
                                    {{ $submission->created_at->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @php
                                    $statusColors = [
                                        'in_review' => 'bg-amber-100 text-amber-700',
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                        'revision' => 'bg-orange-100 text-orange-700',
                                    ];
                                    $statusLabels = [
                                        'in_review' => 'Diproses',
                                        'completed' => 'Selesai',
                                        'rejected' => 'Ditolak',
                                        'revision' => 'Revisi',
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $statusColors[$submission->status] ?? 'bg-surface-container text-on-surface-variant' }}">
                                    {{ $statusLabels[$submission->status] ?? ucfirst($submission->status) }}
                                </span>
                                <a href="{{ route('user.documents.show', $submission) }}"
                                   class="text-primary hover:text-primary/80 transition-colors"
                                   title="Lihat Detail">
                                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="px-4 py-2.5 border-t border-outline-variant/40 text-right">
                    <span class="text-[11px] text-on-surface-variant">{{ $agenda->submissions->count() }} pertanggungan</span>
                </div>
            @endif
        </div>
        @endif

    </div>
</div>

{{-- ===== Modal: Selesaikan Agenda ===== --}}
@if ($agenda->isAccepted())
<div id="modal-selesaikan" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('modal-selesaikan').classList.add('hidden')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">
        <div class="px-6 py-5 border-b border-outline-variant/50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px] text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                </div>
                <h3 class="text-body-md font-semibold text-on-surface">Selesaikan Agenda</h3>
            </div>
            <button onclick="document.getElementById('modal-selesaikan').classList.add('hidden')"
                    class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form method="POST" action="{{ route('user.agenda.complete', $agenda) }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            {{-- Realisasi Anggaran --}}
            <div>
                <label for="anggaran" class="block text-label-md text-on-surface mb-1.5">
                    Realisasi Anggaran (Rp) <span class="text-error">*</span>
                </label>
                <input
                    type="number"
                    id="anggaran"
                    name="anggaran"
                    min="0"
                    step="1000"
                    placeholder="Contoh: 1500000"
                    class="w-full px-4 py-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-body-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                >
                @error('anggaran')
                    <p class="mt-1 text-[11px] text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan Hasil --}}
            <div>
                <label for="keterangan_hasil" class="block text-label-md text-on-surface mb-1.5">
                    Laporan / Keterangan Hasil
                    <span class="text-on-surface-variant font-normal">(opsional)</span>
                </label>
                <textarea
                    id="keterangan_hasil"
                    name="keterangan_hasil"
                    rows="3"
                    placeholder="Ringkasan hasil pelaksanaan kegiatan..."
                    class="w-full px-4 py-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-body-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none"
                ></textarea>
            </div>

            {{-- Upload Dokumentasi --}}
            <div>
                <label class="block text-label-md text-on-surface mb-1.5">
                    Dokumentasi Kegiatan
                    <span class="text-on-surface-variant font-normal">(opsional, maks. 10 file • JPG, PNG, PDF, 10MB)</span>
                </label>
                <div class="border-2 border-dashed border-outline-variant rounded-xl p-4 text-center hover:border-primary/50 transition-colors">
                    <span class="material-symbols-outlined text-3xl text-on-surface-variant/40 mb-2 block">upload_file</span>
                    <label for="dokumentasi" class="text-body-sm text-primary font-medium cursor-pointer hover:underline">
                        Pilih file dokumentasi
                    </label>
                    <p class="text-[11px] text-on-surface-variant mt-1">atau seret ke sini</p>
                    <input type="file" id="dokumentasi" name="dokumentasi[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                    <div id="selected-files" class="mt-3 space-y-1 text-left hidden"></div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary/90 text-on-primary text-label-md rounded-lg transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                    Simpan & Selesaikan
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-selesaikan').classList.add('hidden')"
                        class="px-4 py-2.5 text-label-md text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-lg transition-all">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== Modal: Batalkan Agenda ===== --}}
<div id="modal-batalkan" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('modal-batalkan').classList.add('hidden')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
        <div class="px-6 py-5 border-b border-outline-variant/50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-error-container/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px] text-error" style="font-variation-settings: 'FILL' 1;">cancel</span>
                </div>
                <h3 class="text-body-md font-semibold text-on-surface">Batalkan Agenda</h3>
            </div>
            <button onclick="document.getElementById('modal-batalkan').classList.add('hidden')"
                    class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form method="POST" action="{{ route('user.agenda.cancel', $agenda) }}" class="p-6 space-y-4">
            @csrf
            <p class="text-body-sm text-on-surface-variant">Apakah Anda yakin ingin membatalkan agenda ini? Status akan berubah menjadi <strong>"Dibatalkan"</strong>.</p>

            <div>
                <label for="alasan_pembatalan" class="block text-label-md text-on-surface mb-1.5">
                    Alasan Pembatalan
                    <span class="text-on-surface-variant font-normal">(opsional)</span>
                </label>
                <textarea
                    id="alasan_pembatalan"
                    name="alasan_pembatalan"
                    rows="3"
                    placeholder="Jelaskan alasan pembatalan..."
                    class="w-full px-4 py-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-body-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-error/20 focus:border-error transition-all resize-none"
                ></textarea>
            </div>

            <div class="flex gap-3 pt-1">
                <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-error hover:bg-error/90 text-white text-label-md rounded-lg transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">cancel</span>
                    Ya, Batalkan Agenda
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-batalkan').classList.add('hidden')"
                        class="px-4 py-2.5 text-label-md text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-lg transition-all">
                    Tidak
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    // Preview file name saat dipilih
    const fileInput = document.getElementById('dokumentasi');
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const container = document.getElementById('selected-files');
            container.innerHTML = '';
            if (this.files.length > 0) {
                container.classList.remove('hidden');
                Array.from(this.files).forEach(file => {
                    const div = document.createElement('div');
                    div.className = 'flex items-center gap-2 text-[11px] text-on-surface-variant';
                    div.innerHTML = `<span class="material-symbols-outlined text-[14px] text-primary">attach_file</span><span class="truncate">${file.name}</span>`;
                    container.appendChild(div);
                });
            } else {
                container.classList.add('hidden');
            }
        });
    }
</script>
@endpush

</x-user-layout>
