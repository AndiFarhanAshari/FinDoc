{{-- resources/views/user/submissions/select-type.blade.php --}}
<x-user-layout>

{{-- Header --}}
<header class="mb-8">
    @if ($agenda)
    <nav class="flex items-center gap-2 text-sm text-on-surface-variant mb-4">
        <a href="{{ route('user.agenda.index') }}" class="hover:text-primary transition-colors">Agenda</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <a href="{{ route('user.agenda.show', $agenda) }}" class="hover:text-primary transition-colors truncate max-w-[200px]">{{ $agenda->nama_kegiatan }}</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface font-medium">Pilih Jenis Pertanggungan</span>
    </nav>
    @endif

    <h1 class="text-xl font-semibold text-on-surface">Pilih Jenis Pertanggungan</h1>
    <p class="text-sm text-on-surface-variant mt-1">Pilih jenis pertanggungan yang sesuai dengan kegiatan Anda.</p>

    {{-- Context banner jika dari agenda --}}
    @if ($agenda)
    <div class="mt-4 flex items-start gap-3 px-4 py-3 bg-primary/5 border border-primary/20 rounded-xl">
        <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" style="font-variation-settings: 'FILL' 1;">event_note</span>
        <div>
            <p class="text-sm font-semibold text-on-surface">Pertanggungan untuk Agenda: {{ $agenda->nama_kegiatan }}</p>
            <p class="text-xs text-on-surface-variant mt-0.5">
                {{ $agenda->jenisKegiatanLabel() }} &bull;
                {{ $agenda->tanggal->translatedFormat('d F Y') }} &bull;
                {{ $agenda->lokasi }}
            </p>
        </div>
    </div>
    @endif
</header>

