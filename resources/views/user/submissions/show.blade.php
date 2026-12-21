<x-user-layout>

{{-- ===== Page Header ===== --}}
<div class="mb-6 flex justify-between items-end">
    <div>
        <nav class="flex items-center gap-2 text-on-surface-variant text-body-sm mb-1.5">
            <a href="{{ route('user.documents.index') }}" class="hover:text-primary transition-colors">Documents</a>
            <span class="material-symbols-outlined text-base">chevron_right</span>
            <span class="text-primary font-medium">Document Details</span>
        </nav>
        <h1 class="text-title-lg font-semibold text-on-surface">{{ $submission->no_ktn ?? $submission->document_type }}</h1>
    </div>
</div>

@if (session('success'))
    <div class="mb-6 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-body-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 px-4 py-3 bg-error/5 border border-error/20 rounded-lg text-body-sm text-error">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $existingFormulir = null;
    $existingKuitansi = null;
    $existingInvoice = null;
    $existingAdditional = [];

    if (!empty($submission->attachment_files)) {
        foreach ($submission->attachment_files as $att) {
            $type = $att['type'] ?? 'additional';
            if ($type === 'formulir' && !$existingFormulir) {
                $existingFormulir = $att;
            } elseif ($type === 'kuitansi' && !$existingKuitansi) {
                $existingKuitansi = $att;
            } elseif ($type === 'invoice' && !$existingInvoice) {
                $existingInvoice = $att;
            } else {
                $existingAdditional[] = $att;
            }
        }
    }
@endphp

