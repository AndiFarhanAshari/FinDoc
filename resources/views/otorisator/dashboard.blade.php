<x-otorisator-layout>

{{-- Header --}}
<header class="mb-6">
    <h1 class="text-xl font-bold text-on-surface">Dashboard Otorisator</h1>
    <p class="text-sm text-on-surface-variant mt-1">Kelola tanda tangan dan pantau pengajuan dokumen yang membutuhkan pengesahan Anda.</p>
</header>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

    {{-- Kolom Kiri: Statistik + Pengajuan Terbaru --}}
    <div class="xl:col-span-7 space-y-6">

        {{-- Statistik --}}
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex items-center gap-4 shadow-sm">
                <div class="w-11 h-11 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings: 'FILL' 1;">description</span>
                </div>
                <div>
                    <p class="text-xs text-on-surface-variant font-medium uppercase tracking-wide">Total</p>
                    <p class="text-3xl font-bold text-on-surface">{{ number_format($stats['total']) }}</p>
                </div>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
                <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-amber-600 text-2xl">edit_note</span>
                </div>
                <div>
                    <p class="text-xs text-amber-700 font-medium uppercase tracking-wide">Revisi</p>
                    <p class="text-3xl font-bold text-amber-700">{{ number_format($stats['revisi']) }}</p>
                </div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
                <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-red-600 text-2xl" style="font-variation-settings: 'FILL' 1;">cancel</span>
                </div>
                <div>
                    <p class="text-xs text-red-700 font-medium uppercase tracking-wide">Tolak</p>
                    <p class="text-3xl font-bold text-red-700">{{ number_format($stats['tolak']) }}</p>
                </div>
            </div>
        </div>

        {{-- Pengajuan Terbaru --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-on-surface">Pengajuan Terbaru</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">Dokumen yang menunggu persetujuan dan tanda tangan Anda</p>
                </div>
                <a href="{{ route('otorisator.submissions.index') }}" class="text-sm text-primary hover:underline font-medium">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[560px]">
                    <thead class="bg-surface-container-low">
                        <tr class="text-label-md text-on-surface-variant">
                            <th class="px-6 py-3">Nama Dokumen</th>
                            <th class="px-6 py-3">No KTN</th>
                            <th class="px-6 py-3">Pengaju</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($pendingSubmissions as $submission)
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-on-surface">{{ $submission->document_type }}</p>
                                    <p class="text-xs text-on-surface-variant mt-0.5">{{ $submission->created_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-mono text-on-surface-variant">{{ $submission->no_ktn ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-on-surface">{{ $submission->user->name ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('otorisator.submissions.show', $submission) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary hover:bg-primary-container text-white text-xs font-semibold rounded-lg transition">
                                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">open_in_new</span>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/30 block mb-2">inbox</span>
                                    <p class="text-sm text-on-surface-variant">Tidak ada pengajuan yang menunggu tanda tangan Anda saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Kolom Kanan: Kotak Input TTD --}}
    <div class="xl:col-span-5 space-y-5">

        {{-- TTD Aktif Saat Ini --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-lg" style="font-variation-settings: 'FILL' 1;">draw</span>
                Tanda Tangan Aktif
            </h3>
            @if ($activeSignature)
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-center justify-center min-h-[100px] mb-3">
                    <img src="{{ route('otorisator.signatures.preview', $activeSignature) }}"
                         alt="TTD Aktif"
                         class="max-h-20 max-w-full object-contain">
                </div>
                <p class="text-xs font-semibold text-on-surface">{{ $activeSignature->name }}</p>
                <p class="text-xs text-on-surface-variant mt-0.5">Diunggah {{ $activeSignature->created_at->diffForHumans() }}</p>
            @else
                <div class="bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl p-8 flex flex-col items-center justify-center min-h-[100px] text-center mb-3">
                    <span class="material-symbols-outlined text-3xl text-slate-400 mb-2">draw</span>
                    <p class="text-xs text-on-surface-variant">Belum ada tanda tangan aktif.</p>
                    <p class="text-xs text-on-surface-variant">Upload atau buat tanda tangan di bawah ini.</p>
                </div>
            @endif
        </div>

        {{-- Form Upload/Buat TTD Baru --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm" x-data="signaturePad()">
            <h3 class="text-sm font-semibold text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-lg">add_circle</span>
                Tambah Tanda Tangan Baru
            </h3>

            {{-- Tab Switcher --}}
            <div class="flex gap-2 mb-4">
                <button type="button" @click="tab = 'upload'"
                        :class="tab === 'upload' ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-low'"
                        class="flex-1 py-2 text-xs font-semibold rounded-lg transition flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">upload</span>
                    Upload Gambar
                </button>
                <button type="button" @click="tab = 'canvas'"
                        :class="tab === 'canvas' ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-low'"
                        class="flex-1 py-2 text-xs font-semibold rounded-lg transition flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">stylus</span>
                    Tulis Langsung
                </button>
            </div>

            <form method="POST" action="{{ route('otorisator.signatures.store') }}" enctype="multipart/form-data" @submit="prepareSubmit($event)">
                @csrf

                {{-- Nama TTD --}}
                <div class="mb-4">
                    <label class="block text-xs font-medium text-on-surface-variant mb-1.5">Nama Tanda Tangan <span class="text-error">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: TTD Resmi 2026"
                           class="w-full border border-outline-variant rounded-lg px-3 py-2 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>

                {{-- Tab Upload --}}
                <div x-show="tab === 'upload'" x-cloak>
                    <input type="hidden" name="signature_type" x-bind:value="tab">
                    <label class="block text-xs font-medium text-on-surface-variant mb-1.5">File Gambar TTD <span class="text-error">*</span></label>
                    <input type="file" name="image" accept="image/*" @change="previewUpload($event)"
                           class="w-full text-xs border border-outline-variant rounded-lg px-3 py-2 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary">
                    <div x-show="uploadPreview" x-cloak class="mt-3 bg-slate-50 border border-slate-200 rounded-xl p-3 flex items-center justify-center min-h-[80px]">
                        <img :src="uploadPreview" class="max-h-16 object-contain">
                    </div>
                </div>

                {{-- Tab Canvas --}}
                <div x-show="tab === 'canvas'" x-cloak>
                    <input type="hidden" name="signature_type" x-bind:value="tab">
                    <input type="hidden" name="canvas_data" x-model="canvasData">
                    <label class="block text-xs font-medium text-on-surface-variant mb-1.5">Tulis Tanda Tangan Anda</label>
                    <div class="relative border-2 border-dashed border-primary/30 rounded-xl overflow-hidden bg-white">
                        <canvas id="signatureCanvas" width="320" height="120"
                                class="w-full cursor-crosshair touch-none"
                                @mousedown="startDraw($event)"
                                @mousemove="draw($event)"
                                @mouseup="stopDraw"
                                @mouseleave="stopDraw"
                                @touchstart.prevent="startDrawTouch($event)"
                                @touchmove.prevent="drawTouch($event)"
                                @touchend="stopDraw">
                        </canvas>
                        <p class="absolute bottom-1 right-2 text-[10px] text-slate-300 select-none">Tanda di sini</p>
                    </div>
                    <div class="flex gap-2 mt-2">
                        <button type="button" @click="clearCanvas()"
                                class="px-3 py-1.5 text-xs text-on-surface-variant border border-outline-variant rounded-lg hover:bg-surface-container-low transition">
                            <span class="material-symbols-outlined text-sm align-middle">delete_sweep</span>
                            Hapus
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full mt-4 py-2.5 bg-primary hover:bg-primary-container text-white text-sm font-semibold rounded-lg transition flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">save</span>
                    Simpan & Jadikan TTD Aktif
                </button>
            </form>
        </div>

        {{-- TTD Sebelumnya --}}
        @if ($signatures->count() > 0)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-lg">photo_library</span>
                TTD Sebelumnya
            </h3>
            <div class="space-y-3">
                @foreach ($signatures as $sig)
                    <div class="flex items-center gap-3 p-3 rounded-xl border {{ $sig->is_active ? 'border-primary/30 bg-primary/5' : 'border-outline-variant bg-surface' }}">
                        <div class="w-16 h-10 bg-white border border-slate-200 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                            <img src="{{ route('otorisator.signatures.preview', $sig) }}" class="max-h-9 max-w-full object-contain" alt="{{ $sig->name }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-on-surface truncate">{{ $sig->name }}</p>
                            <p class="text-[10px] text-on-surface-variant">{{ $sig->created_at->format('d M Y') }}</p>
                            @if ($sig->is_active)
                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-primary">
                                    <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Aktif
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            @unless ($sig->is_active)
                                <form method="POST" action="{{ route('otorisator.signatures.set-active', $sig) }}">
                                    @csrf
                                    <button type="submit" title="Jadikan Aktif"
                                            class="p-1.5 text-primary hover:bg-primary/10 rounded-lg transition">
                                        <span class="material-symbols-outlined text-base">check_circle</span>
                                    </button>
                                </form>
                            @endunless
                            <form method="POST" action="{{ route('otorisator.signatures.destroy', $sig) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus"
                                        onclick="return confirm('Hapus tanda tangan ini?')"
                                        class="p-1.5 text-red-400 hover:bg-red-50 rounded-lg transition">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

</div>

@push('scripts')
<script>
function signaturePad() {
    return {
        tab: 'upload',
        uploadPreview: null,
        canvasData: '',
        isDrawing: false,
        lastX: 0,
        lastY: 0,
        ctx: null,

        init() {
            this.$nextTick(() => {
                const canvas = document.getElementById('signatureCanvas');
                if (canvas) {
                    this.ctx = canvas.getContext('2d');
                    this.ctx.strokeStyle = '#1e1e2e';
                    this.ctx.lineWidth = 2;
                    this.ctx.lineCap = 'round';
                    this.ctx.lineJoin = 'round';
                }
            });
        },

        previewUpload(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => { this.uploadPreview = ev.target.result; };
                reader.readAsDataURL(file);
            }
        },

        getPos(e, canvas) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            return {
                x: (e.clientX - rect.left) * scaleX,
                y: (e.clientY - rect.top) * scaleY,
            };
        },

        startDraw(e) {
            this.isDrawing = true;
            const canvas = document.getElementById('signatureCanvas');
            const pos = this.getPos(e, canvas);
            this.lastX = pos.x;
            this.lastY = pos.y;
        },

        draw(e) {
            if (!this.isDrawing || !this.ctx) return;
            const canvas = document.getElementById('signatureCanvas');
            const pos = this.getPos(e, canvas);
            this.ctx.beginPath();
            this.ctx.moveTo(this.lastX, this.lastY);
            this.ctx.lineTo(pos.x, pos.y);
            this.ctx.stroke();
            this.lastX = pos.x;
            this.lastY = pos.y;
        },

        stopDraw() {
            this.isDrawing = false;
        },

        startDrawTouch(e) {
            const touch = e.touches[0];
            const canvas = document.getElementById('signatureCanvas');
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            this.isDrawing = true;
            this.lastX = (touch.clientX - rect.left) * scaleX;
            this.lastY = (touch.clientY - rect.top) * scaleY;
        },

        drawTouch(e) {
            if (!this.isDrawing || !this.ctx) return;
            const touch = e.touches[0];
            const canvas = document.getElementById('signatureCanvas');
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            const x = (touch.clientX - rect.left) * scaleX;
            const y = (touch.clientY - rect.top) * scaleY;
            this.ctx.beginPath();
            this.ctx.moveTo(this.lastX, this.lastY);
            this.ctx.lineTo(x, y);
            this.ctx.stroke();
            this.lastX = x;
            this.lastY = y;
        },

        clearCanvas() {
            if (!this.ctx) return;
            const canvas = document.getElementById('signatureCanvas');
            this.ctx.clearRect(0, 0, canvas.width, canvas.height);
            this.canvasData = '';
        },

        prepareSubmit(e) {
            if (this.tab === 'canvas') {
                const canvas = document.getElementById('signatureCanvas');
                this.canvasData = canvas.toDataURL('image/png');
            }
        },
    };
}
</script>
@endpush

</x-otorisator-layout>
