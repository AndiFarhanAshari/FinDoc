<x-admin-layout>

{{-- Header --}}
<header class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-on-surface">Katalog Template Keuangan</h1>
        <p class="text-sm text-on-surface-variant mt-1">Kelola form dan template keuangan yang tersedia untuk pengguna.</p>
    </div>
    <button
        id="btn-add-template"
        type="button"
        x-data
        @click="$dispatch('open-template-modal', { mode: 'create' })"
        class="flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-xl shadow hover:bg-primary/90 transition-colors"
    >
        <span class="material-symbols-outlined text-base">add</span>
        Tambah Template
    </button>
</header>

{{-- Flash messages --}}
@if (session('success'))
    <div class="mb-4 flex items-center gap-3 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl">
        <span class="material-symbols-outlined text-base">check_circle</span>
        {{ session('success') }}
    </div>
@endif

{{-- Table --}}
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between gap-4 flex-wrap">
        <h2 class="text-base font-semibold text-on-surface">Daftar Template</h2>
        <span class="text-sm text-on-surface-variant bg-surface-container-low px-3 py-1 rounded-full font-medium">
            {{ $templates->count() }} template
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[640px]">
            <thead class="bg-surface-container-low">
                <tr class="text-label-md text-on-surface-variant">
                    <th class="px-6 py-3">Nama Template</th>
                    <th class="px-6 py-3">Jenis File</th>
                    <th class="px-6 py-3">File Asli</th>
                    <th class="px-6 py-3">Ditambahkan</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-variant" x-data>
                @forelse ($templates as $template)
                    <tr class="hover:bg-surface-container-low/50 transition-colors">
                        {{-- Name + icon --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0
                                    @switch($template->file_type)
                                        @case('word')  bg-blue-50  @break
                                        @case('excel') bg-emerald-50 @break
                                        @case('pdf')   bg-red-50   @break
                                        @case('image') bg-violet-50 @break
                                        @default bg-surface-container-low
                                    @endswitch
                                ">
                                    <span class="material-symbols-outlined text-xl {{ $template->icon_color }}"
                                          style="font-variation-settings: 'FILL' 1;">
                                        {{ $template->icon }}
                                    </span>
                                </div>
                                <p class="text-sm font-medium text-on-surface">{{ $template->name }}</p>
                            </div>
                        </td>

                        {{-- File type badge --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                @switch($template->file_type)
                                    @case('word')  bg-blue-50 text-blue-700   @break
                                    @case('excel') bg-emerald-50 text-emerald-700 @break
                                    @case('pdf')   bg-red-50 text-red-600     @break
                                    @case('image') bg-violet-50 text-violet-600 @break
                                    @default bg-surface-container-low text-on-surface-variant
                                @endswitch
                            ">
                                {{ $template->file_type_label }}
                            </span>
                        </td>

                        {{-- Original filename --}}
                        <td class="px-6 py-4">
                            <span class="text-xs font-mono text-on-surface-variant">{{ $template->original_filename }}</span>
                        </td>

                        {{-- Date --}}
                        <td class="px-6 py-4">
                            <span class="text-sm text-on-surface-variant">{{ $template->created_at->format('d M Y') }}</span>
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-1">
                                {{-- Download --}}
                                <a href="{{ route('admin.financial-templates.download', $template) }}"
                                   title="Download"
                                   class="w-9 h-9 flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition">
                                    <span class="material-symbols-outlined text-xl">download</span>
                                </a>
                                {{-- Edit --}}
                                <button
                                    type="button"
                                    title="Edit"
                                    @click="$dispatch('open-template-modal', {
                                        mode: 'edit',
                                        id: {{ $template->id }},
                                        name: {{ Js::from($template->name) }},
                                        file_type: '{{ $template->file_type }}'
                                    })"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition"
                                >
                                    <span class="material-symbols-outlined text-xl">edit</span>
                                </button>
                                {{-- Delete --}}
                                <form method="POST" action="{{ route('admin.financial-templates.destroy', $template) }}"
                                      onsubmit="return confirm('Hapus template {{ addslashes($template->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus"
                                            class="w-9 h-9 flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-red-50 hover:text-red-600 transition">
                                        <span class="material-symbols-outlined text-xl">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-on-surface-variant">
                                <span class="material-symbols-outlined text-4xl opacity-30">folder_open</span>
                                <p class="text-sm">Belum ada template. Tambahkan template pertama Anda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ============ MODAL ============ --}}
