<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pertanggungan Beban - {{ $submission->no_ktn ?? $submission->document_type }}</title>
    <style>
        @page {
            size: A4;
            margin: 18mm 20mm 20mm 20mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1a1a1a;
            font-size: 11px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* ===== HEADER ===== */
        .page-header {
            width: 100%;
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .header-logo-area {
            display: inline-block;
            vertical-align: middle;
            width: 38%;
        }
        .header-logo-area img {
            height: 52px;
            width: auto;
        }
        .header-address-area {
            display: inline-block;
            vertical-align: middle;
            width: 61%;
            text-align: right;
            font-size: 8.5px;
            color: #444;
            line-height: 1.6;
        }

        /* ===== TITLE ===== */
        .form-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 10px 0 14px 0;
            text-transform: uppercase;
            text-decoration: underline;
        }

        /* ===== INFO TABLE (Data Pengajuan) ===== */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 11px;
        }
        .info-table td {
            padding: 3.5px 4px;
            vertical-align: top;
        }
        .info-table .lbl {
            width: 30%;
            color: #333;
        }
        .info-table .sep {
            width: 3%;
            color: #555;
        }
        .info-table .val {
            width: 67%;
            color: #111;
        }
        .info-table .val strong {
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
            border: 1px solid;
        }
        .badge-processing { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .badge-completed  { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .badge-revision   { background: #fffbeb; color: #92400e; border-color: #fde68a; }
        .badge-rejected   { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

        /* ===== PAYMENT TABLE ===== */
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #111;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 0.3px;
        }
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            margin-bottom: 10px;
        }
        .payment-table th {
            background-color: #f3f4f6;
            color: #374151;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            padding: 7px 8px;
            border: 1px solid #c4c4c4;
        }
        .payment-table td {
            padding: 7px 8px;
            border: 1px solid #c4c4c4;
            vertical-align: middle;
        }
        .payment-table td.center {
            text-align: center;
        }
        .payment-table td.right {
            text-align: right;
        }
        .payment-table .total-row td {
            background-color: #f9fafb;
            font-weight: bold;
        }
        .empty-val {
            color: #9ca3af;
            font-style: italic;
        }

        /* ===== SYSTEM INFO (top-right) ===== */
        .doc-id-block {
            font-size: 9px;
            color: #777;
            text-align: right;
            margin-bottom: 4px;
        }

        /* ===== SIGNATURE BLOCK ===== */
        .signature-section {
            margin-top: 24px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .signature-table td {
            width: 25%;
            border: none;
            padding: 8px 12px;
            vertical-align: top;
            text-align: center;
        }
        .signature-label {
            font-size: 10px;
            color: #333;
            font-weight: normal;
            text-align: center;
            min-height: 28px; /* Pastikan tinggi label sama untuk 2 baris teks */
        }
        .signature-area {
            height: 70px;
            text-align: center;
            margin: 10px 0;
        }
        .signature-area img {
            max-height: 70px;
            max-width: 110px;
        }
        .signature-jabatan {
            font-size: 10px;
            font-weight: bold;
            color: #111;
            text-align: center;
            padding: 0 10px;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 28px;
            border-top: 1px dashed #ccc;
            padding-top: 8px;
            font-size: 8.5px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>

    {{-- Doc ID + Timestamp (top right) --}}
    <div class="doc-id-block">
        ID: #{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }} &nbsp;|&nbsp; Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    {{-- ===== PAGE HEADER: Teks + Alamat ===== --}}
    <div class="page-header">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 42%; vertical-align: middle;">
                    <div style="font-size: 20px; font-weight: bold; color: #1a1a1a; letter-spacing: 0.5px; line-height: 1.2;">Telkom University</div>
                    <div style="font-size: 9px; color: #555; margin-top: 2px; letter-spacing: 0.2px;">Fakultas Ilmu Terapan &bull; School of Applied Science</div>
                </td>
                <td style="width: 60%; text-align: right; vertical-align: middle; font-size: 8.5px; color: #444; line-height: 1.7;">
                    Jl. Telekomunikasi Terusan Buah Batu, Bandung 40257 Indonesia<br>
                    Telp: 62-22-756 4108; Fax: 62-22 7565 930
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== FORM TITLE ===== --}}
    <div class="form-title">Formulir Pertanggungan Beban</div>

    {{-- ===== DATA PENGAJUAN ===== --}}
    @php
        $paymentLabel    = match($submission->payment_method ?? 'reimbursement') {
            'direct_payment' => 'Direct Payment',
            default          => 'Reimbursement',
        };
        $isDirectPayment   = ($submission->payment_method ?? 'reimbursement') === 'direct_payment';
        $hasFormulir       = ! empty($submission->formulir_filled_at);

        // Gunakan data formulir Admin jika sudah diisi, fallback ke data pengaju
        $pdfAccountName   = $submission->formulir_account_name   ?? ($isDirectPayment ? null : ($submission->user->name ?? null));
        $pdfAccountNumber = $submission->formulir_account_number ?? ($isDirectPayment ? null : $submission->account_number);
        $pdfBankName      = $submission->formulir_bank_name      ?? ($isDirectPayment ? null : $submission->bank_name);
    @endphp

    <table class="info-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="lbl">Nama Dokumen</td>
            <td class="sep">:</td>
            <td class="val"><strong>{{ $submission->document_type }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Pengaju</td>
            <td class="sep">:</td>
            <td class="val">{{ $submission->user->name ?? '-' }} ({{ $submission->user->email ?? '-' }})</td>
        </tr>
        <tr>
            <td class="lbl">No KTN / Kuitansi</td>
            <td class="sep">:</td>
            <td class="val" style="font-family: monospace;">{{ $submission->no_ktn ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Tanggal Pertanggunan</td>
            <td class="sep">:</td>
            <td class="val">{{ $submission->tanggal_ktn ? $submission->tanggal_ktn->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Nominal Pertanggungan</td>
            <td class="sep">:</td>
            <td class="val"><strong>Rp {{ number_format($submission->nominal ?? 0, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Sistem Pembayaran</td>
            <td class="sep">:</td>
            <td class="val">
                <strong>{{ $paymentLabel }}</strong>
            </td>
        </tr>
        <tr>
            <td class="lbl">Waktu Submit Pengajuan</td>
            <td class="sep">:</td>
            <td class="val">{{ $submission->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="lbl">Status Dokumen</td>
            <td class="sep">:</td>
            <td class="val">
                @if ($submission->status === 'completed')
                    <span class="badge badge-completed">Selesai</span>
                @elseif ($submission->status === 'revision')
                    <span class="badge badge-revision">Perlu Revisi</span>
                @elseif ($submission->status === 'rejected')
                    <span class="badge badge-rejected">Ditolak</span>
                @else
                    <span class="badge badge-processing">Sedang Diproses</span>
                @endif
            </td>
        </tr>
    </table>

    {{-- ===== TABEL PEMBAYARAN ===== --}}
    <div class="section-title">Data Pembayaran</div>
    <table class="payment-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 33%;">Nama Rekening</th>
                <th style="width: 27%;">No Rekening</th>
                <th style="width: 20%;">Bank</th>
                <th style="width: 20%;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                @if ($pdfAccountName)
                    <td>{{ $pdfAccountName }}</td>
                    <td class="center" style="font-family: monospace;">{{ $pdfAccountNumber ?? '-' }}</td>
                    <td class="center">{{ strtoupper($pdfBankName ?? '-') }}</td>
                @else
                    <td class="center empty-val">-</td>
                    <td class="center empty-val">-</td>
                    <td class="center empty-val">-</td>
                @endif
                <td class="right">Rp {{ number_format($submission->nominal ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- ===== BLOK TANDA TANGAN (hanya jika formulir sudah diisi Admin) ===== --}}
    @if ($hasFormulir)
    @php
        // Load tanda tangan Otorisator yang sudah completed
        $signatures       = $submission->submissionSignatures ?? collect();
        $kaurSigRecord    = $signatures->firstWhere('position', 'kaur');
        $wadek2SigRecord  = $signatures->firstWhere('position', 'wadek2');

        // Helper: encode gambar TTD ke base64 agar DomPDF bisa render inline
        // Catatan: DomPDF butuh ekstensi GD untuk merender PNG. Jika tidak ada, hindari crash dengan tidak merender.
        $encodeSignatureImage = function (?string $path): ?string {
            if (! $path || ! extension_loaded('gd')) {
                return null;
            }
            $fullPath = \Illuminate\Support\Facades\Storage::disk('private')->path($path);
            if (! file_exists($fullPath)) {
                return null;
            }
            $mime    = mime_content_type($fullPath) ?: 'image/png';
            $encoded = base64_encode(file_get_contents($fullPath));

            return "data:{$mime};base64,{$encoded}";
        };

        $kaurImgSrc   = ($kaurSigRecord && $kaurSigRecord->status === 'completed')
            ? $encodeSignatureImage($kaurSigRecord->signature_image_path)
            : null;
        $wadek2ImgSrc = ($wadek2SigRecord && $wadek2SigRecord->status === 'completed')
            ? $encodeSignatureImage($wadek2SigRecord->signature_image_path)
            : null;
    @endphp
    <div class="signature-section">
        <table class="signature-table" cellpadding="0" cellspacing="0">
            <tr>
                <td>
                    <div class="signature-label">Disetujui Oleh :</div>
                    <div class="signature-area">
                        @if ($kaurImgSrc)
                            <img src="{{ $kaurImgSrc }}" alt="TTD KaUr">
                        @endif
                    </div>
                    <div class="signature-jabatan">{{ $submission->formulir_approved_by }}</div>
                </td>
                <td>
                    <div class="signature-label">Mengetahui / Menyetujui :</div>
                    <div class="signature-area">
                        @if ($wadek2ImgSrc)
                            <img src="{{ $wadek2ImgSrc }}" alt="TTD Wadek2">
                        @endif
                    </div>
                    <div class="signature-jabatan">{{ $submission->formulir_known_by }}</div>
                </td>
                <td>
                    <div class="signature-label">Verifikasi</div>
                    <div class="signature-area"></div>
                    <div class="signature-jabatan">{{ $submission->formulir_verified_by }}</div>
                </td>
                <td>
                    <div class="signature-label">Fiat Bayar</div>
                    <div class="signature-area"></div>
                    <div class="signature-jabatan">{{ $submission->formulir_paid_by }}</div>
                </td>
            </tr>
        </table>
    </div>
    @endif

    <div class="footer">
        Dokumen ini dibuat otomatis oleh Sistem FinDoc pada {{ now()->translatedFormat('d F Y H:i:s') }} WIB.<br>
        Lampiran berkas pengajuan (Formulir, Kuitansi, Invoice, dan berkas pendukung) terlampir pada halaman berikutnya.
    </div>

</body>
</html>
