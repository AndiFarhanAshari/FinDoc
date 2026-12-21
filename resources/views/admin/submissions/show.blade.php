<x-admin-layout>

{{-- ===== Page Header ===== --}}
<div class="mb-6">
    <nav class="flex items-center gap-2 text-on-surface-variant text-body-sm mb-1.5">
        <a href="{{ route('admin.submissions.index') }}" class="hover:text-primary transition-colors">Documents</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-primary font-medium">Document Details</span>
    </nav>
    <h1 class="text-title-lg font-semibold text-on-surface">{{ $submission->no_ktn ?? $submission->document_type }}</h1>
</div>

@if (session('success'))
    <div class="mb-6 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-body-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-body-sm text-red-700 font-medium">
        {{ $errors->first() }}
    </div>
@endif


{{-- ===== Document Details Card ===== --}}
@php
    $totalBytes = 0;
    if (!empty($submission->attachment_files)) {
        foreach ($submission->attachment_files as $att) {
            $totalBytes += $att['size'] ?? 0;
        }
    }
    if ($submission->merged_pdf_path && \Illuminate\Support\Facades\Storage::disk('private')->exists($submission->merged_pdf_path)) {
        $totalBytes = max($totalBytes, \Illuminate\Support\Facades\Storage::disk('private')->size($submission->merged_pdf_path));
    }
    $fileSizeFormatted = '0 B';
    if ($totalBytes > 0) {
        if ($totalBytes < 1024) $fileSizeFormatted = $totalBytes . ' B';
        elseif ($totalBytes < 1048576) $fileSizeFormatted = round($totalBytes / 1024, 1) . ' KB';
        else $fileSizeFormatted = round($totalBytes / 1048576, 1) . ' MB';
    }
    $adminMergedPreviewUrl = route('admin.submissions.preview-file', [$submission, 'merged']);
@endphp