<div
    x-data="{
        show: false,
        mode: 'create',
        templateId: null,
        name: '',
        fileType: 'word',
        fileName: '',
        dragging: false,
        loading: false,
        open(event) {
            this.mode      = event.mode ?? 'create';
            this.templateId = event.id ?? null;
            this.name      = event.name ?? '';
            this.fileType  = event.file_type ?? 'word';
            this.fileName  = '';
            this.loading   = false;
            this.show      = true;
        },
        close() { this.show = false; },
        handleFile(e) {
            const file = e.target?.files[0] ?? e.dataTransfer?.files[0];
            if (file) { this.fileName = file.name; }
        },
    }"
    @open-template-modal.window="open($event.detail)"
    @keydown.escape.window="close()"
>
    {{-- Backdrop --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm"
        style="display:none"
        @click="close()"
    ></div>

    {{-- Modal Panel --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none"
        style="display:none"
    >
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl ring-1 ring-black/10 overflow-hidden pointer-events-auto">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-primary/10 rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-xl"
                              x-text="mode === 'create' ? 'upload_file' : 'edit'"></span>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800"
                            x-text="mode === 'create' ? 'Tambah Template' : 'Edit Template'"></h2>
                        <p class="text-xs text-gray-400 mt-0.5">Isi detail dan pilih file template keuangan</p>
                    </div>
                </div>
                <button type="button" @click="close()"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            {{-- Create Form --}}
            <template x-if="mode === 'create'">
                <form method="POST" action="{{ route('admin.financial-templates.store') }}"
                      enctype="multipart/form-data" @submit="loading = true"
                      class="px-6 py-5 space-y-4">
                    @csrf

                    {{-- Jenis File --}}
                    <div>
                        <label for="create_file_type" class="block text-xs font-medium text-gray-500 mb-1.5">
                            Jenis File <span class="text-red-400">*</span>
                        </label>
                        <select id="create_file_type" name="file_type" x-model="fileType" required
                                class="w-full rounded-lg border border-gray-200 px-3.5 py-2 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/15 outline-none transition">
                            <option value="word">Word (.docx)</option>
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="pdf">PDF (.pdf)</option>
                            <option value="image">Gambar (PNG/JPG)</option>
                        </select>
                    </div>

                    {{-- Nama File --}}
                    <div>
                        <label for="create_name" class="block text-xs font-medium text-gray-500 mb-1.5">
                            Nama Template <span class="text-red-400">*</span>
                        </label>
                        <input id="create_name" name="name" type="text" x-model="name" required
                               placeholder="Contoh: Form Justifikasi Anggaran"
                               class="w-full rounded-lg border border-gray-200 px-3.5 py-2 text-sm text-gray-800 placeholder-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/15 outline-none transition">
                        @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Choose File --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">
                            File Template <span class="text-red-400">*</span>
                        </label>
                        <label for="create_file"
                               class="relative flex flex-col items-center justify-center w-full h-28 rounded-xl border-2 border-dashed cursor-pointer transition-all"
                               :class="dragging ? 'border-primary bg-primary/5' : 'border-gray-200 hover:border-primary/50 hover:bg-gray-50'"
                               @dragover.prevent="dragging = true"
                               @dragleave.prevent="dragging = false"
                               @drop.prevent="dragging = false; handleFile($event); $refs.createFile.files = $event.dataTransfer.files">
                            <input id="create_file" x-ref="createFile" name="file" type="file"
                                   accept=".docx,.xlsx,.pdf,.png,.jpg,.jpeg,.webp"
                                   class="sr-only" @change="handleFile($event)" required>
                            <template x-if="!fileName">
                                <div class="flex flex-col items-center gap-1 text-center pointer-events-none">
                                    <span class="material-symbols-outlined text-3xl text-gray-300">cloud_upload</span>
                                    <p class="text-xs text-gray-400">Drag & drop atau <span class="text-primary font-medium">klik untuk pilih file</span></p>
                                    <p class="text-xs text-gray-300">Maks. 20 MB</p>
                                </div>
                            </template>
                            <template x-if="fileName">
                                <div class="flex items-center gap-2 pointer-events-none">
                                    <span class="material-symbols-outlined text-xl text-primary" style="font-variation-settings:'FILL' 1;">check_circle</span>
                                    <p class="text-xs font-medium text-gray-700 truncate max-w-[260px]" x-text="fileName"></p>
                                </div>
                            </template>
                        </label>
                        @error('file')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center justify-end gap-3 pt-1">
                        <button type="button" @click="close()"
                                class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit" :disabled="loading"
                                class="flex items-center gap-2 px-5 py-2 bg-primary hover:bg-primary/90 disabled:opacity-60 text-white text-sm font-semibold rounded-lg transition">
                            <template x-if="!loading">
                                <span class="material-symbols-outlined text-base">upload_file</span>
                            </template>
                            <template x-if="loading">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                </svg>
                            </template>
                            <span x-text="loading ? 'Mengupload...' : 'Upload Template'"></span>
                        </button>
                    </div>
                </form>
            </template>

            {{-- Edit Form --}}
            <template x-if="mode === 'edit'">
                <form method="POST" :action="`/admin/financial-templates/${templateId}`"
                      enctype="multipart/form-data" @submit="loading = true"
                      class="px-6 py-5 space-y-4">
                    @csrf

                    {{-- Jenis File --}}
                    <div>
                        <label for="edit_file_type" class="block text-xs font-medium text-gray-500 mb-1.5">
                            Jenis File <span class="text-red-400">*</span>
                        </label>
                        <select id="edit_file_type" name="file_type" x-model="fileType" required
                                class="w-full rounded-lg border border-gray-200 px-3.5 py-2 text-sm text-gray-800 focus:border-primary focus:ring-2 focus:ring-primary/15 outline-none transition">
                            <option value="word">Word (.docx)</option>
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="pdf">PDF (.pdf)</option>
                            <option value="image">Gambar (PNG/JPG)</option>
                        </select>
                    </div>

                    {{-- Nama File --}}
                    <div>
                        <label for="edit_name" class="block text-xs font-medium text-gray-500 mb-1.5">
                            Nama Template <span class="text-red-400">*</span>
                        </label>
                        <input id="edit_name" name="name" type="text" x-model="name" required
                               placeholder="Contoh: Form Justifikasi Anggaran"
                               class="w-full rounded-lg border border-gray-200 px-3.5 py-2 text-sm text-gray-800 placeholder-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/15 outline-none transition">
                    </div>

                    {{-- Choose File (optional for edit) --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">
                            Ganti File <span class="text-gray-400 font-normal">(kosongkan jika tidak ingin mengganti)</span>
                        </label>
                        <label for="edit_file"
                               class="relative flex flex-col items-center justify-center w-full h-28 rounded-xl border-2 border-dashed cursor-pointer transition-all"
                               :class="dragging ? 'border-primary bg-primary/5' : 'border-gray-200 hover:border-primary/50 hover:bg-gray-50'"
                               @dragover.prevent="dragging = true"
                               @dragleave.prevent="dragging = false"
                               @drop.prevent="dragging = false; handleFile($event); $refs.editFile.files = $event.dataTransfer.files">
                            <input id="edit_file" x-ref="editFile" name="file" type="file"
                                   accept=".docx,.xlsx,.pdf,.png,.jpg,.jpeg,.webp"
                                   class="sr-only" @change="handleFile($event)">
                            <template x-if="!fileName">
                                <div class="flex flex-col items-center gap-1 text-center pointer-events-none">
                                    <span class="material-symbols-outlined text-3xl text-gray-300">cloud_upload</span>
                                    <p class="text-xs text-gray-400">Drag & drop atau <span class="text-primary font-medium">klik untuk pilih file</span></p>
                                    <p class="text-xs text-gray-300">Maks. 20 MB</p>
                                </div>
                            </template>
                            <template x-if="fileName">
                                <div class="flex items-center gap-2 pointer-events-none">
                                    <span class="material-symbols-outlined text-xl text-primary" style="font-variation-settings:'FILL' 1;">check_circle</span>
                                    <p class="text-xs font-medium text-gray-700 truncate max-w-[260px]" x-text="fileName"></p>
                                </div>
                            </template>
                        </label>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center justify-end gap-3 pt-1">
                        <button type="button" @click="close()"
                                class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit" :disabled="loading"
                                class="flex items-center gap-2 px-5 py-2 bg-primary hover:bg-primary/90 disabled:opacity-60 text-white text-sm font-semibold rounded-lg transition">
                            <template x-if="!loading">
                                <span class="material-symbols-outlined text-base">save</span>
                            </template>
                            <template x-if="loading">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                </svg>
                            </template>
                            <span x-text="loading ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>

</x-admin-layout>