@if ($submission->status === 'revision')
{{-- ===== Collapsible Edit Form ===== --}}
<div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-sm mb-6 overflow-hidden"
     x-data="{
         open: {{ $errors->any() ? 'true' : 'false' }},
         paymentMethod: '{{ old('payment_method', $submission->payment_method ?? 'reimbursement') }}',
         fixedFiles: {
             formulir: '{{ $existingFormulir['original_name'] ?? ($existingFormulir['label'] ?? '') }}',
             kuitansi: '{{ $existingKuitansi['original_name'] ?? ($existingKuitansi['label'] ?? '') }}',
             invoice: '{{ $existingInvoice['original_name'] ?? ($existingInvoice['label'] ?? '') }}',
         },
         deletedFixed: {
             formulir: false,
             kuitansi: false,
             invoice: false,
         },
         onFixedFileChange(key, event) {
             const file = event.target.files[0];
             if (file) {
                 this.fixedFiles[key] = file.name;
                 this.deletedFixed[key] = false;
             }
         },
         clearFixed(key, inputId) {
             this.fixedFiles[key] = '';
             this.deletedFixed[key] = true;
             const el = document.getElementById(inputId);
             if (el) el.value = '';
         },
         slots: [{ id: 0, fileName: null }],
         nextId: 1,
         addSlot() { this.slots.push({ id: this.nextId++, fileName: null }); },
         removeSlot(index) {
             if (this.slots.length === 1) {
                 this.slots[0].fileName = null;
                 if (this.$refs['edit_file_' + this.slots[0].id]) {
                     this.$refs['edit_file_' + this.slots[0].id].value = '';
                 }
             } else {
                 this.slots.splice(index, 1);
             }
         },
         onFileChange(index, event) {
             const file = event.target.files[0];
             if (!file) return;
             this.slots[index].fileName = file.name;
             if (index === this.slots.length - 1) { this.addSlot(); }
         }
     }">

    {{-- Toggle Header --}}
    <button type="button" @click="open = !open"
            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-surface-container-low/50 transition-colors">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-primary/8 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-base text-primary">edit</span>
            </div>
            <div>
                <p class="text-body-md font-semibold text-on-surface">Edit Dokumen</p>
                <p class="text-body-sm text-on-surface-variant">Ubah nama, nomor, tanggal, nominal, atau ganti file lampiran</p>
            </div>
        </div>
        <span class="material-symbols-outlined text-on-surface-variant transition-transform duration-200"
              :class="open ? 'rotate-180' : ''">expand_more</span>
    </button>

    {{-- Edit Form (collapsible) --}}
    <div x-show="open" x-collapse x-cloak>
        <div class="border-t border-outline-variant/30">
            <form method="POST" action="{{ route('user.documents.update', $submission) }}"
                  enctype="multipart/form-data"
                  class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                @method('PUT')

                {{-- Hidden input deletion flags --}}
                <input type="hidden" name="delete_types[]" value="formulir" :disabled="!deletedFixed.formulir">
                <input type="hidden" name="delete_types[]" value="kuitansi" :disabled="!deletedFixed.kuitansi">
                <input type="hidden" name="delete_types[]" value="invoice" :disabled="!deletedFixed.invoice">

                {{-- Nama Dokumen --}}
                <div class="md:col-span-2 flex flex-col gap-2">
                    <label for="edit_document_type" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                        Nama Dokumen <span class="text-error">*</span>
                    </label>
                    <input
                        id="edit_document_type"
                        name="document_type"
                        type="text"
                        value="{{ old('document_type', $submission->document_type) }}"
                        placeholder="Contoh: Pertanggungan Perjalanan Dinas"
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('document_type') border-error @enderror"
                        required
                    >
                </div>

                {{-- Row: No KTN, Tanggal, Nominal --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- No KTN --}}
                    <div class="flex flex-col gap-2">
                        <label for="edit_no_ktn" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            No KTN / Kuitansi <span class="text-error">*</span>
                        </label>
                        <input
                            id="edit_no_ktn"
                            name="no_ktn"
                            type="text"
                            value="{{ old('no_ktn', $submission->no_ktn) }}"
                            placeholder="#KTN-00000"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('no_ktn') border-error @enderror"
                            required
                        >
                    </div>

                    {{-- Tanggal --}}
                    <div class="flex flex-col gap-2">
                        <label for="edit_tanggal_ktn" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Tanggal Pertanggunan <span class="text-error">*</span>
                        </label>
                        <input
                            id="edit_tanggal_ktn"
                            name="tanggal_ktn"
                            type="date"
                            value="{{ old('tanggal_ktn', $submission->tanggal_ktn?->format('Y-m-d')) }}"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('tanggal_ktn') border-error @enderror"
                            required
                        >
                    </div>

                    {{-- Nominal --}}
                    <div class="flex flex-col gap-2">
                        <label for="edit_nominal" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Nominal <span class="text-error">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant font-medium select-none">Rp</span>
                            <input
                                id="edit_nominal"
                                name="nominal"
                                type="number"
                                min="0"
                                step="1000"
                                value="{{ old('nominal', $submission->nominal) }}"
                                placeholder="0"
                                class="w-full pl-10 pr-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('nominal') border-error @enderror"
                                required
                            >
                        </div>
                    </div>
                </div>

                {{-- Row: Sistem Pembayaran, Bank, No Rekening --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- Sistem Pembayaran --}}
                    <div class="flex flex-col gap-2">
                        <label for="edit_payment_method" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Sistem Pembayaran <span class="text-error">*</span>
                        </label>
                        <select
                            id="edit_payment_method"
                            name="payment_method"
                            x-model="paymentMethod"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('payment_method') border-error @enderror"
                            required
                        >
                            <option value="reimbursement">Reimbursement</option>
                            <option value="direct_payment">Direct Payment</option>
                        </select>
                        @error('payment_method')
                            <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Bank --}}
                    <div class="flex flex-col gap-2">
                        <label for="edit_bank_name"
                               class="text-xs font-semibold uppercase tracking-wide transition-colors"
                               :class="paymentMethod === 'direct_payment' ? 'text-on-surface-variant/40' : 'text-on-surface-variant'">
                            Bank
                        </label>
                        <input
                            id="edit_bank_name"
                            name="bank_name"
                            type="text"
                            value="{{ old('bank_name', $submission->bank_name) }}"
                            placeholder="BCA, Mandiri, BNI"
                            :disabled="paymentMethod === 'direct_payment'"
                            :class="paymentMethod === 'direct_payment'
                                ? 'bg-surface-container text-on-surface-variant/40 border-outline-variant/50 placeholder-on-surface-variant/20 cursor-not-allowed'
                                : 'bg-surface text-on-surface border-outline-variant placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary'"
                            class="w-full px-4 py-3 rounded-lg border text-sm outline-none transition-all @error('bank_name') border-error @enderror"
                        >
                        @error('bank_name')
                            <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- No Rekening --}}
                    <div class="flex flex-col gap-2">
                        <label for="edit_account_number"
                               class="text-xs font-semibold uppercase tracking-wide transition-colors"
                               :class="paymentMethod === 'direct_payment' ? 'text-on-surface-variant/40' : 'text-on-surface-variant'">
                            No Rekening
                        </label>
                        <input
                            id="edit_account_number"
                            name="account_number"
                            type="number"
                            min="0"
                            value="{{ old('account_number', $submission->account_number) }}"
                            placeholder="1234567890"
                            :disabled="paymentMethod === 'direct_payment'"
                            :class="paymentMethod === 'direct_payment'
                                ? 'bg-surface-container text-on-surface-variant/40 border-outline-variant/50 placeholder-on-surface-variant/20 cursor-not-allowed'
                                : 'bg-surface text-on-surface border-outline-variant placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary'"
                            class="w-full px-4 py-3 rounded-lg border text-sm outline-none transition-all @error('account_number') border-error @enderror"
                        >
                        @error('account_number')
                            <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Upload File (Ganti Lampiran): 3 Kotak 1 Baris + File Tambahan --}}
                <div class="md:col-span-2 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                                File Lampiran
                            </label>
                        </div>
                        <p class="text-[10px] text-on-surface-variant/50">PDF, DOCX, XLSX, JPG, PNG · maks. 10 MB/file</p>
                    </div>

                    {{-- Info panduan edit file --}}
                    <div class="flex items-start gap-2 px-3 py-2.5 bg-blue-50 border border-blue-200 rounded-lg">
                        <span class="material-symbols-outlined text-blue-600 text-base flex-shrink-0 mt-0.5">info</span>
                        <p class="text-xs text-blue-800">
                            Nama berkas saat ini telah ditampilkan di dalam kotak upload. Pilih berkas baru pada kotak yang ingin diubah tanpa mempengaruhi berkas lainnya.
                        </p>
                    </div>

                    {{-- 3 Kotak Upload File Wajib/Utama (Formulir, Kuitansi, Invoice) --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                        {{-- Formulir Pertanggungan --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Formulir Pertanggungan</span>
                            <label
                                for="edit_file_formulir"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.formulir
                                    ? 'border-primary/50 bg-primary/4 hover:bg-primary/6'
                                    : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors"
                                      :class="fixedFiles.formulir ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.formulir">upload_file</span>
                                    <span x-show="fixedFiles.formulir">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-xs font-medium truncate"
                                       :class="fixedFiles.formulir ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                       x-text="fixedFiles.formulir || 'Pilih file'"></p>
                                    <p x-show="!fixedFiles.formulir" class="text-[10px] text-on-surface-variant/40">Klik untuk unggah</p>
                                    <p x-show="fixedFiles.formulir" class="text-[10px] text-emerald-700/80">File terlampir</p>
                                </div>
                                <button
                                    type="button"
                                    x-show="fixedFiles.formulir"
                                    @click.stop.prevent="clearFixed('formulir', 'edit_file_formulir')"
                                    x-transition
                                    class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    title="Hapus / Kosongkan file ini"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input
                                    id="edit_file_formulir"
                                    name="file_formulir"
                                    type="file"
                                    accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                    class="sr-only"
                                    @change="onFixedFileChange('formulir', $event)"
                                >
                            </label>
                        </div>

                        {{-- Kuitansi --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Kuitansi</span>
                            <label
                                for="edit_file_kuitansi"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.kuitansi
                                    ? 'border-primary/50 bg-primary/4 hover:bg-primary/6'
                                    : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors"
                                      :class="fixedFiles.kuitansi ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.kuitansi">upload_file</span>
                                    <span x-show="fixedFiles.kuitansi">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-xs font-medium truncate"
                                       :class="fixedFiles.kuitansi ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                       x-text="fixedFiles.kuitansi || 'Pilih file'"></p>
                                    <p x-show="!fixedFiles.kuitansi" class="text-[10px] text-on-surface-variant/40">Klik untuk unggah</p>
                                    <p x-show="fixedFiles.kuitansi" class="text-[10px] text-emerald-700/80">File terlampir</p>
                                </div>
                                <button
                                    type="button"
                                    x-show="fixedFiles.kuitansi"
                                    @click.stop.prevent="clearFixed('kuitansi', 'edit_file_kuitansi')"
                                    x-transition
                                    class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    title="Hapus / Kosongkan file ini"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input
                                    id="edit_file_kuitansi"
                                    name="file_kuitansi"
                                    type="file"
                                    accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                    class="sr-only"
                                    @change="onFixedFileChange('kuitansi', $event)"
                                >
                            </label>
                        </div>

                        {{-- Invoice --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Invoice</span>
                            <label
                                for="edit_file_invoice"
                                class="w-full flex items-center gap-3 px-3.5 py-3 rounded-lg border transition-all cursor-pointer relative"
                                :class="fixedFiles.invoice
                                    ? 'border-primary/50 bg-primary/4 hover:bg-primary/6'
                                    : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                            >
                                <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors"
                                      :class="fixedFiles.invoice ? 'text-primary' : 'text-on-surface-variant/50'">
                                    <span x-show="!fixedFiles.invoice">upload_file</span>
                                    <span x-show="fixedFiles.invoice">description</span>
                                </span>
                                <div class="min-w-0 flex-1 text-left pr-1">
                                    <p class="text-xs font-medium truncate"
                                       :class="fixedFiles.invoice ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                       x-text="fixedFiles.invoice || 'Pilih file'"></p>
                                    <p x-show="!fixedFiles.invoice" class="text-[10px] text-on-surface-variant/40">Klik untuk unggah</p>
                                    <p x-show="fixedFiles.invoice" class="text-[10px] text-emerald-700/80">File terlampir</p>
                                </div>
                                <button
                                    type="button"
                                    x-show="fixedFiles.invoice"
                                    @click.stop.prevent="clearFixed('invoice', 'edit_file_invoice')"
                                    x-transition
                                    class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    title="Hapus / Kosongkan file ini"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input
                                    id="edit_file_invoice"
                                    name="file_invoice"
                                    type="file"
                                    accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                    class="sr-only"
                                    @change="onFixedFileChange('invoice', $event)"
                                >
                            </label>
                        </div>

                    </div>

                    {{-- Daftar File Tambahan Saat Ini (jika ada) --}}
                    @if (!empty($existingAdditional))
                        <div class="flex flex-col gap-1.5 mt-1 pt-3 border-t border-surface-variant/60">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">File Tambahan Terlampir Saat Ini:</span>
                            <div class="space-y-2">
                                @foreach ($existingAdditional as $addIdx => $addFile)
                                    <div x-data="{ removed: false }" x-show="!removed" class="flex items-center justify-between px-3.5 py-2.5 bg-surface-container rounded-lg border border-outline-variant/40 text-xs">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="material-symbols-outlined text-base text-primary">description</span>
                                            <span class="truncate font-medium text-on-surface">{{ $addFile['original_name'] ?? $addFile['label'] }}</span>
                                            @if (!empty($addFile['size']))
                                                <span class="text-[10px] text-on-surface-variant/50">({{ round($addFile['size'] / 1024, 1) }} KB)</span>
                                            @endif
                                        </div>
                                        <input type="checkbox" name="delete_attachment_paths[]" value="{{ $addFile['path'] }}" :checked="removed" class="hidden">
                                        <button type="button" @click="removed = true" class="w-6 h-6 rounded-md flex items-center justify-center text-on-surface-variant/60 hover:text-error hover:bg-error/10 transition-colors" title="Hapus file tambahan ini">
                                            <span class="material-symbols-outlined text-sm">close</span>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- File Tambahan Baru (dinamis) --}}
                    <div class="mt-2 flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Tambah File Tambahan Baru</span>
                            <p class="text-[10px] text-on-surface-variant/50">Opsional · bisa lebih dari satu</p>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(slot, index) in slots" :key="slot.id">
                                <div class="w-full group"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 -translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0">

                                    <label
                                        :for="'edit_file_' + slot.id"
                                        class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border transition-all cursor-pointer relative"
                                        :class="slot.fileName
                                            ? 'border-primary/50 bg-primary/4 hover:bg-primary/6'
                                            : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                                    >
                                        <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors"
                                              :class="slot.fileName ? 'text-primary' : 'text-on-surface-variant/50'">
                                            <span x-show="!slot.fileName">attach_file</span>
                                            <span x-show="slot.fileName">description</span>
                                        </span>

                                        <div class="min-w-0 flex-1 pr-2 text-left">
                                            <p class="text-sm font-medium truncate"
                                               :class="slot.fileName ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                               x-text="slot.fileName || 'Pilih file tambahan baru'"></p>
                                            <p x-show="!slot.fileName" class="text-xs text-on-surface-variant/40 mt-0.5">
                                                Klik untuk memilih file
                                            </p>
                                        </div>

                                        <input
                                            :id="'edit_file_' + slot.id"
                                            :x-ref="'edit_file_' + slot.id"
                                            name="files[]"
                                            type="file"
                                            accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                            class="sr-only"
                                            @change="onFileChange(index, $event)"
                                        >

                                        <button
                                            type="button"
                                            @click.stop.prevent="removeSlot(index)"
                                            x-show="slot.fileName || slots.length > 1"
                                            x-transition
                                            class="w-7 h-7 flex-shrink-0 flex items-center justify-center rounded-lg text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                            title="Hapus file ini"
                                        >
                                            <span class="material-symbols-outlined text-base">close</span>
                                        </button>
                                    </label>
                                </div>
                            </template>
                        </div>
                    </div>

                    @error('files')
                        <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                    @enderror
                    @error('files.*')
                        <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="md:col-span-2 flex items-center justify-end gap-3">
                    <button type="button" @click="open = false"
                            class="px-5 py-2.5 rounded-lg border border-outline-variant text-sm font-medium text-on-surface-variant hover:bg-surface-container-low transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex items-center gap-2 bg-primary hover:bg-primary/90 text-on-primary px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-base">save</span>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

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
    $mergedPreviewUrl = route('user.submissions.preview-file', [$submission, 'merged']);
@endphp

{{-- ===== Document Header & Preview Card Section ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">

    {{-- Kartu Kiri: Informasi Dokumen --}}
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
                            Pengaju: <span class="font-semibold text-on-surface">{{ auth()->user()->name }}</span>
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-5">
                <div>
                    <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Tanggal Pengajuan</p>
                    <p class="text-body-md text-on-surface">{{ $submission->created_at->format('d M Y') }} • {{ $submission->created_at->format('H:i') }}</p>
                </div>
                <div>
                    <p class="text-label-md text-on-surface-variant uppercase mb-1.5">Jenis Pertanggungan</p>
                    <p class="text-body-md text-on-surface">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</p>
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
        <a href="{{ $mergedPreviewUrl }}"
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

{{-- ===== Status Notification + Progress ===== --}}
<div class="grid grid-cols-12 gap-gutter">

    <div class="col-span-12 lg:col-span-8 space-y-5">

        {{-- Pemberitahuan Revisi --}}
        @if ($submission->isRevision())
        <div class="bg-amber-50 border border-amber-300 rounded-xl p-6 flex items-start gap-4">
            <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white">refresh</span>
            </div>
            <div class="flex-1">
                <p class="text-body-md font-semibold text-amber-800">Dokumen Anda Sedang Direvisi</p>
                <p class="text-body-sm text-amber-700 mt-1">
                    Ada kesalahan pada dokumen Anda, Silahkan lakukan revisi sesuai intruksi Admin
                </p>
                @if ($submission->revision_reason)
                <div class="mt-3 px-4 py-3 bg-amber-100 border border-amber-200 rounded-lg">
                    <p class="text-label-md text-amber-800 uppercase mb-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">info</span>
                        Catatan Admin
                    </p>
                    <p class="text-body-sm text-amber-900 leading-relaxed">{{ $submission->revision_reason }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Pemberitahuan Ditolak --}}
        @if ($submission->isRejected())
        <div class="bg-error/5 border border-error/20 rounded-xl p-6 flex items-start gap-4">
            <div class="w-10 h-10 bg-error rounded-lg flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white" style="font-variation-settings:'FILL' 1;">cancel</span>
            </div>
            <div class="flex-1">
                <p class="text-body-md font-semibold text-error">Pengajuan Ditolak</p>
                <p class="text-body-sm text-on-surface-variant mt-1">Pengajuan dokumen Anda telah ditolak oleh admin.</p>
                @if ($submission->rejection_reason)
                <div class="mt-3 px-4 py-3 bg-error/5 border border-error/20 rounded-lg">
                    <p class="text-label-md text-error uppercase mb-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">info</span>
                        Alasan Penolakan
                    </p>
                    <p class="text-body-sm text-on-surface leading-relaxed">{{ $submission->rejection_reason }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Progress Tahapan (tampil jika diproses, selesai, atau sedang revisi) --}}
        @if ($submission->isApproved() || $submission->isRevision())
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 shadow-sm">
            <h2 class="text-title-md font-semibold text-on-surface mb-5">Progress Tahapan</h2>
            <div class="space-y-0">
                @foreach (\App\Models\Submission::STAGES as $num => $stageName)
                    @php
                        $stage   = $submission->stages->firstWhere('order', $num);
                        $isDone  = $stage && $stage->status === 'completed';
                        $isLast  = $num === count(\App\Models\Submission::STAGES);
                    @endphp
                    <div class="flex gap-4 {{ !$isLast ? 'pb-6' : '' }}">
                        {{-- Ikon + Garis --}}
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 z-10
                                    {{ $isDone ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                @if ($isDone)
                                    <span class="material-symbols-outlined text-base" style="font-variation-settings:'FILL' 1, 'wght' 600;">check</span>
                                @else
                                    <span class="text-xs font-bold text-on-surface-variant">{{ $num }}</span>
                                @endif
                            </div>
                            @if (!$isLast)
                                <div class="w-px flex-1 mt-1 {{ $isDone ? 'bg-primary/40' : 'bg-outline-variant/30' }}"></div>
                            @endif
                        </div>

                        {{-- Konten --}}
                        <div class="flex-1 {{ !$isLast ? 'pb-2' : '' }}">
                            <div class="flex items-center gap-2 mb-1">
                                <p class="text-body-md font-semibold {{ $isDone ? 'text-primary' : 'text-on-surface-variant' }}">
                                    {{ $stageName }}
                                </p>
                                @if ($isDone)
                                    <span class="text-label-md bg-primary-container/10 text-primary px-2 py-0.5 rounded-full border border-primary/20">Selesai</span>
                                @endif
                            </div>

                            @if ($stage && $stage->completed_at && $isDone)
                                <p class="text-body-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-sm align-middle">schedule</span>
                                    {{ $stage->completed_at->format('d M Y, H:i') }}
                                </p>
                            @elseif (!$isDone)
                                <p class="text-body-sm text-on-surface-variant/50 italic">Menunggu tahapan sebelumnya selesai</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Jika masih in_review, tampilkan info menunggu --}}
        @if (!$submission->isApproved() && !$submission->isRejected() && !$submission->isRevision())
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 shadow-sm flex items-start gap-4">
            <div class="w-10 h-10 bg-secondary-container/30 rounded-lg flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-secondary">pending_actions</span>
            </div>
            <div>
                <p class="text-body-md font-semibold text-on-surface">Menunggu Konfirmasi Admin</p>
            </div>
        </div>
        @endif

        {{-- Asisten AI & Kanal Diskusi Dokumen --}}
        <div x-data="discussionChat({{ $submission->id }})" class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-sm overflow-hidden">
            {{-- Header Chat --}}
            <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between bg-surface-container-lowest">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-title-sm font-semibold text-on-surface">Asisten AI & Diskusi Dokumen</h2>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-0.5">Tanyakan seputar dokumen, pengajuan, atau panduan pertanggunan.</p>
                    </div>
                </div>

                <template x-if="isEscalated">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        Terhubung ke Admin
                    </span>
                </template>
            </div>

            {{-- Body Percakapan --}}
            <div class="p-6 bg-surface/30 min-h-[260px] max-h-[420px] overflow-y-auto space-y-4" id="chat-messages-container">
                {{-- Welcome Message from AI --}}
                <div class="flex gap-3 items-start">
                    <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary flex-shrink-0 text-xs font-bold">
                        <span class="material-symbols-outlined text-base">smart_toy</span>
                    </div>
                    <div class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl rounded-tl-none p-4 max-w-[85%] text-body-sm text-on-surface shadow-xs space-y-2">
                        <p class="font-semibold text-primary text-xs flex items-center gap-1">
                            <span>Asisten AI FinDoc</span>
                        </p>
                        <p class="text-xs leading-relaxed text-on-surface">
                            Halo <strong>{{ auth()->user()->name }}</strong>! Ada yang ingin ditanyakan seputar berkas <strong>{{ $submission->document_type }}</strong> ini? Anda bisa menanyakan ketentuan materai, kelengkapan berkas, atau alasan revisi.
                        </p>
                    </div>
                </div>

                {{-- Message List (Alpine) --}}
                <template x-for="msg in messages" :key="msg.id">
                    <div :class="msg.sender_type === 'user' ? 'flex justify-end gap-3' : 'flex items-start gap-3'">
                        {{-- Avatar for AI / Admin --}}
                        <template x-if="msg.sender_type !== 'user'">
                            <div :class="msg.sender_type === 'ai' ? 'bg-primary/10 text-primary' : 'bg-emerald-100 text-emerald-700'"
                                 class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold">
                                <span class="material-symbols-outlined text-base" x-text="msg.sender_type === 'ai' ? 'smart_toy' : 'support_agent'"></span>
                            </div>
                        </template>

                        {{-- Bubble --}}
                        <div :class="msg.sender_type === 'user'
                                ? 'bg-primary text-on-primary rounded-2xl rounded-tr-none'
                                : (msg.sender_type === 'admin'
                                    ? 'bg-emerald-50 border border-emerald-200 text-on-surface rounded-2xl rounded-tl-none'
                                    : 'bg-surface-container-lowest border border-outline-variant/40 text-on-surface rounded-2xl rounded-tl-none')"
                             class="p-4 max-w-[85%] text-body-sm shadow-xs space-y-1.5">
                            <div class="flex items-center justify-between gap-4 text-[10px]"
                                 :class="msg.sender_type === 'user' ? 'text-primary-container/80' : 'text-on-surface-variant'">
                                <span class="font-semibold" x-text="msg.sender_name"></span>
                                <span x-text="msg.time_ago"></span>
                            </div>
                            <div class="text-xs leading-relaxed whitespace-pre-line" x-text="msg.message"></div>
                        </div>
                    </div>
                </template>

                {{-- Typing Indicator --}}
                <div x-show="isTyping" class="flex items-center gap-2 text-on-surface-variant text-xs italic pl-11">
                    <span class="inline-block w-2 h-2 rounded-full bg-primary animate-bounce"></span>
                    <span class="inline-block w-2 h-2 rounded-full bg-primary animate-bounce [animation-delay:0.2s]"></span>
                    <span class="inline-block w-2 h-2 rounded-full bg-primary animate-bounce [animation-delay:0.4s]"></span>
                    <span>Asisten AI sedang menyusun jawaban...</span>
                </div>
            </div>

            {{-- Chat Input Form & Escalate Action --}}
            <div class="p-4 border-t border-surface-variant bg-surface-container-lowest">
                <form @submit.prevent="sendMessage()" class="flex gap-2 items-center">
                    <input type="text"
                           x-model="inputMessage"
                           :disabled="isTyping"
                           placeholder="Ketik pertanyaan atau kendala seputar dokumen..."
                           class="flex-1 bg-surface border border-outline-variant rounded-xl px-4 py-2.5 text-xs text-on-surface placeholder:text-on-surface-variant/50 focus:border-primary focus:ring-1 focus:ring-primary disabled:opacity-50">
                    <button type="submit"
                            :disabled="!inputMessage.trim() || isTyping"
                            class="px-4 py-2.5 bg-primary hover:bg-primary/90 text-on-primary rounded-xl font-medium text-xs flex items-center gap-1.5 transition disabled:opacity-40 disabled:cursor-not-allowed">
                        <span class="material-symbols-outlined text-base">send</span>
                        <span>Kirim</span>
                    </button>
                </form>

                {{-- Escalate Button Footer --}}
                <div class="mt-3 pt-2.5 border-t border-outline-variant/20 flex items-center justify-between text-[11px] text-on-surface-variant">
                    <span>Jawaban AI belum membantu?</span>
                    <button type="button"
                            @click="escalateToAdmin()"
                            :disabled="isEscalated || isEscalating"
                            class="inline-flex items-center gap-1 font-semibold text-amber-700 hover:text-amber-800 hover:underline disabled:opacity-50 disabled:no-underline">
                        <span class="material-symbols-outlined text-sm">contact_support</span>
                        <span x-text="isEscalated ? 'Sudah Diteruskan ke Admin' : 'Teruskan ke Admin Fakultas'"></span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- Panel Kanan: Info Ringkas --}}
    <div class="col-span-12 lg:col-span-4 space-y-4">

        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            @if ($submission->agenda)
                {{-- Informasi dari Agenda --}}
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
                    @if ($submission->agenda->deskripsi)
                    <div>
                        <p class="text-[11px] text-on-surface-variant mb-0.5">Deskripsi</p>
                        <p class="text-body-sm text-on-surface whitespace-pre-line">{{ $submission->agenda->deskripsi }}</p>
                    </div>
                    @endif
                    <div class="h-px bg-outline-variant/30"></div>
                    <div>
                        <p class="text-[11px] text-on-surface-variant mb-0.5">Tanggal Dibuat</p>
                        <p class="text-body-sm text-on-surface">{{ $submission->agenda->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="pt-1">
                        <a href="{{ route('user.agenda.show', $submission->agenda) }}"
                           class="inline-flex items-center gap-1 text-[11px] text-primary hover:underline font-medium">
                            <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                            Lihat Detail Agenda
                        </a>
                    </div>
                </div>
            @else
                {{-- Informasi Pengajuan Biasa --}}
                <h3 class="text-label-md text-on-surface-variant uppercase mb-4">Informasi Pengajuan</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-body-sm text-on-surface-variant">ID Pengajuan</span>
                        <span class="text-body-sm font-mono text-on-surface">#{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-body-sm text-on-surface-variant">Jenis Pertanggungan</span>
                        <span class="text-body-sm text-on-surface">{{ \App\Models\Submission::SUBMISSION_TYPES[$submission->submission_type] ?? ($submission->submission_type ?: '-') }}</span>
                    </div>
                    <div class="h-px bg-outline-variant/30"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-body-sm text-on-surface-variant">Tanggal</span>
                        <span class="text-body-sm text-on-surface">{{ $submission->tanggal_ktn ? $submission->tanggal_ktn->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-body-sm text-on-surface-variant">Nominal</span>
                        <span class="text-body-sm font-semibold text-primary">
                            {{ $submission->nominal ? 'Rp ' . number_format($submission->nominal, 0, ',', '.') : '-' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-body-sm text-on-surface-variant">Diupload</span>
                        <span class="text-body-sm text-on-surface">{{ $submission->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            @endif
        </div>

        {{-- Lampiran File --}}
        @if (!empty($submission->attachment_files) && count($submission->attachment_files) > 0)
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 shadow-sm">
            <h3 class="text-label-md text-on-surface-variant uppercase mb-4">File Lampiran</h3>
            <div class="space-y-2">
                @foreach ($submission->attachment_files as $index => $attachment)
                    @php
                        $ext = strtolower(pathinfo($attachment['original_name'] ?? $attachment['path'], PATHINFO_EXTENSION));
                        $iconMap = [
                            'pdf'  => ['picture_as_pdf', 'text-red-500', 'bg-red-50'],
                            'docx' => ['description', 'text-blue-600', 'bg-blue-50'],
                            'doc'  => ['description', 'text-blue-600', 'bg-blue-50'],
                            'xlsx' => ['table_chart', 'text-emerald-600', 'bg-emerald-50'],
                            'xls'  => ['table_chart', 'text-emerald-600', 'bg-emerald-50'],
                            'jpg'  => ['image', 'text-purple-500', 'bg-purple-50'],
                            'jpeg' => ['image', 'text-purple-500', 'bg-purple-50'],
                            'png'  => ['image', 'text-purple-500', 'bg-purple-50'],
                        ];
                        [$icon, $iconColor, $iconBg] = $iconMap[$ext] ?? ['attach_file', 'text-on-surface-variant', 'bg-surface-container'];
                        $fileSize = isset($attachment['size']) ? (function ($bytes) {
                            if ($bytes < 1024) return $bytes . ' B';
                            if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
                            return round($bytes / 1048576, 1) . ' MB';
                        })($attachment['size']) : null;
                        $downloadUrl = route('user.submissions.download-file', [$submission, 'attachment:'.$index]);
                    @endphp
                    <a href="{{ $downloadUrl }}"
                       target="_blank"
                       download="{{ $attachment['original_name'] ?? basename($attachment['path']) }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg border border-outline-variant/30 hover:border-primary/30 hover:bg-primary/4 transition-all">
                        <div class="w-8 h-8 rounded-lg {{ $iconBg }} flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-base {{ $iconColor }}"
                                  style="font-variation-settings:'FILL' 1;">{{ $icon }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-body-sm font-medium text-on-surface truncate group-hover:text-primary transition-colors">
                                {{ $attachment['original_name'] ?? basename($attachment['path']) }}
                            </p>
                            @if ($fileSize)
                                <p class="text-[10px] text-on-surface-variant mt-0.5">{{ $fileSize }}</p>
                            @endif
                        </div>
                        <span class="material-symbols-outlined text-base text-on-surface-variant/40 group-hover:text-primary transition-colors flex-shrink-0">download</span>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
function discussionChat(submissionId) {
    return {
        messages: [],
        inputMessage: '',
        isTyping: false,
        isEscalated: false,
        isEscalating: false,

        init() {
            this.fetchMessages();

            if (window.Echo) {
                window.Echo.private('submissions.{{ auth()->id() }}')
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
                const res = await fetch(`{{ route('user.submissions.messages.index', $submission) }}`);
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

        sendQuick(promptText) {
            this.inputMessage = promptText;
            this.sendMessage();
        },

        async sendMessage() {
            const text = this.inputMessage.trim();
            if (!text || this.isTyping) return;

            this.inputMessage = '';
            this.isTyping = true;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            try {
                const res = await fetch(`{{ route('user.submissions.messages.store', $submission) }}`, {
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
                    if (data.user_message) {
                        const existsUser = this.messages.some(m => m.id === data.user_message.id);
                        if (!existsUser) this.messages.push(data.user_message);
                    }
                    if (data.ai_message) {
                        const existsAi = this.messages.some(m => m.id === data.ai_message.id);
                        if (!existsAi) this.messages.push(data.ai_message);
                    }
                    this.isEscalated = data.is_escalated || false;
                    this.scrollToBottom();
                } else {
                    const errData = await res.json().catch(() => ({}));
                    alert(errData.message || 'Gagal mengirim pertanyaan. Silakan coba lagi.');
                }
            } catch (err) {
                console.error('Gagal mengirim pesan:', err);
                alert('Terjadi kendala jaringan saat mengirim pesan.');
            } finally {
                this.isTyping = false;
            }
        },

        async escalateToAdmin() {
            if (this.isEscalated || this.isEscalating) return;
            if (!confirm('Apakah Anda yakin ingin meneruskan percakapan ini ke Admin Fakultas untuk mendapatkan klarifikasi langsung?')) return;

            this.isEscalating = true;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            try {
                const res = await fetch(`{{ route('user.submissions.messages.escalate', $submission) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                if (res.ok) {
                    const data = await res.json();
                    this.isEscalated = true;
                    if (data.escalated_message) {
                        this.messages.push(data.escalated_message);
                    }
                    this.scrollToBottom();
                }
            } catch (err) {
                console.error('Gagal eskalasi:', err);
            } finally {
                this.isEscalating = false;
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = document.getElementById('chat-messages-container');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        }
    };
}
window.discussionChat = discussionChat;

if (window.Echo) {
    window.Echo.private('submissions.{{ auth()->id() }}')
        .listen('SubmissionUpdated', (event) => {
            if (event.submission_id == {{ $submission->id }}) {
                window.location.reload();
            }
        });
}
</script>
@endpush

</x-user-layout>

