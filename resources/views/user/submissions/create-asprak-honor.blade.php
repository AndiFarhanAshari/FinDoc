{{-- resources/views/user/submissions/create-asprak-honor.blade.php --}}
{{-- Sementara menggunakan form yang sama dengan kuitansi --}}
@php $jenisPertanggungan = $jenisPertanggungan ?? 'Honor Dosen LB'; @endphp

<x-user-layout>

{{-- Header Section --}}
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

{{-- ======================== --}}
{{-- Form (sama dengan kuitansi - sementara) --}}
{{-- Saat form khusus Honor Dosen LB sudah dibuat, ganti bagian ini --}}
{{-- ======================== --}}

@include('user.submissions._include-kuitansi-form')

</x-user-layout>
