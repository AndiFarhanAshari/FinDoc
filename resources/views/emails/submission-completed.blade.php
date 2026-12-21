@extends('emails.layout')

@section('content')
    <div style="text-align: center; margin-bottom: 20px;">
        <span class="badge badge-green">Selesai</span>
        <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 12px 0 6px;">
            Pengajuan Dokumen Telah Selesai
        </h2>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Kabar baik! Pengajuan dokumen keuangan <strong>{{ $submission->user->name }}</strong> telah selesai diverifikasi dan disahkan oleh seluruh tahapan Keuangan Fakultas.
        </p>
    </div>

    {{-- Detail Pengajuan Selesai --}}
    <div class="card">
        <div class="card-row">
            <span class="card-label">Nomor KTN</span>
            <span class="card-value">{{ $submission->no_ktn ?? '-' }}</span>
        </div>
        <div class="card-row">
            <span class="card-label">Jenis Dokumen</span>
            <span class="card-value">{{ $submission->document_type }}</span>
        </div>
        <div class="card-row">
            <span class="card-label">Nominal Disetujui</span>
            <span class="card-value" style="color: #059669;">Rp {{ number_format($submission->nominal, 0, ',', '.') }}</span>
        </div>
        <div class="card-row">
            <span class="card-label">Tanggal Selesai</span>
            <span class="card-value">{{ $submission->completed_at ? $submission->completed_at->format('d M Y, H:i') : now()->format('d M Y') }}</span>
        </div>
        @if ($submission->total_processing_hours)
            <div class="card-row">
                <span class="card-label">Waktu Pemrosesan</span>
                <span class="card-value">{{ $submission->total_processing_hours }} jam</span>
            </div>
        @endif
    </div>

    <p style="font-size: 13px; color: #475569; line-height: 1.5; margin-top: 18px;">
        Seluruh proses tahapan verifikasi telah lengkap. Anda dapat melihat detail riwayat atau mengunduh berkas hasil pengesahan akhir melalui tautan di bawah ini.
    </p>

    {{-- Button Action --}}
    <div class="btn-wrapper">
        <a href="{{ route('user.documents.show', $submission) }}" class="btn" style="background-color: #059669;">
            Lihat Dokumen Selesai
        </a>
    </div>
@endsection
