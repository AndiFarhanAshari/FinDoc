@extends('emails.layout')

@section('content')
    <div style="text-align: center; margin-bottom: 20px;">
        <span class="badge badge-amber">Perlu Revisi</span>
        <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 12px 0 6px;">
            Permintaan Perbaikan Dokumen
        </h2>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Halo <strong>{{ $submission->user->name }}</strong>, pengajuan dokumen keuangan Anda memerlukan perbaikan dari tim verifikator.
        </p>
    </div>

    {{-- Detail Pengajuan --}}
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
            <span class="card-label">Tanggal KTN</span>
            <span class="card-value">{{ $submission->tanggal_ktn ? $submission->tanggal_ktn->format('d M Y') : '-' }}</span>
        </div>
        <div class="card-row">
            <span class="card-label">Nominal</span>
            <span class="card-value">Rp {{ number_format($submission->nominal, 0, ',', '.') }}</span>
        </div>
        <div class="card-row">
            <span class="card-label">Periode</span>
            <span class="card-value">{{ $submission->period ?? '-' }}</span>
        </div>
    </div>

    {{-- Alasan Revisi --}}
    <div style="margin-top: 20px;">
        <p style="font-size: 13px; font-weight: 600; color: #475569; margin: 0 0 6px;">
            📝 Catatan / Alasan Revisi dari Verifikator:
        </p>
        <div class="reason-box">
            {{ $submission->revision_reason }}
        </div>
    </div>

    <p style="font-size: 13px; color: #475569; line-height: 1.5; margin-top: 18px;">
        Silakan periksa dan perbarui berkas lampiran yang diminta melalui tautan di bawah ini agar proses verifikasi dapat segera dilanjutkan.
    </p>

    {{-- Button Action --}}
    <div class="btn-wrapper">
        <a href="{{ route('user.documents.show', $submission) }}" class="btn">
            Lihat & Perbaiki Dokumen
        </a>
    </div>
@endsection