{{-- Grid 4 Kartu --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- 1. Pertanggungan Kuitansi --}}
    <a href="{{ route('user.documents.create.kuitansi', $agenda ? ['agenda_id' => $agenda->id] : []) }}"
       class="group relative flex flex-col gap-4 p-6 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm
              hover:border-primary/50 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">

        <span class="absolute top-4 right-4 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 border border-emerald-200">
            Tersedia
        </span>

        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0 group-hover:bg-primary/15 transition-colors">
            <span class="material-symbols-outlined text-primary text-[26px]">receipt_long</span>
        </div>

        <div class="flex-1">
            <h2 class="text-base font-semibold text-on-surface group-hover:text-primary transition-colors">
                Pertanggungan Kuitansi
            </h2>
            <p class="text-sm text-on-surface-variant mt-1 leading-relaxed">
                Untuk pembelian <strong>Konsumsi</strong> (dengan daftar hadir) atau pembelian <strong>Barang/Jasa</strong> disertai form kebutuhan.
            </p>
        </div>

        <div class="flex flex-wrap gap-1.5 mt-auto pt-3 border-t border-outline-variant/30">
            @foreach (['Kuitansi', 'Invoice', 'Daftar Hadir / Form Kebutuhan'] as $file)
                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-surface-container text-on-surface-variant border border-outline-variant/50">{{ $file }}</span>
            @endforeach
        </div>

        <span class="absolute bottom-5 right-5 material-symbols-outlined text-on-surface-variant/30 text-[22px] group-hover:text-primary/50 transition-colors">arrow_forward</span>
    </a>

    {{-- 2. Pertanggungan Honor Dosen LB --}}
    <a href="{{ route('user.documents.create.asprak-honor', $agenda ? ['agenda_id' => $agenda->id] : []) }}"
       class="group relative flex flex-col gap-4 p-6 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm
              hover:border-primary/50 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">

        <span class="absolute top-4 right-4 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 border border-emerald-200">
            Tersedia
        </span>

        <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center flex-shrink-0 group-hover:bg-secondary/15 transition-colors">
            <span class="material-symbols-outlined text-secondary text-[26px]">school</span>
        </div>

        <div class="flex-1">
            <h2 class="text-base font-semibold text-on-surface group-hover:text-primary transition-colors">
                Pertanggungan Honor Dosen LB
            </h2>
            <p class="text-sm text-on-surface-variant mt-1 leading-relaxed">
                Untuk pembayaran <strong>Asisten Praktikum</strong> dan <strong>Honor</strong> tenaga pengajar atau dosen luar biasa.
            </p>
        </div>

        <div class="flex flex-wrap gap-1.5 mt-auto pt-3 border-t border-outline-variant/30">
            @foreach (['SK / Kontrak', 'Daftar Hadir', 'Rekap Honor'] as $file)
                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-surface-container text-on-surface-variant border border-outline-variant/50">{{ $file }}</span>
            @endforeach
        </div>

        <span class="absolute bottom-5 right-5 material-symbols-outlined text-on-surface-variant/30 text-[22px] group-hover:text-primary/50 transition-colors">arrow_forward</span>
    </a>

    {{-- 3. Pertanggungan Kunjungan / Perjalanan Dinas --}}
    <a href="{{ route('user.documents.create.kuitansi', array_merge($agenda ? ['agenda_id' => $agenda->id] : [], ['type' => 'perjalanan_dinas'])) }}"
       class="group relative flex flex-col gap-4 p-6 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm
              hover:border-primary/50 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">

        <span class="absolute top-4 right-4 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 border border-emerald-200">
            Tersedia
        </span>

        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0 group-hover:bg-amber-200/60 transition-colors">
            <span class="material-symbols-outlined text-amber-600 text-[26px]">directions_car</span>
        </div>

        <div class="flex-1">
            <h2 class="text-base font-semibold text-on-surface group-hover:text-primary transition-colors">
                Pertanggungan Kunjungan / Perjalanan Dinas
            </h2>
            <p class="text-sm text-on-surface-variant mt-1 leading-relaxed">
                Untuk pertanggungan biaya <strong>Transportasi</strong>, <strong>Akomodasi</strong>, dan pengeluaran selama perjalanan dinas.
            </p>
        </div>

        <div class="flex flex-wrap gap-1.5 mt-auto pt-3 border-t border-outline-variant/30">
            @foreach (['Surat Tugas', 'Tiket / BBM', 'Bukti Penginapan', 'Laporan Perjalanan'] as $file)
                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-surface-container text-on-surface-variant border border-outline-variant/50">{{ $file }}</span>
            @endforeach
        </div>

        <span class="absolute bottom-5 right-5 material-symbols-outlined text-on-surface-variant/30 text-[22px] group-hover:text-primary/50 transition-colors">arrow_forward</span>
    </a>

    {{-- 4. Pertanggungan Narasumber / Pembicara --}}
    <a href="{{ route('user.documents.create.narasumber', $agenda ? ['agenda_id' => $agenda->id] : []) }}"
       class="group relative flex flex-col gap-4 p-6 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm
              hover:border-primary/50 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">

        <span class="absolute top-4 right-4 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 border border-emerald-200">
            Tersedia
        </span>

        <div class="w-12 h-12 rounded-xl bg-tertiary/10 flex items-center justify-center flex-shrink-0 group-hover:bg-tertiary/15 transition-colors">
            <span class="material-symbols-outlined text-tertiary text-[26px]">mic</span>
        </div>

        <div class="flex-1">
            <h2 class="text-base font-semibold text-on-surface group-hover:text-primary transition-colors">
                Pertanggungan Narasumber / Pembicara
            </h2>
            <p class="text-sm text-on-surface-variant mt-1 leading-relaxed">
                Untuk pembayaran <strong>Narasumber</strong> atau <strong>Pembicara</strong> eksternal yang diundang dalam kegiatan.
            </p>
        </div>

        <div class="flex flex-wrap gap-1.5 mt-auto pt-3 border-t border-outline-variant/30">
            @foreach (['Surat Undangan', 'Kuitansi Honor', 'CV Narasumber'] as $file)
                <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-surface-container text-on-surface-variant border border-outline-variant/50">{{ $file }}</span>
            @endforeach
        </div>

        <span class="absolute bottom-5 right-5 material-symbols-outlined text-on-surface-variant/30 text-[22px] group-hover:text-primary/50 transition-colors">arrow_forward</span>
    </a>

</div>

{{-- Kembali --}}
<div class="mt-6">
    @if ($agenda)
        <a href="{{ route('user.agenda.show', $agenda) }}"
           class="inline-flex items-center gap-1.5 text-sm text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Kembali ke Detail Agenda
        </a>
    @else
        <a href="{{ route('user.documents.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Kembali ke Daftar Dokumen
        </a>
    @endif
</div>

</x-user-layout>
