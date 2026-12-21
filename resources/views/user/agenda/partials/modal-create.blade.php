{{-- resources/views/user/agenda/partials/modal-create.blade.php --}}
<div
    x-show="openCreateModal"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-agenda-title"
    role="dialog"
    aria-modal="true"
    @keydown.escape.window="openCreateModal = false"
>
    {{-- Backdrop --}}
    <div
        x-show="openCreateModal"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"
        @click="openCreateModal = false"
    ></div>

    {{-- Modal Panel Container --}}
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6 text-center">
        <div
            x-show="openCreateModal"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative w-full max-w-2xl transform text-left bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant overflow-hidden transition-all max-h-[92vh] flex flex-col"
            @click.stop
        >
            {{-- Modal Header --}}
            <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between flex-shrink-0 bg-surface-container-lowest">
                <div>
                    <h2 id="modal-agenda-title" class="text-md font-semibold text-on-surface">Informasi Kegiatan</h2>
                    <p class="text-sm text-on-surface-variant">Lengkapi data agenda kegiatan Anda</p>
                </div>
                <button
                    type="button"
                    @click="openCreateModal = false"
                    class="p-2 text-on-surface-variant/70 hover:text-on-surface hover:bg-surface-container rounded-lg transition-colors cursor-pointer"
                    aria-label="Tutup modal"
                >
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            {{-- Form Buat Agenda --}}
            <form method="POST" action="{{ route('user.agenda.store') }}" id="modal-create-agenda-form" class="flex flex-col flex-1 overflow-hidden">
                @csrf

                <div class="p-6 space-y-6 overflow-y-auto flex-1">
                    {{-- Nama Kegiatan --}}
                    <div>
                        <label for="modal_nama_kegiatan" class="block text-sm font-medium text-on-surface mb-1">
                            Nama Kegiatan <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            id="modal_nama_kegiatan"
                            name="nama_kegiatan"
                            value="{{ old('nama_kegiatan') }}"
                            required
                            placeholder="Contoh: Rapat Koordinasi Persiapan Semester Genap"
                            class="w-full px-4 py-3 bg-surface-container-lowest border rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('nama_kegiatan') border-error @else border-outline-variant @enderror"
                        >
                        @error('nama_kegiatan')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis, Tanggal & Waktu --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- Jenis Kegiatan --}}
                        <div>
                            <label for="modal_jenis_kegiatan" class="block text-sm font-medium text-on-surface mb-1">
                                Jenis Kegiatan <span class="text-error">*</span>
                            </label>
                            <select
                                id="modal_jenis_kegiatan"
                                name="jenis_kegiatan"
                                required
                                class="w-full px-4 py-3 bg-surface-container-lowest border rounded-lg text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('jenis_kegiatan') border-error @else border-outline-variant @enderror"
                            >
                                <option value="" disabled {{ old('jenis_kegiatan') ? '' : 'selected' }}>Pilih Jenis Kegiatan</option>
                                @foreach (\App\Models\Agenda::JENIS_KEGIATAN as $key => $label)
                                    <option value="{{ $key }}" {{ old('jenis_kegiatan') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('jenis_kegiatan')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal Pelaksanaan --}}
                        <div>
                            <label for="modal_tanggal" class="block text-sm font-medium text-on-surface mb-1">
                                Tanggal Pelaksanaan <span class="text-error">*</span>
                            </label>
                            <input
                                type="date"
                                id="modal_tanggal"
                                name="tanggal"
                                value="{{ old('tanggal') }}"
                                required
                                class="w-full px-4 py-3 bg-surface-container-lowest border rounded-lg text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('tanggal') border-error @else border-outline-variant @enderror"
                            >
                            @error('tanggal')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Waktu Kegiatan --}}
                        <div>
                            <label for="modal_waktu" class="block text-sm font-medium text-on-surface mb-1">
                                Waktu Kegiatan <span class="text-error">*</span>
                            </label>
                            <input
                                type="text"
                                id="modal_waktu"
                                name="waktu"
                                value="{{ old('waktu') }}"
                                required
                                placeholder="09:00 - 12:00"
                                class="w-full px-4 py-3 bg-surface-container-lowest border rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('waktu') border-error @else border-outline-variant @enderror"
                            >
                            @error('waktu')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Lokasi Kegiatan --}}
                    <div>
                        <label for="modal_lokasi" class="block text-sm font-medium text-on-surface mb-1">
                            Lokasi Kegiatan <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            id="modal_lokasi"
                            name="lokasi"
                            value="{{ old('lokasi') }}"
                            required
                            placeholder="Contoh: Ruang Rapat Gedung B Lt. 3"
                            class="w-full px-4 py-3 bg-surface-container-lowest border rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('lokasi') border-error @else border-outline-variant @enderror"
                        >
                        @error('lokasi')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Deskripsi / Keterangan Tambahan --}}
                    <div>
                        <label for="modal_deskripsi" class="block text-sm font-medium text-on-surface mb-1">
                            Deskripsi / Keterangan Tambahan
                            <span class="text-on-surface-variant font-normal">(opsional)</span>
                        </label>
                        <textarea
                            id="modal_deskripsi"
                            name="deskripsi"
                            rows="4"
                            placeholder="Catatan teknis, agenda bahasan, atau keterangan kegiatan lainnya..."
                            class="w-full px-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none"
                        >{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="px-6 py-4 border-t border-surface-variant flex items-center justify-end gap-3 flex-shrink-0 bg-surface-container-lowest">
                    <button
                        type="button"
                        @click="openCreateModal = false"
                        class="px-5 py-2.5 text-label-md text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-lg transition-all cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary/90 text-on-primary text-label-md rounded-lg transition-all shadow-sm cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        Simpan & Ajukan Agenda
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
