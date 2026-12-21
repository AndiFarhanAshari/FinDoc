{{-- resources/views/otorisator/agenda/show.blade.php --}}
<x-otorisator-layout>

{{-- Breadcrumb --}}
<nav class="mb-6 flex items-center gap-2 text-sm text-on-surface-variant">
    <a href="{{ route('otorisator.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <a href="{{ route('otorisator.agenda.index') }}" class="hover:text-primary transition-colors">Agenda</a>
    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
    <span class="text-on-surface font-medium truncate max-w-[220px]">{{ $agenda->nama_kegiatan }}</span>
</nav>

@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-primary/10 border border-primary/20 rounded-lg text-sm text-primary font-medium">{{ session('success') }}</div>
@endif

{{-- Status Banner --}}
<div class="mb-6 flex items-start gap-3 px-4 py-3.5 border rounded-xl bg-amber-50 border-amber-200">
    <span class="material-symbols-outlined text-[22px] mt-0.5 text-amber-500" style="font-variation-settings: 'FILL' 1;">schedule</span>
    <p class="text-sm text-amber-800">Agenda ini sedang <strong>menunggu persetujuan</strong> Anda. Tinjau detail kegiatan, lalu setujui atau tolak.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kolom Kiri: Detail Kegiatan --}}
    <div class="lg:col-span-2">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-surface-variant flex items-center gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-on-surface">Detail Agenda</h2>
                    <p class="text-xs text-on-surface-variant">Data kegiatan yang diajukan oleh {{ $agenda->user->name ?? '-' }}</p>
                </div>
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
                            'rapat' => 'groups',
                            'perjalanan_dinas' => 'directions_car',
                            'workshop_seminar' => 'school',
                            'logistik' => 'inventory_2',
                            'lainnya' => 'more_horiz',
                            default => 'event_note',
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
                        <span class="text-sm text-on-surface">{{ $agenda->user->name ?? '-' }}</span>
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
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Panel Keputusan --}}
    <div class="space-y-4">

        {{-- Panel Setujui --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-on-surface mb-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary">gavel</span>
                Keputusan Anda
            </h3>

            {{-- Tombol Setujui --}}
            <form method="POST" action="{{ route('otorisator.agenda.approve', $agenda) }}" class="mb-3">
                @csrf
                <button type="submit" id="btn-setujui-agenda"
                        onclick="return confirm('Setujui agenda \"{{ addslashes($agenda->nama_kegiatan) }}\"?')"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-lg transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    Setujui Agenda
                </button>
            </form>

            {{-- Tombol Tolak --}}
            <button type="button" id="btn-tolak-agenda"
                    onclick="document.getElementById('modal-tolak').classList.remove('hidden')"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 border border-error text-error hover:bg-error-container/20 text-sm font-semibold rounded-lg transition-all">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">cancel</span>
                Tolak Agenda
            </button>
        </div>

        {{-- Info pengaju --}}
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4">
            <h3 class="text-xs text-on-surface-variant uppercase tracking-wider font-medium mb-3">Info Pengaju</h3>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                    {{ strtoupper(substr($agenda->user->name ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-on-surface">{{ $agenda->user->name ?? '-' }}</p>
                    <p class="text-xs text-on-surface-variant">{{ $agenda->user->email ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-outline-variant/30 space-y-1.5">
                <div class="flex justify-between text-xs">
                    <span class="text-on-surface-variant">Diajukan</span>
                    <span class="text-on-surface font-medium">{{ $agenda->created_at->diffForHumans() }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-on-surface-variant">Total Agenda</span>
                    <span class="text-on-surface font-medium">{{ $agenda->user->agendas()->count() }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Modal: Tolak Agenda --}}
<div id="modal-tolak" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="document.getElementById('modal-tolak').classList.add('hidden')"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
        <div class="px-6 py-5 border-b border-outline-variant/50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-error-container/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px] text-error" style="font-variation-settings: 'FILL' 1;">cancel</span>
                </div>
                <h3 class="text-sm font-semibold text-on-surface">Tolak Agenda</h3>
            </div>
            <button onclick="document.getElementById('modal-tolak').classList.add('hidden')"
                    class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form method="POST" action="{{ route('otorisator.agenda.reject', $agenda) }}" class="p-6 space-y-4">
            @csrf
            <p class="text-sm text-on-surface-variant">Anda akan menolak agenda <strong>"{{ $agenda->nama_kegiatan }}"</strong>. Pengaju akan melihat alasan penolakan ini.</p>
            <div>
                <label for="alasan_penolakan" class="block text-sm font-medium text-on-surface mb-1">
                    Alasan Penolakan <span class="text-error">*</span>
                </label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="4"
                          placeholder="Jelaskan alasan penolakan agenda ini..."
                          class="w-full px-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-error/20 focus:border-error transition-all resize-none"></textarea>
                @error('alasan_penolakan')
                    <p class="mt-1 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex gap-3 pt-1">
                <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-error hover:bg-error/90 text-white text-sm font-semibold rounded-lg transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">cancel</span>
                    Tolak Agenda
                </button>
                <button type="button" onclick="document.getElementById('modal-tolak').classList.add('hidden')"
                        class="px-4 py-2.5 text-sm text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-lg transition-all">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Auto-open modal jika ada error validasi --}}
@if ($errors->hasAny(['alasan_penolakan']))
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('modal-tolak').classList.remove('hidden');
    });
</script>
@endpush
@endif

</x-otorisator-layout>
