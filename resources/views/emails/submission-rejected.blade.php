@extends('emails.layout')

@section('content')
    <div style="text-align: center; margin-bottom: 20px;">
        <span class="badge badge-red">Ditolak</span>
        <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 12px 0 6px;">
            Pengajuan Dokumen Ditolak
        </h2>
        <p style="font-size: 14px; color: #64748b; margin: 0;">
            Halo <strong>{{ $submission->user->name }}</strong>, pengajuan dokumen keuangan Anda tidak dapat diproses lebih lanjut oleh tim Keuangan SDM Fakultas.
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
            <span class="card-label">Tanggal Pengajuan</span>
            <span class="card-value">{{ $submission->created_at->format('d M Y') }}</span>
        </div>
        <div class="card-row">
            <span class="card-label">Nominal</span>
            <span class="card-value">Rp {{ number_format($submission->nominal, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Alasan Penolakan --}}
    <div style="margin-top: 20px;">
        <p style="font-size: 13px; font-weight: 600; color: #475569; margin: 0 0 6px;">
            ❌ Alasan Penolakan:
        </p>
        <div class="reason-box danger">
            {{ $submission->rejection_reason }}
        </div>
    </div>

    <p style="font-size: 13px; color: #475569; line-height: 1.5; margin-top: 18px;">
        Jika Anda memerlukan penjelasan lebih lanjut, silakan berkoordinasi langsung dengan staf bagian Keuangan & SDM Fakultas.
    </p>

    {{-- Button Action --}}
    <div class="btn-wrapper">
        <a href="{{ route('user.documents.show', $submission) }}" class="btn" style="background-color: #475569;">
            Buka Detail Pengajuan
        </a>
    </div>
@endsection
