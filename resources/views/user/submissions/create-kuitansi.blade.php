{{-- resources/views/user/submissions/create-kuitansi.blade.php --}}
<x-user-layout>

{{-- Header Section --}}
@php $jenisPertanggungan = $jenisPertanggungan ?? 'Kuitansi'; @endphp
<header class="mb-6">
    @if (isset($agenda) && $agenda)
    <nav class="flex items-center gap-2 text-sm text-on-surface-variant mb-3">
        <a href="{{ route('user.agenda.show', $agenda) }}" class="hover:text-primary transition-colors truncate max-w-[180px]">{{ $agenda->nama_kegiatan }}</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <a href="{{ route('user.documents.select-type', ['agenda_id' => $agenda->id]) }}" class="hover:text-primary transition-colors">Pilih Jenis</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface font-medium">Pertanggungan {{ $jenisPertanggungan }}</span>
    </nav>
    @endif
    <h1 class="text-xl font-semibold text-on-surface">Upload Form Pertanggungan</h1>
    <div class="flex items-center gap-3 mb-1">
        <p class="text-sm text-on-surface-variant">Isi data dokumen Anda dan klik Kirim Pengajuan.</p>
    </div>

    @if (isset($agenda) && $agenda)
    <div class="mt-3 flex items-start gap-3 px-4 py-3 bg-primary/5 border border-primary/20 rounded-xl">
        <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" style="font-variation-settings: 'FILL' 1;">event_note</span>
        <div>
            <p class="text-sm font-semibold text-on-surface">Pertanggungan {{ $jenisPertanggungan }} untuk: {{ $agenda->nama_kegiatan }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">
                {{ $agenda->jenisKegiatanLabel() }} &bull;
                {{ $agenda->tanggal->translatedFormat('d F Y') }} &bull;
                {{ $agenda->lokasi }}
            </p>
        </div>
    </div>
    @endif
</header>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">

    {{-- Kiri: Form --}}
    <section class="lg:col-span-9">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant flex items-center gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-on-surface">Data Pengajuan</h2>
                    <p class="text-xs text-on-surface-variant">Isi data dokumen Anda dan klik Kirim Pengajuan</p>
                </div>
            </div>

            {{-- Flash Error --}}
            @if ($errors->any())
                <div class="mx-6 mt-4 px-4 py-3 bg-error/5 border border-error/20 rounded-lg text-sm text-error">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('user.documents.store') }}"
                enctype="multipart/form-data"
                class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6"
                @submit="prepareSigSubmit($event)"
                x-data="{
                    paymentMethod: '{{ old('payment_method', 'reimbursement') }}',
                    category: '{{ old('category', '') }}',

                    // Applicant signature state
                    isKuitansiType: {{ ($jenisPertanggungan ?? 'Kuitansi') === 'Kuitansi' ? 'true' : 'false' }},
                    sigTab: '{{ old('applicant_signature_type', 'upload') }}',
                    sigUploadPreview: null,
                    sigCanvasData: '',
                    sigIsDrawing: false,
                    sigHasDrawn: false,
                    sigLastX: 0,
                    sigLastY: 0,
                    sigCtx: null,
                    sigError: '',

                    init() {
                        this.$nextTick(() => {
                            const canvas = document.getElementById('applicantSignatureCanvas');
                            if (canvas) {
                                this.sigCtx = canvas.getContext('2d');
                                this.sigCtx.strokeStyle = '#1e1e2e';
                                this.sigCtx.lineWidth = 2;
                                this.sigCtx.lineCap = 'round';
                                this.sigCtx.lineJoin = 'round';
                            }
                        });
                    },
                    previewSigUpload(e) {
                        const file = e.target.files[0];
                        if (file) {
                            this.sigError = '';
                            const reader = new FileReader();
                            reader.onload = (ev) => { this.sigUploadPreview = ev.target.result; };
                            reader.readAsDataURL(file);
                        } else {
                            this.sigUploadPreview = null;
                        }
                    },
                    getSigPos(e, canvas) {
                        const rect = canvas.getBoundingClientRect();
                        const scaleX = canvas.width / rect.width;
                        const scaleY = canvas.height / rect.height;
                        return {
                            x: (e.clientX - rect.left) * scaleX,
                            y: (e.clientY - rect.top) * scaleY,
                        };
                    },
                    startSigDraw(e) {
                        this.sigIsDrawing = true;
                        this.sigHasDrawn = true;
                        this.sigError = '';
                        const canvas = document.getElementById('applicantSignatureCanvas');
                        const pos = this.getSigPos(e, canvas);
                        this.sigLastX = pos.x;
                        this.sigLastY = pos.y;
                    },
                    drawSig(e) {
                        if (!this.sigIsDrawing || !this.sigCtx) return;
                        const canvas = document.getElementById('applicantSignatureCanvas');
                        const pos = this.getSigPos(e, canvas);
                        this.sigCtx.beginPath();
                        this.sigCtx.moveTo(this.sigLastX, this.sigLastY);
                        this.sigCtx.lineTo(pos.x, pos.y);
                        this.sigCtx.stroke();
                        this.sigLastX = pos.x;
                        this.sigLastY = pos.y;
                    },
                    stopSigDraw() {
                        this.sigIsDrawing = false;
                    },
                    startSigDrawTouch(e) {
                        const touch = e.touches[0];
                        const canvas = document.getElementById('applicantSignatureCanvas');
                        const rect = canvas.getBoundingClientRect();
                        const scaleX = canvas.width / rect.width;
                        const scaleY = canvas.height / rect.height;
                        this.sigIsDrawing = true;
                        this.sigHasDrawn = true;
                        this.sigError = '';
                        this.sigLastX = (touch.clientX - rect.left) * scaleX;
                        this.sigLastY = (touch.clientY - rect.top) * scaleY;
                    },
                    drawSigTouch(e) {
                        if (!this.sigIsDrawing || !this.sigCtx) return;
                        const touch = e.touches[0];
                        const canvas = document.getElementById('applicantSignatureCanvas');
                        const rect = canvas.getBoundingClientRect();
                        const scaleX = canvas.width / rect.width;
                        const scaleY = canvas.height / rect.height;
                        const x = (touch.clientX - rect.left) * scaleX;
                        const y = (touch.clientY - rect.top) * scaleY;
                        this.sigCtx.beginPath();
                        this.sigCtx.moveTo(this.sigLastX, this.sigLastY);
                        this.sigCtx.lineTo(x, y);
                        this.sigCtx.stroke();
                        this.sigLastX = x;
                        this.sigLastY = y;
                    },
                    clearSigCanvas() {
                        if (!this.sigCtx) return;
                        const canvas = document.getElementById('applicantSignatureCanvas');
                        this.sigCtx.clearRect(0, 0, canvas.width, canvas.height);
                        this.sigCanvasData = '';
                        this.sigHasDrawn = false;
                    },
                    prepareSigSubmit(e) {
                        if (!this.isKuitansiType) return;

                        if (this.sigTab === 'upload') {
                            const fileInput = document.getElementById('applicant_signature_image');
                            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                                this.sigError = 'Harap pilih file gambar tanda tangan pengaju terlebih dahulu.';
                                e.preventDefault();
                                return;
                            }
                        } else if (this.sigTab === 'canvas') {
                            if (!this.sigHasDrawn) {
                                this.sigError = 'Harap tulis tanda tangan pengaju pada area kanvas terlebih dahulu.';
                                e.preventDefault();
                                return;
                            }
                            const canvas = document.getElementById('applicantSignatureCanvas');
                            this.sigCanvasData = canvas.toDataURL('image/png');
                        }
                    },

                    // Budget detail rows
                    rows: {{ json_encode(old('budget_details', [['deskripsi' => '', 'no_ktn' => '', 'harga' => '', 'jumlah' => '']]) ) }},
                    addRow() {
                        this.rows.push({ deskripsi: '', no_ktn: '', harga: '', jumlah: '' });
                    },
                    removeRow(index) {
                        if (this.rows.length > 1) {
                            this.rows.splice(index, 1);
                        } else {
                            this.rows[0] = { deskripsi: '', no_ktn: '', harga: '', jumlah: '' };
                        }
                    },
                    rowSubtotal(row) {
                        const h = parseFloat(String(row.harga).replace(/[^0-9.]/g, '')) || 0;
                        const j = parseInt(row.jumlah) || 0;
                        return h * j;
                    },
                    get grandTotal() {
                        return this.rows.reduce((sum, row) => sum + this.rowSubtotal(row), 0);
                    },
                    formatRp(val) {
                        if (!val && val !== 0) return '-';
                        return 'Rp ' + parseInt(val).toLocaleString('id-ID');
                    },

                    // Fixed file uploads
                    fixedFiles: {
                        kuitansi: null,
                        invoice: null,
                        daftar_hadir: null,
                        form_kebutuhan: null,
                    },
                    onFixedFileChange(key, event) {
                        const file = event.target.files[0];
                        this.fixedFiles[key] = file ? file.name : null;
                    },
                    clearFixed(key, inputId) {
                        this.fixedFiles[key] = null;
                        const el = document.getElementById(inputId);
                        if (el) el.value = '';
                    },

                    // Additional files
                    slots: [{ id: 0, fileName: null }],
                    nextId: 1,
                    addSlot() { this.slots.push({ id: this.nextId++, fileName: null }); },
                    removeSlot(index) {
                        if (this.slots.length === 1) {
                            this.slots[0].fileName = null;
                            const el = this.$refs['slot_' + this.slots[0].id];
                            if (el) el.value = '';
                        } else {
                            this.slots.splice(index, 1);
                        }
                    },
                    onSlotChange(index, event) {
                        const file = event.target.files[0];
                        if (!file) return;
                        this.slots[index].fileName = file.name;
                        if (index === this.slots.length - 1) this.addSlot();
                    },
                }"
            >
                @csrf
                <input type="hidden" name="submission_type" value="kuitansi">
                @if (isset($agenda) && $agenda)
                <input type="hidden" name="agenda_id" value="{{ $agenda->id }}">
                @endif

                {{-- Nama Dokumen --}}
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="document_type" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                        Nama Dokumen <span class="text-error">*</span>
                    </label>
                    <input
                        id="document_type"
                        name="document_type"
                        type="text"
                        value="{{ old('document_type') }}"
                        placeholder="Contoh: Pertanggungan Perjalanan Dinas"
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('document_type') border-error @enderror"
                        required
                        autofocus
                    >
                    @error('document_type')
                        <p class="text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 2: Kategori, Tanggal, Nominal --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Kategori --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="category" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Kategori <span class="text-error">*</span>
                        </label>
                        <select
                            id="category"
                            name="category"
                            x-model="category"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('category') border-error @enderror"
                            required
                        >
                            <option value="" disabled>-- Pilih Kategori --</option>
                            <option value="konsumsi">Konsumsi</option>
                            <option value="barang">Barang</option>
                        </select>
                        @error('category')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="tanggal_ktn" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Tanggal <span class="text-error">*</span>
                        </label>
                        <input
                            id="tanggal_ktn"
                            name="tanggal_ktn"
                            type="date"
                            value="{{ old('tanggal_ktn') }}"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('tanggal_ktn') border-error @enderror"
                            required
                        >
                        @error('tanggal_ktn')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nominal --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="nominal" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Nominal <span class="text-error">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant font-medium select-none">Rp</span>
                            <input
                                id="nominal"
                                name="nominal"
                                type="number"
                                min="0"
                                step="1"
                                :value="grandTotal || '{{ old('nominal') }}'"
                                placeholder="0"
                                class="w-full pl-10 pr-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('nominal') border-error @enderror"
                                required
                            >
                        </div>
                        @error('nominal')
                            <p class="text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Row 3: Sistem Pembayaran, Bank, No Rekening --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- Sistem Pembayaran --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="payment_method" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Sistem Pembayaran <span class="text-error">*</span>
                        </label>
                        <select
                            id="payment_method"
                            name="payment_method"
                            x-model="paymentMethod"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            required
                        >
                            <option value="reimbursement">Reimbursement</option>
                            <option value="direct_payment">Direct Payment</option>
                        </select>
                    </div>

                    {{-- Bank --}}
                    <div class="flex flex-col gap-1.5">
                        <label
                            for="bank_name"
                            class="text-xs font-semibold uppercase tracking-wide transition-colors"
                            :class="paymentMethod === 'direct_payment' ? 'text-on-surface-variant/40' : 'text-on-surface-variant'"
                        >Bank</label>
                        <input
                            id="bank_name"
                            name="bank_name"
                            type="text"
                            value="{{ old('bank_name') }}"
                            placeholder="BCA, Mandiri, BNI, BRI..."
                            :disabled="paymentMethod === 'direct_payment'"
                            :class="paymentMethod === 'direct_payment'
                                ? 'bg-surface-container text-on-surface-variant/40 border-outline-variant/50 cursor-not-allowed'
                                : 'bg-surface text-on-surface border-outline-variant focus:ring-2 focus:ring-primary/20 focus:border-primary'"
                            class="w-full px-4 py-3 rounded-lg border text-sm outline-none transition-all"
                        >
                    </div>

                    {{-- No Rekening --}}
                    <div class="flex flex-col gap-1.5">
                        <label
                            for="account_number"
                            class="text-xs font-semibold uppercase tracking-wide transition-colors"
                            :class="paymentMethod === 'direct_payment' ? 'text-on-surface-variant/40' : 'text-on-surface-variant'"
                        >No Rekening</label>
                        <input
                            id="account_number"
                            name="account_number"
                            type="text"
                            inputmode="numeric"
                            value="{{ old('account_number') }}"
                            placeholder="1234567890"
                            :disabled="paymentMethod === 'direct_payment'"
                            :class="paymentMethod === 'direct_payment'
                                ? 'bg-surface-container text-on-surface-variant/40 border-outline-variant/50 cursor-not-allowed'
                                : 'bg-surface text-on-surface border-outline-variant focus:ring-2 focus:ring-primary/20 focus:border-primary'"
                            class="w-full px-4 py-3 rounded-lg border text-sm outline-none transition-all"
                        >
                    </div>

                </div>

                {{-- Detail Anggaran --}}
                <div class="md:col-span-2 mt-2">
                    <div class="mb-2">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Detail Anggaran
                        </label>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-outline-variant">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-outline-variant">
                                    <th class="px-3 py-2.5 text-left text-[11px] font-semibold text-on-surface-variant uppercase tracking-wide w-full">Deskripsi</th>
                                    <th x-show="category === 'konsumsi'" class="px-3 py-2.5 text-left text-[11px] font-semibold text-on-surface-variant uppercase tracking-wide whitespace-nowrap min-w-[150px]">No KTN</th>
                                    <th class="px-3 py-2.5 text-right text-[11px] font-semibold text-on-surface-variant uppercase tracking-wide whitespace-nowrap min-w-[130px]">Harga (Rp)</th>
                                    <th class="px-3 py-2.5 text-right text-[11px] font-semibold text-on-surface-variant uppercase tracking-wide min-w-[90px]">Jumlah</th>
                                    <th class="px-3 py-2.5 text-right text-[11px] font-semibold text-on-surface-variant uppercase tracking-wide min-w-[140px]">Subtotal (Rp)</th>
                                    <th class="px-3 py-2.5 w-8"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/40">
                                <template x-for="(row, index) in rows" :key="index">
                                    <tr class="group hover:bg-surface-container/30 transition-colors">
                                        <td class="px-3 py-2">
                                            <input
                                                type="text"
                                                :name="'budget_details[' + index + '][deskripsi]'"
                                                x-model="row.deskripsi"
                                                placeholder="Nama item / keterangan..."
                                                class="w-full px-2 py-1.5 text-sm bg-transparent border-b border-transparent focus:border-primary outline-none transition-colors text-on-surface placeholder-on-surface-variant/30"
                                            >
                                        </td>
                                        <td x-show="category === 'konsumsi'" class="px-3 py-2">
                                            <input
                                                type="text"
                                                :name="'budget_details[' + index + '][no_ktn]'"
                                                x-model="row.no_ktn"
                                                placeholder="Opsional..."
                                                class="w-full px-2 py-1.5 text-sm bg-transparent border-b border-transparent focus:border-primary outline-none transition-colors text-on-surface placeholder-on-surface-variant/30"
                                            >
                                        </td>
                                        <td class="px-3 py-2">
                                            <input
                                                type="number"
                                                min="0"
                                                step="500"
                                                :name="'budget_details[' + index + '][harga]'"
                                                x-model="row.harga"
                                                placeholder="0"
                                                class="w-full px-2 py-1.5 text-sm bg-transparent border-b border-transparent focus:border-primary outline-none transition-colors text-on-surface text-right placeholder-on-surface-variant/30"
                                            >
                                        </td>
                                        <td class="px-3 py-2">
                                            <input
                                                type="number"
                                                min="0"
                                                step="1"
                                                :name="'budget_details[' + index + '][jumlah]'"
                                                x-model="row.jumlah"
                                                placeholder="1"
                                                class="w-full px-2 py-1.5 text-sm bg-transparent border-b border-transparent focus:border-primary outline-none transition-colors text-on-surface text-right placeholder-on-surface-variant/30"
                                            >
                                        </td>
                                        <td class="px-3 py-2 text-right">
                                            <span
                                                class="text-sm font-semibold text-on-surface"
                                                x-text="rowSubtotal(row) > 0 ? formatRp(rowSubtotal(row)) : '-'"
                                            ></span>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <button
                                                type="button"
                                                @click="removeRow(index)"
                                                class="w-6 h-6 flex items-center justify-center rounded text-on-surface-variant/30 hover:text-error hover:bg-error/10 transition-all opacity-0 group-hover:opacity-100"
                                                title="Hapus baris"
                                            >
                                                <span class="material-symbols-outlined text-sm">close</span>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-outline-variant bg-surface-container-low">
                                    <td :colspan="category === 'konsumsi' ? 4 : 3" class="px-3 py-3 text-right text-xs font-bold text-on-surface-variant uppercase tracking-wide">
                                        Total Anggaran
                                    </td>
                                    <td class="px-3 py-3 text-right">
                                        <span class="text-base font-semibold text-primary" x-text="formatRp(grandTotal)"></span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="mt-3 flex justify-start">
                        <button
                            type="button"
                            @click="addRow()"
                            class="flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-primary border border-primary/30 bg-primary/5 hover:bg-primary/10 rounded-lg transition-all"
                        >
                            <span class="material-symbols-outlined text-[14px]">add</span>
                            Tambah Baris
                        </button>
                    </div>
                </div>

                {{-- Upload File --}}
                <div class="md:col-span-2 flex flex-col gap-3 mt-2">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Upload File
                        </label>
                        <p class="text-[10px] text-on-surface-variant/50">PDF, DOCX, XLSX, JPG, PNG · maks. 10 MB/file</p>
                    </div>

                    {{-- Hint jika belum pilih kategori --}}
                    <template x-if="category === ''">
                    <div x-transition class="py-6 text-center rounded-xl border border-dashed border-outline-variant/60">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant/20 block mb-2">upload_file</span>
                        <p class="text-sm text-on-surface-variant/50">Pilih kategori terlebih dahulu untuk melihat file yang perlu diunggah.</p>
                    </div>
                    </template>

                    {{-- Konsumsi: Kuitansi, Invoice, Daftar Hadir --}}
                    <template x-if="category === 'konsumsi'">
                    <div x-transition class="grid grid-cols-1 md:grid-cols-3 gap-3">

                        {{-- Kuitansi --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Kuitansi</span>
                            <label
                                for="file_kuitansi"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.kuitansi ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="fixedFiles.kuitansi ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.kuitansi">upload_file</span>
                                    <span x-show="fixedFiles.kuitansi">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-sm font-medium truncate" :class="fixedFiles.kuitansi ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="fixedFiles.kuitansi || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.kuitansi" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button type="button" x-show="fixedFiles.kuitansi" @click.stop.prevent="clearFixed('kuitansi', 'file_kuitansi')" x-transition class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10" title="Hapus file ini">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input id="file_kuitansi" name="file_kuitansi" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="sr-only" @change="onFixedFileChange('kuitansi', $event)">
                            </label>
                        </div>

                        {{-- Invoice --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Invoice</span>
                            <label
                                for="file_invoice"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.invoice ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="fixedFiles.invoice ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.invoice">upload_file</span>
                                    <span x-show="fixedFiles.invoice">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-sm font-medium truncate" :class="fixedFiles.invoice ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="fixedFiles.invoice || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.invoice" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button type="button" x-show="fixedFiles.invoice" @click.stop.prevent="clearFixed('invoice', 'file_invoice')" x-transition class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10" title="Hapus file ini">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input id="file_invoice" name="file_invoice" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="sr-only" @change="onFixedFileChange('invoice', $event)">
                            </label>
                        </div>

                        {{-- Daftar Hadir --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Daftar Hadir</span>
                            <label
                                for="file_daftar_hadir"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.daftar_hadir ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="fixedFiles.daftar_hadir ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.daftar_hadir">upload_file</span>
                                    <span x-show="fixedFiles.daftar_hadir">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-sm font-medium truncate" :class="fixedFiles.daftar_hadir ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="fixedFiles.daftar_hadir || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.daftar_hadir" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button type="button" x-show="fixedFiles.daftar_hadir" @click.stop.prevent="clearFixed('daftar_hadir', 'file_daftar_hadir')" x-transition class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10" title="Hapus file ini">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input id="file_daftar_hadir" name="file_daftar_hadir" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="sr-only" @change="onFixedFileChange('daftar_hadir', $event)">
                            </label>
                        </div>

                    </div>
                    </template>

                    {{-- Barang: Kuitansi, Invoice, Form Kebutuhan Barang/Jasa --}}
                    <template x-if="category === 'barang'">
                    <div x-transition class="grid grid-cols-1 md:grid-cols-3 gap-3">

                        {{-- Kuitansi --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Kuitansi</span>
                            <label
                                for="file_kuitansi_barang"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.kuitansi ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="fixedFiles.kuitansi ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.kuitansi">upload_file</span>
                                    <span x-show="fixedFiles.kuitansi">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-sm font-medium truncate" :class="fixedFiles.kuitansi ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="fixedFiles.kuitansi || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.kuitansi" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button type="button" x-show="fixedFiles.kuitansi" @click.stop.prevent="clearFixed('kuitansi', 'file_kuitansi_barang')" x-transition class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10" title="Hapus file ini">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input id="file_kuitansi_barang" name="file_kuitansi" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="sr-only" @change="onFixedFileChange('kuitansi', $event)">
                            </label>
                        </div>

                        {{-- Invoice --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Invoice</span>
                            <label
                                for="file_invoice_barang"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.invoice ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="fixedFiles.invoice ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.invoice">upload_file</span>
                                    <span x-show="fixedFiles.invoice">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-sm font-medium truncate" :class="fixedFiles.invoice ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="fixedFiles.invoice || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.invoice" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button type="button" x-show="fixedFiles.invoice" @click.stop.prevent="clearFixed('invoice', 'file_invoice_barang')" x-transition class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10" title="Hapus file ini">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input id="file_invoice_barang" name="file_invoice" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="sr-only" @change="onFixedFileChange('invoice', $event)">
                            </label>
                        </div>

                        {{-- Form Kebutuhan Barang/Jasa --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Form Kebutuhan Barang/Jasa</span>
                            <label
                                for="file_form_kebutuhan"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.form_kebutuhan ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="fixedFiles.form_kebutuhan ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.form_kebutuhan">upload_file</span>
                                    <span x-show="fixedFiles.form_kebutuhan">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-sm font-medium truncate" :class="fixedFiles.form_kebutuhan ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="fixedFiles.form_kebutuhan || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.form_kebutuhan" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button type="button" x-show="fixedFiles.form_kebutuhan" @click.stop.prevent="clearFixed('form_kebutuhan', 'file_form_kebutuhan')" x-transition class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10" title="Hapus file ini">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input id="file_form_kebutuhan" name="file_form_kebutuhan" type="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" class="sr-only" @change="onFixedFileChange('form_kebutuhan', $event)">
                            </label>
                        </div>

                    </div>
                    </template>
                </div>

                {{-- File Tambahan — tampil jika kategori sudah dipilih --}}
                <div class="md:col-span-2 flex flex-col gap-2 mt-2" x-show="category !== ''" x-cloak>
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">File Tambahan</span>
                        <span class="text-[10px] text-on-surface-variant/40">Opsional · bisa lebih dari satu</span>
                    </div>
                    <div class="space-y-2">

                        {{-- Item read-only: Dokumentasi Agenda (pre-filled, dikirim server-side) --}}
                        @if (isset($agenda) && $agenda && !empty($agenda->dokumentasi_files))
                            @foreach ($agenda->dokumentasi_files as $dok)
                            <div class="w-full">
                                <div class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-primary/50 bg-primary/4">
                                    <span class="material-symbols-outlined text-xl flex-shrink-0 text-primary">description</span>
                                    <div class="min-w-0 flex-1 pr-2 text-left">
                                        <p class="text-sm font-semibold text-primary truncate">
                                            {{ $dok['original_name'] ?? basename($dok['path'] ?? '') }}
                                            <span class="font-normal text-primary/70">(Dokumentasi Agenda)</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif

                        {{-- Slot upload tambahan dari user --}}
                        <template x-for="(slot, index) in slots" :key="slot.id">
                            <div
                                class="w-full group"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                            >
                                <label
                                    :for="'slot_' + slot.id"
                                    class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border transition-all cursor-pointer relative"
                                    :class="slot.fileName ? 'border-primary/50 bg-primary/4 hover:bg-primary/6' : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                                >
                                    <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors" :class="slot.fileName ? 'text-primary' : 'text-on-surface-variant/50'">
                                        <span x-show="!slot.fileName">attach_file</span>
                                        <span x-show="slot.fileName">description</span>
                                    </span>
                                    <div class="min-w-0 flex-1 pr-2 text-left">
                                        <p class="text-sm font-medium truncate" :class="slot.fileName ? 'text-primary font-semibold' : 'text-on-surface-variant/70'" x-text="slot.fileName || 'Pilih file pendukung...'"></p>
                                        <p x-show="!slot.fileName" class="text-xs text-on-surface-variant/40 mt-0.5">Klik untuk memilih file</p>
                                    </div>
                                    <input
                                        :id="'slot_' + slot.id"
                                        :x-ref="'slot_' + slot.id"
                                        name="files[]"
                                        type="file"
                                        accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                        class="sr-only"
                                        @change="onSlotChange(index, $event)"
                                    >
                                    <button
                                        type="button"
                                        @click.stop.prevent="removeSlot(index)"
                                        x-show="slot.fileName || slots.length > 1"
                                        x-transition
                                        class="w-7 h-7 flex-shrink-0 flex items-center justify-center rounded-lg text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    >
                                        <span class="material-symbols-outlined text-base">close</span>
                                    </button>
                                </label>
                            </div>
                        </template>
                    </div>
                </div>

                @if ($jenisPertanggungan === 'Kuitansi')
                {{-- Tanda Tangan Pengaju --}}
                <div class="md:col-span-2 flex flex-col gap-3 mt-2">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Tanda Tangan Pengaju <span class="text-error">*</span>
                        </label>
                        <p class="text-[10px] text-on-surface-variant/50">Akan ditampilkan pada bagian &ldquo;Yang Membuat&rdquo; di Formulir Pertanggungan Kuitansi</p>
                    </div>

                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
                        {{-- Tab Switcher --}}
                        <div class="flex gap-2 mb-4">
                            <button type="button" @click="sigTab = 'upload'; sigError = ''"
                                    :class="sigTab === 'upload' ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-low'"
                                    class="flex-1 py-2 text-xs font-semibold rounded-lg transition flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">upload</span>
                                Upload Gambar
                            </button>
                            <button type="button" @click="sigTab = 'canvas'; sigError = ''"
                                    :class="sigTab === 'canvas' ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-low'"
                                    class="flex-1 py-2 text-xs font-semibold rounded-lg transition flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">stylus</span>
                                Tulis Langsung
                            </button>
                        </div>

                        <input type="hidden" name="applicant_signature_type" x-bind:value="sigTab">

                        {{-- Tab Upload --}}
                        <div x-show="sigTab === 'upload'" x-cloak>
                            <label for="applicant_signature_image" class="block text-xs font-medium text-on-surface-variant mb-1.5">
                                File Gambar TTD <span class="text-error">*</span>
                            </label>
                            <input id="applicant_signature_image"
                                   type="file"
                                   name="applicant_signature_image"
                                   accept="image/png,image/jpeg,image/jpg,image/gif,image/webp"
                                   @change="previewSigUpload($event)"
                                   class="w-full text-xs border border-outline-variant rounded-lg px-3 py-2 bg-surface file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                            <div x-show="sigUploadPreview" x-cloak class="mt-3 bg-slate-50 border border-slate-200 rounded-xl p-3 flex items-center justify-center min-h-[80px]">
                                <img :src="sigUploadPreview" alt="Preview TTD Pengaju" class="max-h-20 object-contain">
                            </div>
                        </div>

                        {{-- Tab Canvas --}}
                        <div x-show="sigTab === 'canvas'" x-cloak>
                            <input type="hidden" name="applicant_signature_canvas" x-model="sigCanvasData">
                            <label class="block text-xs font-medium text-on-surface-variant mb-1.5">
                                Tulis Tanda Tangan Anda <span class="text-error">*</span>
                            </label>
                            <div class="relative border-2 border-dashed border-primary/30 rounded-xl overflow-hidden bg-white">
                                <canvas id="applicantSignatureCanvas" width="480" height="140"
                                        class="w-full h-[140px] cursor-crosshair touch-none"
                                        @mousedown="startSigDraw($event)"
                                        @mousemove="drawSig($event)"
                                        @mouseup="stopSigDraw"
                                        @mouseleave="stopSigDraw"
                                        @touchstart.prevent="startSigDrawTouch($event)"
                                        @touchmove.prevent="drawSigTouch($event)"
                                        @touchend="stopSigDraw">
                                </canvas>
                                <p class="absolute bottom-1.5 right-2.5 text-[10px] text-slate-300 select-none pointer-events-none">Tanda di sini</p>
                            </div>
                            <div class="flex gap-2 mt-2">
                                <button type="button" @click="clearSigCanvas()"
                                        class="px-3 py-1.5 text-xs text-on-surface-variant border border-outline-variant rounded-lg hover:bg-surface-container-low transition flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">delete_sweep</span>
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <p x-show="sigError" x-cloak x-text="sigError" class="mt-2 text-xs text-error font-medium"></p>
                    </div>
                </div>
                @endif

                {{-- Submit --}}
                <div class="md:col-span-2 flex justify-end mt-4">
                    <button
                        type="submit"
                        class="flex items-center gap-2 bg-primary hover:bg-primary/90 text-on-primary px-8 py-3 rounded-lg text-sm font-semibold transition-colors shadow-sm"
                    >
                        <span class="material-symbols-outlined text-base">send</span>
                        Kirim Pengajuan
                    </button>
                </div>

            </form>
        </div>
    </section>

    {{-- Kanan: Info Panel --}}
    <aside class="lg:col-span-3 flex flex-col gap-4">

        {{-- Petunjuk --}}
        <div class="bg-surface-container-lowest border border-primary/20 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-primary text-lg">info</span>
                <h3 class="text-sm font-semibold text-primary">Panduan Pengisian</h3>
            </div>
            <ul class="space-y-2 text-xs text-on-surface-variant">
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Isi <strong>Nama Dokumen</strong> sesuai nama pertanggungan</span>
                </li>
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Pilih <strong>Kategori</strong> (Konsumsi/Barang) — jenis file upload akan menyesuaikan secara otomatis</span>
                </li>
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Pastikan <strong>No Rekening</strong> sesuai jika melakukan pergantian dana <strong>(Reimbursement)</strong></span>
                </li>
            </ul>
        </div>

        <div class="bg-surface-container-lowest border border-primary/20 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-primary text-lg">info</span>
                <h3 class="text-sm font-semibold text-primary">Petunjuk Pengisian File</h3>
            </div>

            <p class="text-[13px] font-semibold text-on-surface mb-1">Formulir Pertanggunan</p>
            <ul class="space-y-2 text-xs text-on-surface-variant">
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Melampirkan <strong>Formulir Pertanggungan Kuitansi</strong> yang berisi ttd oleh <strong>Staf Keuangan Unit</strong> (pembuat daftar) dan <strong>Atasan</strong></span>
                </li>
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Melampirkan <strong>Formulir Kebutuhan Barang/Jasa</strong> untuk pembelian barang/pemakaian Jasa</span>
                </li>
            </ul>

            <p class="text-[13px] font-semibold text-on-surface mb-1 mt-2">Kuitansi</p>
            <ul class="space-y-2 text-xs text-on-surface-variant">
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Kuitansi <strong>Dilampiri</strong> struk/nota/bon pembayaran, dibubuhi stempel toko/perusahaan, TTD dan nama Jelas Penjual</span>
                </li>
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Kuitansi Bermaterai untuk Nominal Transaksi >= <strong>Rp.5.000.000</strong></span>
                </li>
            </ul>

            <p class="text-[13px] font-semibold text-on-surface mb-1 mt-2">File Pendukung Lainnya</p>
            <ul class="space-y-2 text-xs text-on-surface-variant">
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Melampirkan file <strong>Dasar Pertanggungan</strong> (Nota Dinas, Undangan, Daftar Hadir, Dokumentasi, Surat-surat yang berkaitan dengan Acara)</span>
                </li>
            </ul>
        </div>

        {{-- Format file yang didukung --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
            <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-on-surface-variant text-lg">folder_open</span>
                <h3 class="text-sm font-semibold text-on-surface">Format yang Didukung</h3>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach (['PDF', 'DOCX', 'XLSX', 'JPG', 'PNG'] as $format)
                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-surface-container text-on-surface-variant border border-outline-variant/50">
                        {{ $format }}
                    </span>
                @endforeach
            </div>
            <p class="text-[11px] text-on-surface-variant/60 mt-2">Ukuran maks. 10 MB per file</p>
        </div>

    </aside>

</div>

</x-user-layout>