{{-- ===== Document Header & Preview Card Section ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

    {{-- Kartu Kiri: Informasi Dokumen (Sesuai Desain Gambar) --}}
    <div class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
        <div>
            {{-- Header: Ikon Kotak Hijau + Judul + Status Badge --}}
            <div class="flex items-center justify-between gap-4 pb-5 border-b border-surface-variant/80">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center text-emerald-700 flex-shrink-0 shadow-xs">
                        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">article</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-md font-semibold text-on-surface truncate tracking-tight">{{ $submission->document_type }}</h2>
                        <p class="text-sm text-on-surface-variant mt-0.5">
                            Pengaju: <span class="font-semibold text-on-surface">{{ $submission->user->name }}</span> ({{ $submission->user->email }})
                        </p>
                    </div>
                </div>

                {{-- Status Badge --}}
                <div>
                    @switch($submission->status)
                        @case('in_review')
                            <span class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-200">
                                Processing
                            </span>
                            @break
                        @case('completed')
                            <span class="inline-flex items-center px-3 py-1 bg-emerald-500/10 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-300">
                                Completed
                            </span>
                            @break
                        @case('rejected')
                            <span class="inline-flex items-center px-3 py-1 bg-red-50 text-red-700 text-xs font-semibold rounded-full border border-red-200">
                                Rejected
                            </span>
                            @break
                        @case('revision')
                            <span class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full border border-amber-200">
                                Revision
                            </span>
                            @break
                    @endswitch
                </div>
            </div>

            {{-- Metadata Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 pt-5">
                <div>
                    <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Tanggal Pengajuan</p>
                    <p class="text-body-md text-on-surface">{{ $submission->created_at->format('d M Y') }} • {{ $submission->created_at->format('H:i') }}</p>
                </div>
                <div>
                    <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Jenis Pertanggungan</p>
                    <p class="text-body-md text-on-surface">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</p>
                    @if ($submission->tanggal_ktn)
                        <p class="text-body-sm text-on-surface-variant">{{ $submission->tanggal_ktn->format('d M Y') }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Nominal</p>
                    <p class="text-body-md text-on-surface font-semibold">
                        {{ $submission->nominal ? 'Rp ' . number_format($submission->nominal, 0, ',', '.') : '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Kanan: Preview Document Mockup Card (Buka Tab Baru) --}}
    <div class="lg:col-span-4">
        <a href="{{ $adminMergedPreviewUrl }}"
           target="_blank"
           class="group relative h-full min-h-[170px] rounded-2xl overflow-hidden border border-emerald-900/20 bg-gradient-to-br from-slate-100 via-emerald-50/40 to-teal-100/60 p-4 shadow-sm hover:shadow-md transition-all duration-300 cursor-pointer flex flex-col justify-center items-center select-none block">
            
            {{-- Paper Background Mockup & Pin Effect --}}
            <div class="absolute inset-3 rounded-xl bg-white/80 border border-slate-200/90 shadow-inner flex flex-col justify-between p-4 transform -rotate-1 group-hover:rotate-0 transition-transform duration-300">
                {{-- Mockup Top Line Graphic --}}
                <div class="space-y-1.5 opacity-25">
                    <div class="h-1.5 bg-slate-400 rounded-full w-2/3"></div>
                    <div class="h-1 bg-slate-300 rounded-full w-full"></div>
                    <div class="h-1 bg-slate-300 rounded-full w-4/5"></div>
                </div>
                {{-- Mockup Bottom Line Graphic --}}
                <div class="space-y-1 opacity-20">
                    <div class="h-1 bg-slate-300 rounded-full w-3/4"></div>
                    <div class="h-1 bg-slate-300 rounded-full w-1/2"></div>
                </div>
            </div>

            {{-- Pin / Pushpin Decor Icon --}}
            <div class="absolute top-4 right-5 z-10 text-amber-700/80 drop-shadow-xs group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">push_pin</span>
            </div>

            {{-- Centered Action Badge: Eye Icon + "Preview Document" --}}
            <div class="relative z-10 flex flex-col items-center gap-2 bg-white/90 backdrop-blur-xs px-5 py-3.5 rounded-2xl shadow-sm border border-emerald-600/20 group-hover:border-emerald-600/40 group-hover:scale-105 transition-all">
                <div class="w-11 h-11 rounded-full bg-emerald-700/10 flex items-center justify-center text-emerald-800">
                    <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">visibility</span>
                </div>
                <span class="text-xs font-bold text-emerald-900 tracking-wide uppercase">Preview Document</span>
            </div>
        </a>
    </div>
</div>

{{-- ===== Management Section ===== --}}
<div class="grid grid-cols-12 gap-gutter">

    {{-- Panel Kiri: Tahapan + Aksi --}}
    <div class="col-span-12 lg:col-span-8 space-y-5">

        {{-- Tahapan Dokumen --}}
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 shadow-sm">
            <h2 class="text-title-md font-semibold text-on-surface mb-5">Progress Tahapan</h2>
            <div class="flex items-start">
                @foreach (\App\Models\Submission::STAGES as $stageOrder => $stageName)
                    @php
                        $stageLabels = [
                            1 => ['Verifikasi', 'Berkas'],
                            2 => ['Pengesahan', 'TTD'],
                            3 => ['Posisi', 'Keuangan'],
                            4 => ['Verifikasi', 'Keuangan'],
                            5 => ['Selesai', ''],
                        ];
                        $stagesMap  = $submission->stages->keyBy('order');
                        $stg        = $stagesMap->get($stageOrder);
                        $isDone     = $stg && $stg->status === 'completed';
                        $label      = $stageLabels[$stageOrder];
                        $canClick   = in_array($submission->status, ['in_review', 'completed']);
                    @endphp

                    <div class="flex flex-col items-center flex-1">
                        <div class="flex items-center w-full">
                            {{-- Connector kiri --}}
                            @if ($stageOrder > 1)
                                <div class="flex-1 h-0.5 {{ $isDone ? 'bg-primary' : 'bg-outline-variant/40' }} transition-colors duration-300"></div>
                            @else
                                <div class="flex-1"></div>
                            @endif

                            {{-- Bulatan Tahapan (klik untuk shortcut) --}}
                            @if ($canClick)
                                <form method="POST"
                                      action="{{ route('admin.submissions.shortcut-stage', $submission) }}"
                                      class="relative flex-shrink-0"
                                      title="Selesaikan hingga: {{ $stageName }}">
                                    @csrf
                                    <input type="hidden" name="stage_order" value="{{ $stageOrder }}">
                                    <button type="submit"
                                            onclick="return confirm('Tandai hingga tahap &quot;{{ $stageName }}&quot;? Tahapan sebelumnya akan otomatis diselesaikan.')"
                                            class="relative w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/40 group
                                            {{ $isDone ? 'bg-primary shadow-sm shadow-primary/30' : 'bg-surface-container border-2 border-outline-variant/50 hover:border-primary/60 hover:bg-primary/5' }}">
                                        @if ($isDone)
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            <span class="w-2 h-2 rounded-full bg-primary/0 group-hover:bg-primary/40 transition-colors duration-200"></span>
                                        @endif
                                    </button>
                                </form>
                            @else
                                <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center
                                    {{ $isDone ? 'bg-primary' : 'bg-surface-container border-2 border-outline-variant/30 opacity-40' }}">
                                    @if ($isDone)
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @endif
                                </div>
                            @endif

                            {{-- Connector kanan --}}
                            @if ($stageOrder < count(\App\Models\Submission::STAGES))
                                <div class="flex-1 h-0.5 {{ $isDone ? 'bg-primary' : 'bg-outline-variant/40' }} transition-colors duration-300"></div>
                            @else
                                <div class="flex-1"></div>
                            @endif
                        </div>

                        {{-- Label --}}
                        <div class="mt-2 text-center">
                            <span class="text-xs leading-tight font-medium {{ $isDone ? 'text-primary' : 'text-on-surface-variant' }} block">
                                {{ $label[0] }}
                            </span>
                            @if ($label[1])
                                <span class="text-xs leading-tight {{ $isDone ? 'text-primary' : 'text-on-surface-variant' }} block">
                                    {{ $label[1] }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @if (in_array($submission->status, ['in_review', 'completed']))
                <p class="text-xs text-on-surface-variant mt-4 text-center">Klik tahapan untuk menandai selesai hingga tahap tersebut</p>
            @endif
        </div>

        {{-- ===== Panel Notifikasi Otorisator (Moderasi) ===== --}}
        @if ($submission->otorisator_action && !$submission->is_forwarded_to_user)
            @php
                $oAction = $submission->otorisator_action;
                $oBy     = $submission->otorisatorActionBy;
                $oNote   = $submission->otorisator_note;
                $oAt     = $submission->otorisator_action_at;
                $isPending = !$submission->is_forwarded_to_user;
            @endphp
            <div class="bg-surface-container-lowest rounded-xl border {{ $oAction === 'revision' ? 'border-amber-300/60' : 'border-red-300/60' }} p-5 shadow-sm">
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined {{ $oAction === 'revision' ? 'text-amber-600' : 'text-red-600' }} text-lg" style="font-variation-settings: 'FILL' 1;">
                        {{ $oAction === 'revision' ? 'edit_note' : 'cancel' }}
                    </span>
                    <div>
                        <h3 class="text-md font-bold text-on-surface">
                            {{ $oAction === 'revision' ? 'Permintaan Revisi' : 'Penolakan Dokumen' }}
                        </h3>
                    </div>
                </div>
                <p class="text-sm text-on-surface-variant mb-4">
                    Oleh: <strong class="text-on-surface">{{ $oBy?->positionTitle() ?? '-' }}</strong> •
                    {{ $oAt ? $oAt->format('d M Y H:i') : '-' }}
                </p>

                <div class="bg-surface-container-low/60 border border-outline-variant/30 rounded-xl p-4 mb-4">
                    <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">Catatan Otorisator:</p>
                    <p class="text-sm text-on-surface mt-1 whitespace-pre-line">{{ $oNote ?: '-' }}</p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    {{-- Teruskan ke Pengaju --}}
                    <form method="POST" action="{{ route('admin.submissions.forward-otorisator-action', $submission) }}">
                        @csrf
                        <button type="submit" id="btn-forward-otorisator"
                                class="flex items-center justify-center gap-2 px-5 py-2.5 {{ $oAction === 'revision' ? 'bg-amber-500 hover:bg-amber-600' : 'bg-red-600 hover:bg-red-700' }} text-white text-xs sm:text-sm font-semibold rounded-xl transition shadow-xs">
                            <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">forward_to_inbox</span>
                            Teruskan ke Pengaju
                        </button>
                    </form>

                    {{-- Batalkan / Reset --}}
                    <form method="POST" action="{{ route('admin.submissions.cancel-otorisator-action', $submission) }}">
                        @csrf
                        <button type="submit" id="btn-cancel-otorisator"
                                onclick="return confirm('Batalkan tindakan otorisator dan kembalikan ke antrean? Pengajuan akan dikembalikan ke giliran otorisator tersebut.')"
                                class="flex items-center justify-center gap-2 px-5 py-2.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant/40 text-on-surface-variant hover:text-on-surface text-xs sm:text-sm font-semibold rounded-xl transition shadow-2xs">
                            <span class="material-symbols-outlined text-base">undo</span>
                            Batalkan & Kembalikan ke Otorisator
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- ===== KOTAK VERIFIKASI DOKUMEN (hanya saat stage 1 in_progress) ===== --}}
        @php
            $stage1          = $submission->stages->firstWhere('order', 1);
            $isStage1Active  = $stage1 && $stage1->status === 'in_progress' && $submission->status === 'in_review';
            $isReimbursement = ($submission->payment_method ?? 'reimbursement') === 'reimbursement';
            $formulirFilled  = $submission->hasFormulirFilled();
        @endphp

        @if ($isStage1Active)
        <div class="bg-surface-container-lowest border border-emerald-700/35 rounded-xl shadow-sm overflow-hidden"
             x-data="{
                 checkTanggal: false,
                 checkNominal: false,
                 checkKtn: false,
                 checkDocs: false,
                 checkRekening: false,
                 isReimbursement: {{ $isReimbursement ? 'true' : 'false' }},
                 formulirFilled: {{ $formulirFilled ? 'true' : 'false' }},
                 showFormulir: false,
                 formulirError: '',
                 isDirectPayment: {{ (($submission->payment_method ?? 'reimbursement') === 'direct_payment') ? 'true' : 'false' }},
                 vendors: {{ Js::from($vendors ?? collect()) }},
                 selectedVendorId: '',
                 form: {
                     account_name:   '{{ old('formulir_account_name', $submission->formulir_account_name ?? '') }}',
                     account_number: '{{ old('formulir_account_number', $submission->formulir_account_number ?? '') }}',
                     bank_name:      '{{ old('formulir_bank_name', $submission->formulir_bank_name ?? '') }}',
                     approved_by:    '{{ old('formulir_approved_by', $submission->formulir_approved_by ?? 'KaUr Keuangan dan SDM FIT') }}',
                     known_by:       '{{ old('formulir_known_by', $submission->formulir_known_by ?? 'Wakil Dekan II') }}',
                     verified_by:    '{{ old('formulir_verified_by', $submission->formulir_verified_by ?? 'Staff Verifikasi Keuangan Pusat') }}',
                     paid_by:        '{{ old('formulir_paid_by', $submission->formulir_paid_by ?? 'Staff Pembayaran Keuangan Pusat') }}',
                 },
                 init() {
                     if (this.form.account_name) {
                         const match = this.vendors.find(v => v.name.toLowerCase() === this.form.account_name.toLowerCase());
                         if (match) {
                             this.selectedVendorId = String(match.id);
                             this.form.bank_name = match.bank_name;
                             this.form.account_number = match.account_number;
                         }
                     }
                 },
                 applyVendor() {
                     const vendor = this.vendors.find(v => String(v.id) === String(this.selectedVendorId));
                     if (vendor) {
                         this.form.account_name = vendor.name;
                         this.form.bank_name = vendor.bank_name;
                         this.form.account_number = vendor.account_number;
                         this.formulirError = '';
                     } else {
                         this.form.account_name = '';
                         this.form.bank_name = '';
                         this.form.account_number = '';
                     }
                 },
                 saveDraftFormulir() {
                     if (this.isDirectPayment && (!this.form.account_name || !this.form.bank_name || !this.form.account_number)) {
                         this.formulirError = 'Harap pilih Nama Vendor terlebih dahulu.';
                         return;
                     }
                     if (!this.form.approved_by || !this.form.known_by || !this.form.verified_by || !this.form.paid_by) {
                         this.formulirError = 'Harap lengkapi seluruh kolom persetujuan.';
                         return;
                     }
                     this.formulirError = '';
                     this.formulirFilled = true;
                     this.showFormulir = false;
                 },
                 get checklistsChecked() {
                     const base = this.checkTanggal && this.checkNominal && this.checkKtn && this.checkDocs;
                     return this.isReimbursement ? (base && this.checkRekening) : base;
                 },
                 get allChecked() {
                     return this.checklistsChecked && this.formulirFilled;
                 },
                 get checkedCount() {
                     let count = 0;
                     if (this.checkTanggal) count++;
                     if (this.checkNominal) count++;
                     if (this.checkKtn) count++;
                     if (this.checkDocs) count++;
                     if (this.isReimbursement && this.checkRekening) count++;
                     if (this.formulirFilled) count++;
                     return count;
                 }
             }">

            {{-- Header Kotak --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-emerald-700/15 bg-surface-container-lowest">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-700 text-lg" style="font-variation-settings:'FILL' 1;">fact_check</span>
                    <h3 class="text-md font-semibold text-on-surface">Verifikasi Dokumen</h3>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span x-show="allChecked" x-cloak
                          class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-200/80">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1;">check_circle</span>
                        Semua Terverifikasi
                    </span>
                    <span x-show="!allChecked"
                          class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container text-on-surface-variant text-xs font-medium rounded-full border border-outline-variant/30">
                        <span class="material-symbols-outlined text-sm">checklist</span>
                        <span x-text="checkedCount + '/{{ $isReimbursement ? 6 : 5 }} Terverifikasi'"></span>
                    </span>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-3">

                {{-- Subtitle / Info (Hanya jika file_path tersedia) --}}
                @if ($submission->file_path)
                    <div class="flex items-center justify-between text-xs text-on-surface-variant pb-1">
                        <a href="{{ route('admin.submissions.preview-file', $submission) }}"
                           target="_blank"
                           class="inline-flex items-center gap-1 text-primary hover:underline font-semibold text-xs">
                            <span class="material-symbols-outlined text-sm">open_in_new</span>
                            Buka Preview Dokumen
                        </a>
                    </div>
                @endif

                {{-- Checklist Items --}}
                <div class="space-y-2.5">

                    {{-- 1. Tanggal KTN --}}
                    <label class="group flex items-start gap-3.5 p-4 rounded-xl border transition-all duration-150 cursor-pointer select-none"
                           :class="checkTanggal
                                ? 'border-primary/40 bg-primary/[0.03] shadow-xs'
                                : 'border-outline-variant/30 bg-surface-container-lowest hover:border-primary/30 hover:bg-surface-container-low/30'">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition-all"
                                 :class="checkTanggal ? 'bg-primary border-primary' : 'border-outline-variant/70 group-hover:border-primary/60'">
                                <svg x-show="checkTanggal" x-cloak class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <input type="checkbox" x-model="checkTanggal" class="sr-only">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface leading-snug">Apakah Tanggal KTN / Kuitansi sudah sesuai?</p>
                            <div class="mt-1 flex items-center gap-2 flex-wrap text-xs text-on-surface-variant">
                                <span>Input Pengaju:</span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-surface-container font-medium text-on-surface">
                                    <span class="material-symbols-outlined text-xs text-on-surface-variant">calendar_today</span>
                                    {{ $submission->tanggal_ktn?->format('d M Y') ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <span x-show="checkTanggal" x-cloak
                              class="flex-shrink-0 material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings:'FILL' 1;">check_circle</span>
                    </label>

                    {{-- 2. Nominal --}}
                    <label class="group flex items-start gap-3.5 p-4 rounded-xl border transition-all duration-150 cursor-pointer select-none"
                           :class="checkNominal
                                ? 'border-primary/40 bg-primary/[0.03] shadow-xs'
                                : 'border-outline-variant/30 bg-surface-container-lowest hover:border-primary/30 hover:bg-surface-container-low/30'">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition-all"
                                 :class="checkNominal ? 'bg-primary border-primary' : 'border-outline-variant/70 group-hover:border-primary/60'">
                                <svg x-show="checkNominal" x-cloak class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <input type="checkbox" x-model="checkNominal" class="sr-only">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface leading-snug">Apakah Nominal Pertanggungan sudah sesuai?</p>
                            <div class="mt-1 flex items-center gap-2 flex-wrap text-xs text-on-surface-variant">
                                <span>Input Pengaju:</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/60">
                                    Rp {{ number_format($submission->nominal ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        <span x-show="checkNominal" x-cloak
                              class="flex-shrink-0 material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings:'FILL' 1;">check_circle</span>
                    </label>

                    {{-- 3. No KTN --}}
                    <label class="group flex items-start gap-3.5 p-4 rounded-xl border transition-all duration-150 cursor-pointer select-none"
                           :class="checkKtn
                                ? 'border-primary/40 bg-primary/[0.03] shadow-xs'
                                : 'border-outline-variant/30 bg-surface-container-lowest hover:border-primary/30 hover:bg-surface-container-low/30'">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition-all"
                                 :class="checkKtn ? 'bg-primary border-primary' : 'border-outline-variant/70 group-hover:border-primary/60'">
                                <svg x-show="checkKtn" x-cloak class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <input type="checkbox" x-model="checkKtn" class="sr-only">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface leading-snug">Apakah No KTN / Kuitansi sudah sesuai?</p>
                            <div class="mt-1 flex items-center gap-2 flex-wrap text-xs text-on-surface-variant">
                                <span>Input Pengaju:</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-surface-container font-mono text-on-surface">
                                    {{ $submission->no_ktn ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <span x-show="checkKtn" x-cloak
                              class="flex-shrink-0 material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings:'FILL' 1;">check_circle</span>
                    </label>

                    {{-- 4. Kelengkapan Berkas Dokumen --}}
                    <label class="group flex items-start gap-3.5 p-4 rounded-xl border transition-all duration-150 cursor-pointer select-none"
                           :class="checkDocs
                                ? 'border-primary/40 bg-primary/[0.03] shadow-xs'
                                : 'border-outline-variant/30 bg-surface-container-lowest hover:border-primary/30 hover:bg-surface-container-low/30'">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition-all"
                                 :class="checkDocs ? 'bg-primary border-primary' : 'border-outline-variant/70 group-hover:border-primary/60'">
                                <svg x-show="checkDocs" x-cloak class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <input type="checkbox" x-model="checkDocs" class="sr-only">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface leading-snug">Apakah dokumen yang diajukan sudah lengkap?</p>
                            <p class="mt-0.5 text-xs text-on-surface-variant">Formulir pertanggungan, kuitansi/nota, invoice, dan berkas pendukung lainnya</p>
                        </div>
                        <span x-show="checkDocs" x-cloak
                              class="flex-shrink-0 material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings:'FILL' 1;">check_circle</span>
                    </label>

                    {{-- 5. No Rekening & Bank (khusus Reimbursement) --}}
                    <label class="flex items-start gap-3.5 p-4 rounded-xl border transition-all duration-150 select-none"
                           :class="!isReimbursement
                                ? 'border-outline-variant/20 bg-surface-container/20 cursor-not-allowed opacity-60'
                                : (checkRekening
                                    ? 'border-primary/40 bg-primary/[0.03] shadow-xs cursor-pointer group'
                                    : 'border-outline-variant/30 bg-surface-container-lowest hover:border-primary/30 hover:bg-surface-container-low/30 cursor-pointer group')">
                        <div class="flex-shrink-0 mt-0.5">
                            <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition-all"
                                 :class="!isReimbursement
                                     ? 'border-outline-variant/30 bg-surface-container/40'
                                     : (checkRekening ? 'bg-primary border-primary' : 'border-outline-variant/70 group-hover:border-primary/60')">
                                <svg x-show="checkRekening && isReimbursement" x-cloak class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <input type="checkbox" x-model="checkRekening" :disabled="!isReimbursement" class="sr-only">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-on-surface leading-snug">Apakah No Rekening dan Bank sudah sesuai?</p>
                            <div class="mt-1 text-xs text-on-surface-variant">
                                <template x-if="isReimbursement">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span>Bank:</span>
                                        <span class="font-semibold text-on-surface">{{ $submission->bank_name ? strtoupper($submission->bank_name) : '-' }}</span>
                                        <span>&bull;</span>
                                        <span>No Rekening:</span>
                                        <span class="font-mono font-medium text-on-surface">{{ $submission->account_number ?? '-' }}</span>
                                    </div>
                                </template>
                                <template x-if="!isReimbursement">
                                    <span class="italic text-on-surface-variant/70">Tidak berlaku — Sistem Pembayaran Direct Payment</span>
                                </template>
                            </div>
                        </div>
                        <span x-show="checkRekening && isReimbursement" x-cloak
                              class="flex-shrink-0 material-symbols-outlined text-primary text-xl mt-0.5" style="font-variation-settings:'FILL' 1;">check_circle</span>
                    </label>

                </div>

                {{-- ===== TOMBOL + MODAL FORMULIR PERTANGGUNGAN BEBAN ===== --}}
                <div class="pt-3 border-t border-outline-variant/20">


                    {{-- Tombol Buka Formulir (aktif hanya jika semua kotak verifikasi sudah dicentang) --}}
                    <button type="button"
                            :disabled="!checklistsChecked"
                            @click="if (checklistsChecked) { formulirError = ''; showFormulir = true; }"
                            :class="checklistsChecked
                                ? 'bg-surface-container-lowest hover:bg-primary/5 hover:border-primary/40 border-outline-variant/30 cursor-pointer'
                                : 'bg-surface-container/60 border-outline-variant/20 opacity-60 cursor-not-allowed'"
                            class="flex items-center gap-2.5 w-full px-4 py-3 rounded-xl border transition-all duration-150 group">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors"
                             :class="formulirFilled ? 'bg-emerald-50 text-emerald-600' : (checklistsChecked ? 'bg-primary/10 text-primary group-hover:bg-primary/15' : 'bg-surface-container text-on-surface-variant/50')">
                            <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' 1;"
                                  x-text="formulirFilled ? 'task_alt' : 'edit_document'"></span>
                        </div>
                        <div class="flex-1 text-left">
                            <p class="text-sm font-semibold text-on-surface">Lengkapi Formulir Pertanggungan Beban</p>
                            <p class="text-xs mt-0.5" :class="formulirFilled ? 'text-emerald-600' : 'text-on-surface-variant'">
                                <span x-show="!checklistsChecked">Centang semua poin verifikasi di atas terlebih dahulu</span>
                                <span x-show="checklistsChecked && formulirFilled" x-cloak>Draf formulir sudah diisi — klik untuk mengubah</span>
                                <span x-show="checklistsChecked && !formulirFilled" x-cloak>Isi data pembayaran &amp; persetujuan untuk PDF</span>
                            </p>
                        </div>
                        <span x-show="formulirFilled"
                              class="flex-shrink-0 inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-200/80">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1;">check_circle</span>
                            Draf Siap
                        </span>
                        <span x-show="!formulirFilled" x-cloak
                              class="flex-shrink-0 material-symbols-outlined text-on-surface-variant/50 text-xl transition-colors"
                              :class="checklistsChecked && 'group-hover:text-primary'">
                            chevron_right
                        </span>
                    </button>

                    {{-- ===== MODAL OVERLAY ===== --}}
                    <div x-show="showFormulir" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-50 flex items-center justify-center p-4"
                         style="background: rgba(0,0,0,0.55);"
                         @click.self="showFormulir = false">

                        <div x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                             class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">

                            {{-- Modal Header (Fixed at top, solid white bg) --}}
                            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-white flex-shrink-0 z-10">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center flex-shrink-0">
                                        <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' 1;">edit_document</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-800">Formulir Pertanggungan Beban</h3>
                                </div>
                                <button type="button" @click="showFormulir = false"
                                        class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                                    <span class="material-symbols-outlined text-lg">close</span>
                                </button>
                            </div>

                            {{-- Draft Container (disimpan permanen saat Selesaikan Verifikasi Dokumen) --}}
                            <div class="flex flex-col flex-1 overflow-hidden">

                                {{-- Modal Body (Only body scrolls) --}}
                                <div class="p-6 space-y-6 overflow-y-auto flex-1 bg-white">

                                    <div x-show="formulirError" x-cloak
                                         class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-xs font-medium rounded-xl"
                                         x-text="formulirError"></div>

                                    {{-- ── Data Pembayaran ── --}}
                                    <div>
                                        <div class="flex items-center gap-2 mb-3">
                                            <span class="material-symbols-outlined text-base text-emerald-700">account_balance</span>
                                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Data Pembayaran</h4>
                                            <span x-show="!isDirectPayment"
                                                  class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 border border-amber-200/70 text-amber-700 text-[10px] font-semibold rounded-full">
                                                <span class="material-symbols-outlined text-xs">lock</span>
                                                Diambil dari data pengaju (Reimbursement)
                                            </span>
                                        </div>
                                        <div class="space-y-3" :class="!isDirectPayment && 'opacity-50 pointer-events-none select-none'">
                                            {{-- Nama Vendor (otomatis mengisi Bank & No Rekening) --}}
                                            <div>
                                                <div class="flex items-center justify-between mb-1.5">
                                                    <label class="block text-xs font-semibold text-slate-600">Nama Vendor</label>
                                                    <a href="{{ route('admin.vendors.index') }}" target="_blank"
                                                       class="text-[11px] font-medium text-emerald-700 hover:underline">
                                                        Kelola Vendor
                                                    </a>
                                                </div>
                                                <template x-if="isDirectPayment">
                                                    <div>
                                                        <select x-model="selectedVendorId"
                                                                @change="applyVendor()"
                                                                required
                                                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                                                            <option value="">-- Pilih Nama Vendor --</option>
                                                            @foreach ($vendors ?? [] as $vendor)
                                                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" name="formulir_account_name" x-model="form.account_name">
                                                    </div>
                                                </template>
                                                <template x-if="!isDirectPayment">
                                                    <input type="text"
                                                           x-model="form.account_name"
                                                           disabled
                                                           placeholder="Nama pemilik rekening"
                                                           class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-500">
                                                </template>
                                            </div>
                                            {{-- Bank (otomatis dari Vendor, dikunci/hanya tampilan) --}}
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Bank</label>
                                                <input type="text"
                                                       x-model="form.bank_name"
                                                       disabled
                                                       placeholder="Nama Bank"
                                                       class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-600 placeholder:text-slate-400 cursor-not-allowed select-none">
                                                <input type="hidden" name="formulir_bank_name" x-model="form.bank_name" :disabled="!isDirectPayment">
                                            </div>
                                            {{-- No Rekening (otomatis dari Vendor, dikunci/hanya tampilan) --}}
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">No Rekening</label>
                                                <input type="text"
                                                       x-model="form.account_number"
                                                       disabled
                                                       placeholder="Nomor Rekening"
                                                       class="w-full px-3.5 py-2.5 text-sm font-mono bg-slate-100 border border-slate-200 rounded-xl text-slate-600 placeholder:text-slate-400 cursor-not-allowed select-none">
                                                <input type="hidden" name="formulir_account_number" x-model="form.account_number" :disabled="!isDirectPayment">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Divider --}}
                                    <div class="border-t border-slate-100"></div>

                                    {{-- ── Persetujuan ── --}}
                                    <div>
                                        <div class="flex items-center gap-2 mb-3">
                                            <span class="material-symbols-outlined text-base text-emerald-700">approval</span>
                                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Persetujuan</h4>
                                        </div>
                                        <div class="space-y-3">

                                            {{-- Disetujui Oleh --}}
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Disetujui Oleh</label>
                                                <select name="formulir_approved_by" x-model="form.approved_by"
                                                        class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                                                    <option value="KaUr Keuangan dan SDM FIT">KaUr Keuangan dan SDM FIT</option>
                                                </select>
                                            </div>

                                            {{-- Mengetahui / Menyetujui --}}
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mengetahui / Menyetujui</label>
                                                <select name="formulir_known_by" x-model="form.known_by"
                                                        class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                                                    <option value="Wakil Dekan II">Wakil Dekan II</option>
                                                </select>
                                            </div>

                                            {{-- Verifikasi --}}
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Verifikasi</label>
                                                <select name="formulir_verified_by" x-model="form.verified_by"
                                                        class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                                                    <option value="Staff Verifikasi Keuangan Pusat">Staff Verifikasi Keuangan Pusat</option>
                                                </select>
                                            </div>

                                            {{-- Fiat Bayar --}}
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Fiat Bayar</label>
                                                <select name="formulir_paid_by" x-model="form.paid_by"
                                                        class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 transition">
                                                    <option value="Staff Pembayaran Keuangan Pusat">Staff Pembayaran Keuangan Pusat</option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                                {{-- Modal Footer (Fixed at bottom) --}}
                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-100 bg-white flex-shrink-0 z-10">
                                    <button type="button" @click="showFormulir = false"
                                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 border border-slate-200/60 transition-all">
                                        Batal
                                    </button>
                                    <button type="button" @click="saveDraftFormulir()"
                                            class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm hover:shadow transition-all">
                                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1;">save</span>
                                        Simpan Draf
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action / Submit Form --}}
                <div class="pt-3 border-t border-outline-variant/20">
                    <form method="POST" action="{{ route('admin.submissions.shortcut-stage', $submission) }}">
                        @csrf
                        <input type="hidden" name="stage_order" value="1">
                        <input type="hidden" name="formulir_account_name" :value="form.account_name">
                        <input type="hidden" name="formulir_bank_name" :value="form.bank_name">
                        <input type="hidden" name="formulir_account_number" :value="form.account_number">
                        <input type="hidden" name="formulir_approved_by" :value="form.approved_by">
                        <input type="hidden" name="formulir_known_by" :value="form.known_by">
                        <input type="hidden" name="formulir_verified_by" :value="form.verified_by">
                        <input type="hidden" name="formulir_paid_by" :value="form.paid_by">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex-1">
                                <p class="text-xs text-on-surface-variant leading-relaxed" x-show="!allChecked">
                                    Centang seluruh poin verifikasi di atas untuk dapat menyelesaikan verifikasi berkas.
                                </p>
                                <p class="text-xs text-primary font-semibold flex items-center gap-1.5" x-show="allChecked" x-cloak>
                                    <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1;">check_circle</span>
                                    Semua poin terverifikasi. Klik tombol untuk memproses ke tahap Pengesahan TTD.
                                </p>
                            </div>
                            <button type="submit"
                                    :disabled="!allChecked"
                                    :class="allChecked
                                        ? 'bg-primary hover:bg-primary-container text-white shadow-sm hover:shadow cursor-pointer'
                                        : 'bg-surface-container text-on-surface-variant/40 cursor-not-allowed border border-outline-variant/20'"
                                    onclick="return confirm('Selesaikan verifikasi berkas dokumen dan lanjutkan pengajuan ke tahap Pengesahan TTD?')"
                                    class="flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold transition-all whitespace-nowrap flex-shrink-0">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1;">verified</span>
                                Selesaikan Verifikasi Dokumen
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        @endif


        {{-- Tampilkan banner revisi jika sedang revision --}}
        @if ($submission->isRevision())
            <div class="bg-surface-container-lowest border border-amber-300/60 rounded-xl p-5 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-amber-600 text-lg">refresh</span>
                    <h3 class="text-md font-bold text-on-surface">Menunggu Revisi dari User</h3>
                </div>
                <p class="text-xs text-on-surface-variant mb-3">Alasan revisi telah dikirim ke user. Pengajuan akan kembali aktif setelah admin membatalkan revisi.</p>

                @if ($submission->revision_reason)
                    <div class="p-3.5 bg-surface-container-low/60 border border-outline-variant/30 rounded-xl mb-3">
                        <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide mb-1">Catatan Revisi:</p>
                        <p class="text-sm text-on-surface font-medium whitespace-pre-line">{{ $submission->revision_reason }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.submissions.cancel-revision', $submission) }}">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Batalkan permintaan revisi? Pengajuan akan kembali ke status Diproses.')"
                        class="flex items-center gap-1.5 px-4 py-2 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant/40 hover:border-outline-variant text-on-surface-variant hover:text-on-surface text-xs font-semibold rounded-xl shadow-2xs transition">
                        <span class="material-symbols-outlined text-sm">undo</span>
                        Batalkan Revisi
                    </button>
                </form>
            </div>
        @endif

        {{-- Aksi: Minta Revisi + Tolak (hanya jika in_review atau revision) --}}
        @if (in_array($submission->status, ['in_review', 'revision']))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Minta Revisi --}}
            <div class="bg-surface-container-lowest border border-amber-200/60 rounded-xl p-5 shadow-sm"
                 x-data="{
                     open: false,
                     selected: [],
                     description: {{ json_encode(old('revision_reason', $submission->revision_reason) ?? '') }},
                     quickReasons: [
                         'Revisi Nominal',
                         'Revisi DRK Akun Keuangan',
                         'Revisi Lampiran',
                         'Revisi Kuitansi',
                         'Revisi Kurang Berkas',
                         'Lainnya',
                     ],
                     toggleReason(reason) {
                         const idx = this.selected.indexOf(reason);
                         if (idx === -1) { this.selected.push(reason); }
                         else { this.selected.splice(idx, 1); }
                     },
                     get composedValue() {
                         const filtered = this.selected.filter(r => r !== 'Lainnya');
                         let label = '';
                         if (filtered.length === 1) {
                             label = filtered[0];
                         } else if (filtered.length === 2) {
                             label = filtered[0] + ' dan ' + filtered[1];
                         } else if (filtered.length > 2) {
                             label = filtered.slice(0, -1).join(', ') + ', dan ' + filtered[filtered.length - 1];
                         }
                         const desc = this.description.trim();
                         if (label && desc) return label + '. ' + desc;
                         if (label) return label;
                         if (desc) return desc;
                         return '';
                     },
                     get isDescriptionRequired() {
                         return this.selected.length === 0 || this.selected.includes('Lainnya');
                     },
                     get isValid() {
                         if (this.isDescriptionRequired) {
                             return this.description.trim().length > 0;
                         }
                         return this.composedValue.trim().length > 0;
                     }
                 }">
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-amber-600 text-lg">refresh</span>
                    <p class="text-body-md font-semibold text-on-surface">Revisi</p>
                </div>
                <p class="text-body-sm text-on-surface-variant mb-4">Kirim catatan revisi kepada user untuk memperbaiki pengajuan.</p>

                <button type="button" @click="open = !open"
                    class="flex items-center gap-2 w-full px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-label-md rounded-lg transition">
                    <span class="material-symbols-outlined text-base">edit_note</span>
                    Minta Revisi
                </button>

                <form method="POST" action="{{ route('admin.submissions.request-revision', $submission) }}"
                      x-show="open" x-cloak class="mt-4 space-y-4"
                      @submit.prevent="if(isValid){ $el.submit(); }">
                    @csrf

                    {{-- Quick-select alasan --}}
                    <div>
                        <p class="text-xs font-medium text-on-surface-variant mb-2">Alasan Umum <span class="text-amber-600 text-[11px]">(opsional, pilih satu atau lebih)</span></p>
                        <div class="space-y-1.5">
                            <template x-for="reason in quickReasons" :key="reason">
                                <button
                                    type="button"
                                    @click="toggleReason(reason)"
                                    :class="selected.includes(reason)
                                        ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
                                        : 'bg-amber-50/80 text-amber-900 border-amber-200/80 hover:border-amber-400 hover:bg-amber-100/60'"
                                    class="w-full flex items-center justify-between px-3 py-1.5 rounded-lg border text-xs font-medium transition-all duration-150 select-none text-left">
                                    <span x-text="reason"></span>
                                    <span class="material-symbols-outlined text-[15px] transition-all"
                                          :class="selected.includes(reason) ? 'opacity-100' : 'opacity-0 w-0 overflow-hidden'"
                                          style="font-variation-settings:'FILL' 1;">check_circle</span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Deskripsi tambahan --}}
                    <div>
                        <label for="revision_description" class="block text-xs font-medium text-on-surface-variant mb-1.5">
                            Deskripsi / Keterangan Tambahan
                            <span x-show="isDescriptionRequired" class="text-error">*</span>
                            <span x-show="!isDescriptionRequired" class="text-amber-600 text-[11px]">(opsional)</span>
                        </label>
                        <textarea
                            id="revision_description"
                            x-model="description"
                            rows="3"
                            placeholder="Jelaskan apa yang perlu diperbaiki user..."
                            :required="isDescriptionRequired"
                            class="w-full text-xs border border-amber-300 rounded-lg px-3 py-2 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-100 resize-none bg-amber-50/50 @error('revision_reason') border-error @enderror"
                        ></textarea>
                        @error('revision_reason')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hidden field yang menyimpan nilai akhir --}}
                    <input type="hidden" name="revision_reason" :value="composedValue">

                    {{-- Preview hasil akhir --}}
                    <div x-show="composedValue.trim().length > 0"
                         x-transition
                         class="px-3 py-2 bg-amber-100/60 border border-amber-300/80 rounded-lg">
                        <p class="text-[11px] font-semibold text-amber-800 mb-0.5 flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs">preview</span>
                            Pratinjau Catatan ke User:
                        </p>
                        <p class="text-xs text-amber-950 italic" x-text="composedValue"></p>
                    </div>

                    <button type="submit" id="btn-submit-revision"
                        :disabled="!isValid"
                        :class="isValid ? 'bg-amber-500 hover:bg-amber-600 cursor-pointer' : 'bg-amber-300 cursor-not-allowed'"
                        class="flex items-center gap-1.5 px-4 py-2 text-white text-xs font-semibold rounded-lg transition w-full justify-center">
                        <span class="material-symbols-outlined text-sm">send</span>
                        Kirim Permintaan Revisi
                    </button>
                </form>
            </div>

            {{-- Tolak Dokumen --}}
            <div class="bg-surface-container-lowest border border-error/20 rounded-xl p-5 shadow-sm" x-data="{ open: false }">
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-error text-lg" style="font-variation-settings:'FILL' 1;">cancel</span>
                    <p class="text-body-md font-semibold text-on-surface">Tolak Dokumen</p>
                </div>
                <p class="text-body-sm text-on-surface-variant mb-4">Tolak pengajuan ini dan berikan alasan kepada user.</p>

                <button type="button" @click="open = !open"
                    class="flex items-center gap-2 w-full px-4 py-2.5 bg-error hover:bg-error/90 text-white text-label-md rounded-lg transition">
                    <span class="material-symbols-outlined text-base" style="font-variation-settings:'FILL' 1;">cancel</span>
                    Tolak Dokumen
                </button>

                <form method="POST" action="{{ route('admin.submissions.reject', $submission) }}"
                      x-show="open" x-cloak class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="rejection_reason" class="block text-label-md text-on-surface-variant mb-1.5">
                            Alasan Penolakan <span class="text-error">*</span>
                        </label>
                        <textarea
                            name="rejection_reason"
                            id="rejection_reason"
                            rows="3"
                            placeholder="Jelaskan alasan penolakan..."
                            required
                            class="w-full text-body-sm border border-error/30 rounded-lg px-3 py-2 focus:outline-none focus:border-error focus:ring-2 focus:ring-error/10 resize-none @error('rejection_reason') border-error @enderror"
                        >{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <p class="mt-1 text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" id="btn-confirm-reject"
                        class="flex items-center gap-1.5 px-4 py-2 bg-error text-white text-label-md rounded-lg hover:bg-error/90 transition">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1;">cancel</span>
                        Konfirmasi Penolakan
                    </button>
                </form>
            </div>

        </div>
        @endif

        {{-- Banner ditolak --}}
        @if ($submission->isRejected())
            <div class="bg-error/5 border border-error/20 rounded-xl p-5 flex items-start gap-3">
                <span class="material-symbols-outlined text-error mt-0.5" style="font-variation-settings:'FILL' 1;">cancel</span>
                <div class="flex-1">
                    <p class="text-body-md font-semibold text-error">Pengajuan Ditolak</p>
                    @if ($submission->rejection_reason)
                        <p class="text-body-sm text-on-surface-variant mt-1">{{ $submission->rejection_reason }}</p>
                    @endif
                    <form method="POST" action="{{ route('admin.submissions.cancel-rejection', $submission) }}" class="mt-3">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('Batalkan penolakan? Pengajuan akan dikembalikan ke status sebelumnya.')"
                            class="flex items-center gap-1.5 px-3 py-1.5 bg-error/80 hover:bg-error text-white text-label-sm rounded-lg transition">
                            <span class="material-symbols-outlined text-sm">undo</span>
                            Batalkan Penolakan
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </div>

    {{-- Panel Kanan: Info Pengaju --}}
    <div class="col-span-12 lg:col-span-4 space-y-4">

        {{-- Info Pengaju --}}
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            <h3 class="text-label-md text-on-surface-variant uppercase mb-4">Informasi Pengaju</h3>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-primary-container/10 flex items-center justify-center text-primary font-bold text-body-md">
                    {{ strtoupper(substr($submission->user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-body-md font-semibold text-on-surface">{{ $submission->user->name }}</p>
                    <p class="text-body-sm text-on-surface-variant">{{ $submission->user->email }}</p>
                </div>
            </div>
            <div class="space-y-3 border-t border-outline-variant/30 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-body-sm text-on-surface-variant">ID Pengajuan</span>
                    <span class="text-body-sm font-mono text-on-surface">#{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-body-sm text-on-surface-variant">Tanggal</span>
                    <span class="text-body-sm text-on-surface">{{ $submission->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-body-sm text-on-surface-variant">Nominal</span>
                    <span class="text-body-sm font-semibold text-primary">{{ $submission->nominal ? 'Rp ' . number_format($submission->nominal, 0, ',', '.') : '-' }}</span>
                </div>
                <div class="h-px bg-outline-variant/30"></div>
                <div class="flex justify-between items-center">
                    <span class="text-body-sm text-on-surface-variant">Total Pengajuan</span>
                    <span class="text-body-sm font-semibold text-on-surface">{{ $submission->user->submissions()->count() }}</span>
                </div>
            </div>
        </div>

        {{-- Informasi Agenda --}}
        @if ($submission->agenda)
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            <h3 class="text-label-md text-on-surface-variant uppercase mb-4">Informasi Agenda</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-[11px] text-on-surface-variant mb-0.5">Nama Kegiatan</p>
                    <p class="text-body-sm font-semibold text-on-surface">{{ $submission->agenda->nama_kegiatan }}</p>
                </div>
                <div class="h-px bg-outline-variant/30"></div>
                <div>
                    <p class="text-[11px] text-on-surface-variant mb-0.5">Jenis Kegiatan</p>
                    <p class="text-body-sm text-on-surface">{{ $submission->agenda->jenisKegiatanLabel() }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-on-surface-variant mb-0.5">Tanggal Pelaksanaan</p>
                    <p class="text-body-sm text-on-surface">{{ $submission->agenda->tanggal->translatedFormat('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-on-surface-variant mb-0.5">Waktu</p>
                    <p class="text-body-sm text-on-surface">{{ $submission->agenda->waktu }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-on-surface-variant mb-0.5">Lokasi</p>
                    <p class="text-body-sm text-on-surface">{{ $submission->agenda->lokasi }}</p>
                </div>
                <div class="h-px bg-outline-variant/30"></div>
                <div>
                    <p class="text-[11px] text-on-surface-variant mb-0.5">Tanggal Dibuat</p>
                    <p class="text-body-sm text-on-surface-variant">{{ $submission->agenda->created_at->translatedFormat('d F Y') }}</p>
                </div>
            </div>
            <a href="{{ route('admin.agenda.show', $submission->agenda) }}"
               class="mt-4 flex items-center gap-1.5 text-body-sm text-primary hover:text-primary/80 transition-colors">
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                Lihat Detail Agenda
            </a>
        </div>
        @endif
    </div>
</div>


{{-- ===== Diskusi & Klarifikasi Pengaju ===== --}}
<div x-data="adminDiscussionChat({{ $submission->id }})" class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-sm mt-6 mb-8 overflow-hidden">
    <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between bg-surface-container-lowest">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-xl">forum</span>
            <div>
                <h2 class="text-title-sm font-semibold text-on-surface">Diskusi & Tanya Jawab Pengaju</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Percakapan antara pengaju ({{ $submission->user->name }}), dan Admin.</p>
            </div>
        </div>

        <template x-if="isEscalated">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                Membutuhkan Tanggapan Admin
            </span>
        </template>
    </div>

    {{-- Chat Messages List --}}
    <div class="p-6 bg-surface/30 min-h-[180px] max-h-[360px] overflow-y-auto space-y-4" id="admin-chat-container">
        <template x-if="messages.length === 0">
            <div class="py-8 text-center text-on-surface-variant text-xs">
                <span class="material-symbols-outlined text-3xl text-on-surface-variant/30 mb-1 block">chat_bubble_outline</span>
                Belum ada percakapan atau pertanyaan yang diajukan oleh pengguna untuk dokumen ini.
            </div>
        </template>

        <template x-for="msg in messages" :key="msg.id">
            <div :class="msg.sender_type === 'admin' ? 'flex justify-end gap-3' : 'flex items-start gap-3'">
                {{-- Avatar --}}
                <template x-if="msg.sender_type !== 'admin'">
                    <div :class="msg.sender_type === 'ai' ? 'bg-primary/10 text-primary' : 'bg-surface-container text-on-surface-variant'"
                         class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold">
                        <span class="material-symbols-outlined text-base" x-text="msg.sender_type === 'ai' ? 'smart_toy' : 'person'"></span>
                    </div>
                </template>

                {{-- Bubble --}}
                <div :class="msg.sender_type === 'admin'
                        ? 'bg-emerald-600 text-white rounded-2xl rounded-tr-none'
                        : (msg.sender_type === 'ai'
                            ? 'bg-surface-container-lowest border border-outline-variant/40 text-on-surface rounded-2xl rounded-tl-none'
                            : 'bg-primary-container/10 border border-primary/20 text-on-surface rounded-2xl rounded-tl-none')"
                     class="p-4 max-w-[85%] text-body-sm shadow-xs space-y-1.5">
                    <div class="flex items-center justify-between gap-4 text-[10px]"
                         :class="msg.sender_type === 'admin' ? 'text-emerald-100' : 'text-on-surface-variant'">
                        <span class="font-semibold" x-text="msg.sender_name"></span>
                        <span x-text="msg.time_ago"></span>
                    </div>
                    <div class="text-xs leading-relaxed whitespace-pre-line" x-text="msg.message"></div>
                </div>
            </div>
        </template>
    </div>

    {{-- Admin Reply Box --}}
    <div class="p-4 border-t border-surface-variant bg-surface-container-lowest">
        <form @submit.prevent="sendReply()" class="flex gap-2 items-center">
            <input type="text"
                   x-model="replyText"
                   :disabled="isSending"
                   placeholder="Ketik tanggapan resmi admin fakultas..."
                   class="flex-1 bg-surface border border-outline-variant rounded-xl px-4 py-2.5 text-xs text-on-surface placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-1 focus:ring-primary disabled:opacity-50">
            <button type="submit"
                    :disabled="!replyText.trim() || isSending"
                    class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-medium text-xs flex items-center gap-1.5 transition disabled:opacity-40 disabled:cursor-not-allowed">
                <span class="material-symbols-outlined text-base">send</span>
                <span>Balas Pengaju</span>
            </button>
        </form>
    </div>
</div>

{{-- ===== Activity Timeline / Audit Trail ===== --}}
<div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-sm mb-8 overflow-hidden">
    <div class="px-6 py-4 border-b border-surface-variant flex items-center gap-3">
        <span class="material-symbols-outlined text-primary text-xl">history</span>
        <h2 class="text-title-sm font-semibold text-on-surface">Riwayat Aktivitas</h2>
        <span class="ml-auto text-label-sm text-on-surface-variant bg-surface-container rounded-full px-2.5 py-0.5">
            {{ $submission->auditLogs->count() }} entri
        </span>
    </div>

    @if ($submission->auditLogs->isEmpty())
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <span class="material-symbols-outlined text-4xl text-on-surface-variant/30 mb-2">manage_search</span>
            <p class="text-body-sm text-on-surface-variant">Belum ada riwayat aktivitas tercatat.</p>
        </div>
    @else
        <div class="divide-y divide-surface-variant">
            @foreach ($submission->auditLogs as $log)
                <div class="flex gap-4 px-6 py-4 hover:bg-surface-container/40 transition-colors group">
                    {{-- Icon --}}
                    <div class="flex-shrink-0 mt-0.5">
                        <div @class([
                            'w-8 h-8 rounded-lg flex items-center justify-center',
                            'bg-primary/10 text-primary' => in_array($log->action, ['submission_created', 'stage_updated', 'note_added']),
                            'bg-emerald-100 text-emerald-700' => $log->action === 'status_changed' && ($log->new_values['status'] ?? '') === 'completed',
                            'bg-amber-100 text-amber-700' => in_array($log->action, ['revision_requested']),
                            'bg-red-100 text-red-700' => in_array($log->action, ['rejection']),
                            'bg-surface-container text-on-surface-variant' => in_array($log->action, ['file_downloaded', 'result_uploaded', 'rejection_cancelled', 'revision_cancelled', 'discussion_escalated', 'admin_reply']),
                        ])>
                            <span class="material-symbols-outlined text-base" style="font-variation-settings:'FILL' 1;">{{ $log->actionIcon() }}</span>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-body-sm text-on-surface leading-snug">{{ $log->description }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-label-sm text-on-surface-variant">
                                {{ $log->user?->name ?? 'Sistem' }}
                            </span>
                            <span class="text-on-surface-variant/40 text-xs">•</span>
                            <time class="text-label-sm text-on-surface-variant" title="{{ $log->created_at->format('d M Y, H:i:s') }}">
                                {{ $log->created_at->diffForHumans() }}
                            </time>
                            @if ($log->ip_address)
                                <span class="text-on-surface-variant/40 text-xs">•</span>
                                <span class="text-label-sm text-on-surface-variant/50 font-mono">{{ $log->ip_address }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Action label badge --}}
                    <div class="flex-shrink-0 self-start">
                        <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant/50 uppercase tracking-wide">
                            {{ $log->actionLabel() }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>


@push('scripts')
<script>
function adminDiscussionChat(submissionId) {
    return {
        messages: [],
        replyText: '',
        isSending: false,
        isEscalated: false,

        init() {
            this.fetchMessages();

            if (window.Echo) {
                window.Echo.channel('admin.submissions')
                    .listen('NewDiscussionMessage', (event) => {
                        if (event.submission_id === submissionId) {
                            const exists = this.messages.some(m => m.id === event.id);
                            if (!exists) {
                                this.messages.push({
                                    id: event.id,
                                    sender_type: event.sender_type,
                                    sender_name: event.sender_name,
                                    message: event.message,
                                    is_escalated: event.is_escalated,
                                    created_at: event.created_at,
                                    time_ago: event.time_ago
                                });
                                if (event.is_escalated) {
                                    this.isEscalated = true;
                                }
                                this.scrollToBottom();
                            }
                        }
                    });
            }
        },

        async fetchMessages() {
            try {
                const res = await fetch(`{{ route('admin.submissions.messages.index', $submission) }}`);
                if (res.ok) {
                    const data = await res.json();
                    this.messages = data.messages || [];
                    this.isEscalated = data.is_escalated || false;
                    this.scrollToBottom();
                }
            } catch (err) {
                console.error('Gagal memuat pesan diskusi:', err);
            }
        },

        async sendReply() {
            const text = this.replyText.trim();
            if (!text || this.isSending) return;

            this.replyText = '';
            this.isSending = true;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            try {
                const res = await fetch(`{{ route('admin.submissions.messages.reply', $submission) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: text })
                });

                if (res.ok) {
                    const data = await res.json();
                    if (data.admin_message) {
                        const exists = this.messages.some(m => m.id === data.admin_message.id);
                        if (!exists) this.messages.push(data.admin_message);
                    }
                    this.scrollToBottom();
                } else {
                    const errData = await res.json().catch(() => ({}));
                    alert(errData.message || 'Gagal mengirim balasan admin. Silakan coba lagi.');
                }
            } catch (err) {
                console.error('Gagal mengirim balasan admin:', err);
                alert('Terjadi kendala jaringan saat mengirim balasan.');
            } finally {
                this.isSending = false;
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = document.getElementById('admin-chat-container');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        }
    };
}
window.adminDiscussionChat = adminDiscussionChat;

if (window.Echo) {
    window.Echo.channel('admin.submissions')
        .listen('SubmissionUpdated', (event) => {
            if (event.submission_id == {{ $submission->id }}) {
                const toast = document.getElementById('toast');
                if (toast) {
                    toast.textContent = 'Pengajuan #' + event.submission_id + ' diperbarui';
                    toast.classList.remove('hidden');
                    setTimeout(() => toast.classList.add('hidden'), 3000);
                }
            }
        });
}

@if ($errors->has('revision_reason'))
    // Auto-buka form revisi jika ada error
    document.addEventListener('DOMContentLoaded', () => {
        const revisionSection = document.querySelector('[x-data]');
        // Alpine handles this via x-init if needed
    });
@endif
</script>
@endpush

</x-admin-layout>
