<x-otorisator-layout>

@php
    $otorisatorPreviewUrl = route('otorisator.submissions.preview-file', [$submission, 'merged']);
    $isSigned = $mySignatureRecord && $mySignatureRecord->status === 'completed';
    $isDraft  = $mySignatureRecord && $mySignatureRecord->status === 'draft';
@endphp

{{-- Breadcrumb --}}
<div class="mb-6">
    <nav class="flex items-center gap-2 text-on-surface-variant text-sm mb-1.5">
        <a href="{{ route('otorisator.submissions.index') }}" class="hover:text-primary transition-colors">Pengajuan Dokumen</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-primary font-medium">Detail Dokumen</span>
    </nav>
    <h1 class="text-xl font-semibold text-on-surface">{{ $submission->no_ktn ?? $submission->document_type }}</h1>
</div>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700 font-medium">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">{{ $errors->first() }}</div>
@endif

{{-- Header Cards --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    {{-- Info Dokumen --}}
    <div class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant/30 rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4 pb-5 border-b border-surface-variant/80">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                    <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">article</span>
                </div>
                <div class="min-w-0">
                    <h2 class="text-md font-semibold text-on-surface truncate">{{ $submission->document_type }}</h2>
                    <p class="text-sm text-on-surface-variant mt-0.5">
                        Pengaju: <span class="font-semibold text-on-surface">{{ $submission->user->name }}</span>
                    </p>
                </div>
            </div>
            <span class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full border border-amber-200">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-1.5 animate-pulse"></span>
                Menunggu TTD
            </span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6 pt-5">
            <div>
                <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Tanggal Pengajuan</p>
                <p class="text-body-md text-on-surface">{{ $submission->created_at->format('d M Y') }} • {{ $submission->created_at->format('H:i') }}</p>
            </div>
            <div>
                <p class="text-label-md text-on-surface-variant uppercase mb-1.5">No KTN/Kuitansi</p>
                <p class="text-body-md text-on-surface font-mono">{{ $submission->no_ktn ?? '-' }}</p>
            </div>
            <div>
                <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Nominal</p>
                <p class="text-body-md text-on-surface font-semibold">{{ $submission->nominal ? 'Rp ' . number_format($submission->nominal, 0, ',', '.') : '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Preview Dokumen --}}
    <div class="lg:col-span-4">
        <a href="{{ $otorisatorPreviewUrl }}" target="_blank"
           class="group relative h-full min-h-[170px] rounded-2xl overflow-hidden border border-primary/20 bg-gradient-to-br from-slate-100 via-primary/5 to-emerald-100/60 p-4 shadow-sm hover:shadow-md transition-all duration-300 cursor-pointer flex flex-col justify-center items-center select-none block">
            <div class="absolute inset-3 rounded-xl bg-white/80 border border-slate-200/90 shadow-inner flex flex-col justify-between p-4 transform -rotate-1 group-hover:rotate-0 transition-transform duration-300">
                <div class="space-y-1.5 opacity-25">
                    <div class="h-1.5 bg-slate-400 rounded-full w-2/3"></div>
                    <div class="h-1 bg-slate-300 rounded-full w-full"></div>
                    <div class="h-1 bg-slate-300 rounded-full w-4/5"></div>
                </div>
                <div class="space-y-1 opacity-20">
                    <div class="h-1 bg-slate-300 rounded-full w-3/4"></div>
                    <div class="h-1 bg-slate-300 rounded-full w-1/2"></div>
                </div>
            </div>
            <div class="absolute top-4 right-5 z-10 text-primary/80 drop-shadow-xs">
                <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">push_pin</span>
            </div>
            <div class="relative z-10 flex flex-col items-center gap-2 bg-white/90 backdrop-blur-xs px-5 py-3.5 rounded-2xl shadow-sm border border-primary/20 group-hover:border-primary/40 group-hover:scale-105 transition-all">
                <div class="w-11 h-11 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">visibility</span>
                </div>
                <span class="text-xs font-bold text-primary tracking-wide uppercase">Preview Document</span>
            </div>
        </a>
    </div>
</div>

<div class="grid grid-cols-12 gap-gutter">

    {{-- Panel Kiri --}}
    <div class="col-span-12 lg:col-span-8 space-y-5">

        {{-- Progress Tahapan (read-only) --}}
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
                        $stagesMap = $submission->stages->keyBy('order');
                        $stg       = $stagesMap->get($stageOrder);
                        $isDone    = $stg && $stg->status === 'completed';
                        $isActive  = $stg && $stg->status === 'in_progress';
                        $label     = $stageLabels[$stageOrder];
                    @endphp
                    <div class="flex flex-col items-center flex-1">
                        <div class="flex items-center w-full">
                            @if ($stageOrder > 1)
                                <div class="flex-1 h-0.5 {{ $isDone ? 'bg-primary' : 'bg-outline-variant/40' }} transition-colors duration-300"></div>
                            @else
                                <div class="flex-1"></div>
                            @endif

                            {{-- Lingkaran (read-only) --}}
                            <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center
                                {{ $isDone ? 'bg-primary' : ($isActive ? 'bg-primary/10 border-2 border-primary' : 'bg-surface-container border-2 border-outline-variant/30 opacity-40') }}">
                                @if ($isDone)
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @elseif ($isActive)
                                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                                @endif
                            </div>

                            @if ($stageOrder < count(\App\Models\Submission::STAGES))
                                <div class="flex-1 h-0.5 {{ $isDone ? 'bg-primary' : 'bg-outline-variant/40' }} transition-colors duration-300"></div>
                            @else
                                <div class="flex-1"></div>
                            @endif
                        </div>
                        <div class="mt-2 text-center">
                            <span class="text-xs leading-tight font-medium {{ $isDone ? 'text-primary' : ($isActive ? 'text-primary' : 'text-on-surface-variant') }} block">{{ $label[0] }}</span>
                            @if ($label[1])
                                <span class="text-xs leading-tight {{ $isDone ? 'text-primary' : ($isActive ? 'text-primary' : 'text-on-surface-variant') }} block">{{ $label[1] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Status TTD Otorisator --}}
            <div class="mt-5 pt-5 border-t border-outline-variant/30 grid grid-cols-2 gap-4">
                <div class="rounded-xl p-3 {{ $kaurSignature ? 'bg-green-50 border border-green-200' : 'bg-surface-container border border-outline-variant/40' }}">
                    <p class="text-xs font-semibold {{ $kaurSignature ? 'text-green-700' : 'text-on-surface-variant' }} mb-1">
                        <span class="material-symbols-outlined text-sm align-middle mr-1" style="font-variation-settings: 'FILL' 1;">{{ $kaurSignature ? 'check_circle' : 'pending' }};</span>
                        KaUr Keuangan & SDM FIT
                    </p>
                    @if ($kaurSignature)
                        <img src="{{ route('otorisator.signatures.preview', $kaurSignature->signature_id) }}" class="h-8 object-contain mt-1" alt="TTD KaUr">
                        <p class="text-[10px] text-green-600 mt-1">{{ $kaurSignature->signed_at->format('d M Y H:i') }}</p>
                    @else
                        <p class="text-xs text-on-surface-variant">Belum menandatangani</p>
                    @endif
                </div>
                <div class="rounded-xl p-3 {{ $wadek2Signature ? 'bg-green-50 border border-green-200' : 'bg-surface-container border border-outline-variant/40' }}">
                    <p class="text-xs font-semibold {{ $wadek2Signature ? 'text-green-700' : 'text-on-surface-variant' }} mb-1">
                        <span class="material-symbols-outlined text-sm align-middle mr-1" style="font-variation-settings: 'FILL' 1;">{{ $wadek2Signature ? 'check_circle' : 'pending' }};</span>
                        Wakil Dekan II
                    </p>
                    @if ($wadek2Signature)
                        <img src="{{ route('otorisator.signatures.preview', $wadek2Signature->signature_id) }}" class="h-8 object-contain mt-1" alt="TTD Wadek">
                        <p class="text-[10px] text-green-600 mt-1">{{ $wadek2Signature->signed_at->format('d M Y H:i') }}</p>
                    @else
                        <p class="text-xs text-on-surface-variant">Belum menandatangani</p>
                    @endif
                </div>
            </div>
        </div>

        @if ($isMyTurn)
        {{-- Pengesahan Tanda Tangan --}}
        <div class="bg-surface-container-lowest border border-primary/20 rounded-xl p-6 shadow-sm" x-data="{ showConfirm: false }">
            <h2 class="text-title-md font-semibold text-on-surface mb-2 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">draw</span>
                Pengesahan Tanda Tangan
            </h2>
            <p class="text-sm text-on-surface-variant mb-5">Bubuhkan tanda tangan Anda pada dokumen ini, kemudian klik <strong>Selesai</strong> untuk menyelesaikan proses.</p>

            @if (!$isDraft && !$isSigned)
                {{-- Belum TTD: tampilkan tombol TTD --}}
                @if (auth()->user()->activeSignature)
                    <div class="flex items-center gap-4 mb-5 p-4 bg-primary/10 border border-primary/20 rounded-xl">
                        <div class="bg-white border border-slate-200 rounded-lg p-2 flex-shrink-0">
                            <img src="{{ route('otorisator.signatures.preview', auth()->user()->activeSignature) }}"
                                 class="h-12 object-contain" alt="TTD Aktif">
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-on-surface">{{ auth()->user()->activeSignature->name }}</p>
                            <p class="text-xs text-on-surface-variant">Tanda tangan yang akan digunakan</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('otorisator.submissions.sign', $submission) }}">
                        @csrf
                        <button type="submit" id="btn-sign"
                                class="flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary-container text-white font-semibold rounded-xl transition shadow-sm">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">draw</span>
                            Tanda Tangan Dokumen Ini
                        </button>
                    </form>
                @else
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                        <p class="text-sm text-amber-700 font-medium">&#9888; Anda belum memiliki tanda tangan aktif.</p>
                        <a href="{{ route('otorisator.dashboard') }}" class="text-sm text-primary hover:underline mt-1 block">&rarr; Upload atau buat tanda tangan di Dashboard</a>
                    </div>
                @endif

            @elseif ($isDraft)
                {{-- Sudah TTD (draft): tampilkan preview TTD + tombol Selesai + batalkan --}}
                <div class="p-4 bg-green-50 border border-green-200 rounded-xl mb-4 flex items-center gap-4">
                    <span class="material-symbols-outlined text-green-600 text-2xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <div>
                        <p class="text-sm font-semibold text-green-700">Tanda tangan telah dibubuhkan!</p>
                        <p class="text-xs text-green-600">Klik "Selesai" untuk menyelesaikan, atau "Batalkan TTD" untuk membatalkan.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    {{-- Tombol Selesai --}}
                    <button type="button" @click="showConfirm = true" id="btn-complete"
                            class="flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition shadow-sm">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">task_alt</span>
                        Selesai
                    </button>

                    {{-- Tombol Batalkan TTD --}}
                    <form method="POST" action="{{ route('otorisator.submissions.unsign', $submission) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" id="btn-unsign"
                                class="flex items-center gap-2 px-4 py-3 bg-surface-container hover:bg-red-50 text-on-surface-variant hover:text-red-600 border border-outline-variant hover:border-red-300 font-semibold rounded-xl transition">
                            <span class="material-symbols-outlined">close</span>
                            Batalkan TTD
                        </button>
                    </form>
                </div>

                {{-- Modal Konfirmasi Selesai --}}
                <div x-show="showConfirm" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100">
                    <div class="bg-surface rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="material-symbols-outlined text-green-600 text-3xl" style="font-variation-settings: 'FILL' 1;">task_alt</span>
                        </div>
                        <h3 class="text-lg font-bold text-on-surface mb-2">Anda Yakin Ingin Menyelesaikannya?</h3>
                        <p class="text-sm text-on-surface-variant mb-6">Tanda tangan akan disimpan secara permanen dan tidak dapat dibatalkan setelah ini.</p>
                        <div class="flex gap-3">
                            <button type="button" @click="showConfirm = false"
                                    class="flex-1 py-2.5 border border-outline-variant rounded-xl text-sm text-on-surface-variant hover:bg-surface-container transition">
                                Batal
                            </button>
                            <form method="POST" action="{{ route('otorisator.submissions.complete', $submission) }}" class="flex-1">
                                @csrf
                                <button type="submit" id="btn-confirm-complete"
                                        class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition">
                                    Ya, Selesai
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Kotak Revisi --}}
        <div class="bg-surface-container-lowest border border-amber-200/60 rounded-xl p-5 shadow-sm" x-data="{ open: false }">
            <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-amber-600 text-lg">refresh</span>
                <p class="text-body-md font-semibold text-on-surface">Minta Revisi</p>
            </div>
            <p class="text-body-sm text-on-surface-variant mb-1">Kirim catatan revisi kepada Admin untuk ditindaklanjuti.</p>
            <p class="text-xs text-amber-600 mb-4">⚠ Catatan akan dikirim ke Admin terlebih dahulu sebelum diteruskan ke pengaju.</p>
            <button type="button" @click="open = !open"
                    class="flex items-center gap-2 w-full px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-label-md rounded-lg transition">
                <span class="material-symbols-outlined text-base">edit_note</span>
                Minta Revisi
            </button>
            <form method="POST" action="{{ route('otorisator.submissions.request-revision', $submission) }}"
                  x-show="open" x-cloak class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-on-surface-variant mb-1.5">Catatan Revisi <span class="text-error">*</span></label>
                    <textarea name="otorisator_note" rows="4" required
                              placeholder="Jelaskan apa yang perlu diperbaiki..."
                              class="w-full text-xs border border-amber-300 rounded-lg px-3 py-2 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-100 resize-none bg-amber-50/50"></textarea>
                </div>
                <button type="submit" id="btn-submit-revision"
                        class="flex items-center gap-1.5 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition">
                    <span class="material-symbols-outlined text-sm">send</span>
                    Kirim Catatan Revisi
                </button>
            </form>
        </div>

        {{-- Kotak Tolak --}}
        <div class="bg-surface-container-lowest border border-error/20 rounded-xl p-5 shadow-sm" x-data="{ open: false }">
            <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-error text-lg" style="font-variation-settings: 'FILL' 1;">cancel</span>
                <p class="text-body-md font-semibold text-on-surface">Tolak Dokumen</p>
            </div>
            <p class="text-body-sm text-on-surface-variant mb-1">Tolak pengajuan ini dan berikan alasan kepada Admin.</p>
            <p class="text-xs text-red-500 mb-4">⚠ Penolakan akan dikirim ke Admin terlebih dahulu sebelum diteruskan ke pengaju.</p>
            <button type="button" @click="open = !open"
                    class="flex items-center gap-2 w-full px-4 py-2.5 bg-error hover:bg-error/90 text-white text-label-md rounded-lg transition">
                <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">cancel</span>
                Tolak Dokumen
            </button>
            <form method="POST" action="{{ route('otorisator.submissions.reject', $submission) }}"
                  x-show="open" x-cloak class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-label-md text-on-surface-variant mb-1.5">Alasan Penolakan <span class="text-error">*</span></label>
                    <textarea name="otorisator_note" rows="3" required
                              placeholder="Jelaskan alasan penolakan..."
                              class="w-full text-body-sm border border-error/30 rounded-lg px-3 py-2 focus:outline-none focus:border-error focus:ring-2 focus:ring-error/10 resize-none"></textarea>
                </div>
                <button type="submit" id="btn-confirm-reject"
                        class="flex items-center gap-1.5 px-4 py-2 bg-error text-white text-label-md rounded-lg hover:bg-error/90 transition">
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">cancel</span>
                    Konfirmasi Penolakan
                </button>
            </form>
        </div>
        @else
            {{-- Bukan giliran, atau sudah selesai --}}
            <div class="bg-green-50 border border-green-200 rounded-xl p-5 flex items-center gap-3">
                <span class="material-symbols-outlined text-green-600 text-2xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <div>
                    <p class="text-sm font-semibold text-green-700">
                        @if ($isSigned)
                            Anda sudah menandatangani dokumen ini.
                        @else
                            Menunggu giliran Anda atau proses sudah selesai.
                        @endif
                    </p>
                </div>
            </div>
        @endif

    </div>

    {{-- Panel Kanan --}}
    <div class="col-span-12 lg:col-span-4 space-y-4">
        {{-- Info Pengaju --}}
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            <h3 class="text-label-md text-on-surface-variant uppercase mb-4">Informasi Pengaju</h3>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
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
            <a href="{{ route('otorisator.agenda.view', $submission->agenda) }}"
               class="mt-4 flex items-center gap-1.5 text-body-sm text-primary hover:text-primary/80 transition-colors">
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                Lihat Detail Agenda
            </a>
        </div>
        @endif

        {{-- TTD Aktif --}}
        @if (auth()->user()->activeSignature)
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            <h3 class="text-label-md text-on-surface-variant uppercase mb-4">TTD Aktif Anda</h3>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex items-center justify-center min-h-[80px]">
                <img src="{{ route('otorisator.signatures.preview', auth()->user()->activeSignature) }}"
                     class="max-h-16 object-contain" alt="TTD Aktif">
            </div>
            <p class="text-xs font-medium text-on-surface mt-2">{{ auth()->user()->activeSignature->name }}</p>
            <a href="{{ route('otorisator.dashboard') }}" class="text-xs text-primary hover:underline">Ganti TTD →</a>
        </div>
        @endif
    </div>

</div>

</x-otorisator-layout>
