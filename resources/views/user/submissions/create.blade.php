{{-- resources/views/user/submissions/create.blade.php --}}
<x-user-layout>

{{-- Header Section --}}
<header class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface">Upload Form Pertanggungan</h1>
    <div class="flex items-center gap-3 mb-1">
        <p class="text-sm text-on-surface-variant">Isi data dokumen Anda dan klik Kirim Pengajuan.</p>
    </div>
</header>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">

    {{-- Kiri: Form Pengajuan --}}
    <section class="lg:col-span-9">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant">
                <h2 class="text-sm font-semibold text-on-surface">Data Pengajuan</h2>
                <p class="text-sm text-on-surface-variant mt-0.5">Isi data dokumen Anda dan klik Kirim Pengajuan</p>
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

            @if (session('success'))
                <div class="mx-6 mt-4 px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('user.documents.store') }}" enctype="multipart/form-data" class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6"
                  x-data="{
                      paymentMethod: '{{ old('payment_method', 'reimbursement') }}',
                      fixedFiles: {
                          formulir: null,
                          kuitansi: null,
                          invoice: null,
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
                      slots: [{ id: 0, fileName: null }],
                      nextId: 1,
                      addSlot() {
                          this.slots.push({ id: this.nextId++, fileName: null });
                      },
                      removeSlot(index) {
                          if (this.slots.length === 1) {
                              this.slots[0].fileName = null;
                              this.$refs['file_' + this.slots[0].id].value = '';
                          } else {
                              this.slots.splice(index, 1);
                          }
                      },
                      onFileChange(index, event) {
                          const file = event.target.files[0];
                          if (!file) return;
                          this.slots[index].fileName = file.name;
                          if (index === this.slots.length - 1) {
                              this.addSlot();
                          }
                      },
                      formatSize(bytes) {
                          if (!bytes) return '';
                          if (bytes < 1024) return bytes + ' B';
                          if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                          return (bytes / 1048576).toFixed(1) + ' MB';
                      }
                  }">
                @csrf

                {{-- Nama Dokumen --}}
                <div class="md:col-span-2 flex flex-col gap-2">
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
                </div>

                {{-- Row: No KTN, Tanggal, Nominal --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- No KTN / Kuitansi --}}
                    <div class="flex flex-col gap-2">
                        <label for="no_ktn" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            No KTN / Kuitansi <span class="text-error">*</span>
                        </label>
                        <input
                            id="no_ktn"
                            name="no_ktn"
                            type="text"
                            value="{{ old('no_ktn') }}"
                            placeholder="#KTN-00000"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface placeholder-on-surface-variant/40 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('no_ktn') border-error @enderror"
                            required
                        >
                    </div>

                    {{-- Tanggal --}}
                    <div class="flex flex-col gap-2">
                        <label for="tanggal_ktn" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Tanggal Pertanggunan <span class="text-error">*</span>
                        </label>
                        <input
                            id="tanggal_ktn"
                            name="tanggal_ktn"
                            type="date"
                            value="{{ old('tanggal_ktn') }}"
                            class="w-full px-4 py-3 rounded-lg border border-outline-variant bg-surface text-sm text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('tanggal_ktn') border-error @enderror"
                            required
                        >
                    </div>

                    {{-- Nominal --}}
                    <div class="flex flex-col gap-2">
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
                                step="1000"
                                value="{{ old('nominal') }}"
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
                        <label for="payment_method" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Sistem Pembayaran <span class="text-error">*</span>
                        </label>
                        <select
                            id="payment_method"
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
                        <label for="bank_name"
                               class="text-xs font-semibold uppercase tracking-wide transition-colors"
                               :class="paymentMethod === 'direct_payment' ? 'text-on-surface-variant/40' : 'text-on-surface-variant'">
                            Bank
                        </label>
                        <input
                            id="bank_name"
                            name="bank_name"
                            type="text"
                            value="{{ old('bank_name') }}"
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
                        <label for="account_number"
                               class="text-xs font-semibold uppercase tracking-wide transition-colors"
                               :class="paymentMethod === 'direct_payment' ? 'text-on-surface-variant/40' : 'text-on-surface-variant'">
                            No Rekening
                        </label>
                        <input
                            id="account_number"
                            name="account_number"
                            type="number"
                            min="0"
                            value="{{ old('account_number') }}"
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

                {{-- Upload File Wajib: 3 Kotak dalam 1 baris --}}
                <div class="md:col-span-2 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wide">
                            Upload File
                        </label>
                        <p class="text-[10px] text-on-surface-variant/50">PDF, DOCX, XLSX, JPG, PNG · maks. 10 MB/file</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                        {{-- Formulir Pertanggungan --}}
                        <div class="flex flex-col gap-1.5">
                            <span class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">Formulir Pertanggungan</span>
                            <label
                                for="file_formulir"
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
                                    <p class="text-sm font-medium truncate"
                                       :class="fixedFiles.formulir ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                       x-text="fixedFiles.formulir || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.formulir" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button
                                    type="button"
                                    x-show="fixedFiles.formulir"
                                    @click.stop.prevent="clearFixed('formulir', 'file_formulir')"
                                    x-transition
                                    class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    title="Hapus file ini"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input
                                    id="file_formulir"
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
                                for="file_kuitansi"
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
                                    <p class="text-sm font-medium truncate"
                                       :class="fixedFiles.kuitansi ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                       x-text="fixedFiles.kuitansi || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.kuitansi" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button
                                    type="button"
                                    x-show="fixedFiles.kuitansi"
                                    @click.stop.prevent="clearFixed('kuitansi', 'file_kuitansi')"
                                    x-transition
                                    class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    title="Hapus file ini"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input
                                    id="file_kuitansi"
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
                                for="file_invoice"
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
                                    <p class="text-sm font-medium truncate"
                                       :class="fixedFiles.invoice ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                       x-text="fixedFiles.invoice || 'Pilih File'"></p>
                                    <p x-show="!fixedFiles.invoice" class="text-[11px] text-on-surface-variant/50">Klik untuk unggah</p>
                                </div>
                                <button
                                    type="button"
                                    x-show="fixedFiles.invoice"
                                    @click.stop.prevent="clearFixed('invoice', 'file_invoice')"
                                    x-transition
                                    class="w-6 h-6 flex-shrink-0 flex items-center justify-center rounded-full text-on-surface-variant/50 hover:text-error hover:bg-error/10 transition-all z-10"
                                    title="Hapus file ini"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                                <input
                                    id="file_invoice"
                                    name="file_invoice"
                                    type="file"
                                    accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                    class="sr-only"
                                    @change="onFixedFileChange('invoice', $event)"
                                >
                            </label>
                        </div>

                    </div>
                </div>

                {{-- File Tambahan (dinamis) --}}
                <div class="md:col-span-2 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <label class="text-[12px] font-semibold text-on-surface-variant/80 tracking-wide">
                            File Tambahan
                        </label>
                        <p class="text-[10px] text-on-surface-variant/50">Opsional · bisa lebih dari satu</p>
                    </div>

                    {{-- Daftar slot upload --}}
                    <div class="space-y-3">
                        <template x-for="(slot, index) in slots" :key="slot.id">
                            <div class="w-full group"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0">

                                {{-- Input label / area --}}
                                <label
                                    :for="'file_' + slot.id"
                                    class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border transition-all cursor-pointer relative"
                                    :class="slot.fileName
                                        ? 'border-primary/50 bg-primary/4 hover:bg-primary/6'
                                        : 'border-outline-variant bg-surface hover:border-primary/40 hover:bg-surface-container-low'"
                                >
                                    {{-- Icon --}}
                                    <span class="material-symbols-outlined text-xl flex-shrink-0 transition-colors"
                                          :class="slot.fileName ? 'text-primary' : 'text-on-surface-variant/50'">
                                        <span x-show="!slot.fileName">attach_file</span>
                                        <span x-show="slot.fileName">description</span>
                                    </span>

                                    {{-- Text --}}
                                    <div class="min-w-0 flex-1 pr-2 text-left">
                                        <p class="text-sm font-medium truncate"
                                           :class="slot.fileName ? 'text-primary font-semibold' : 'text-on-surface-variant/70'"
                                           x-text="slot.fileName || 'Pilih file untuk diunggah'"></p>
                                        <p x-show="!slot.fileName" class="text-xs text-on-surface-variant/40 mt-0.5">
                                            Klik untuk memilih file
                                        </p>
                                    </div>

                                    {{-- Hidden input --}}
                                    <input
                                        :id="'file_' + slot.id"
                                        :x-ref="'file_' + slot.id"
                                        name="files[]"
                                        type="file"
                                        accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                        class="sr-only"
                                        @change="onFileChange(index, $event)"
                                    >

                                    {{-- Tombol hapus inside box --}}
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

                    @error('files')
                        <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                    @enderror
                    @error('files.*')
                        <p class="text-xs text-error mt-0.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="md:col-span-2 flex justify-end">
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

    {{-- Kanan: Info --}}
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
                    <span>Isi <strong>(-)</strong> atau angka lain di <strong>No KTN</strong> jika pertanggunan tidak berasal dari kantin</span>
                </li>
                <li class="flex gap-2">
                    <span class="material-symbols-outlined text-[14px] text-primary mt-0.5 flex-shrink-0">check_circle</span>
                    <span>Pastikan <strong>No Rekening</strong> sesuai jika melakukan pergantian dana <strong>(Reimbursement)</strong> </span>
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
