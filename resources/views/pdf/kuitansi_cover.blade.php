<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pertanggungan Kuitansi - {{ $submission->document_type }}</title>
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

        /* ===== INFO TABLE ===== */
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

        /* ===== SECTION TITLE ===== */
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #111;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 0.3px;
        }

        /* ===== DETAIL ANGGARAN TABLE ===== */
        .anggaran-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 16px;
        }
        .anggaran-table th {
            background-color: #f3f4f6;
            color: #374151;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            padding: 6px 7px;
            border: 1px solid #c4c4c4;
        }
        .anggaran-table td {
            padding: 6px 7px;
            border: 1px solid #c4c4c4;
            vertical-align: middle;
        }
        .anggaran-table td.center {
            text-align: center;
        }
        .anggaran-table td.right {
            text-align: right;
        }
        .anggaran-table .total-row td {
            background-color: #f9fafb;
            font-weight: bold;
        }
        .anggaran-table .no-col {
            width: 30px;
            text-align: center;
        }
        .empty-val {
            color: #9ca3af;
            font-style: italic;
        }

        /* ===== YANG MEMBUAT (signature block bawah kanan) ===== */
        .yang-membuat {
            margin-top: 20px;
            text-align: right;
        }
        .yang-membuat .signature-wrapper {
            display: inline-block;
            min-width: 160px;
            text-align: center;
        }
        .yang-membuat .label {
            font-size: 10px;
            color: #444;
        }
        .yang-membuat .signature-area {
            height: 50px;
            margin: 6px 0 4px 0;
            text-align: center;
        }
        .yang-membuat .signature-area img {
            max-height: 48px;
            max-width: 150px;
            object-fit: contain;
        }
        .yang-membuat .name-box {
            font-size: 10px;
            font-weight: bold;
            color: #111;
            border-top: 1px solid #333;
            display: block;
            min-width: 160px;
            text-align: center;
            padding-top: 4px;
        }

        /* ===== SYSTEM INFO ===== */
        .doc-id-block {
            font-size: 9px;
            color: #777;
            text-align: right;
            margin-bottom: 4px;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 24px;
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
    <div class="form-title">Formulir Pertanggungan Kuitansi</div>

    {{-- ===== DATA PENGAJUAN ===== --}}
    <table class="info-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="lbl">Tanggal Pertanggunan</td>
            <td class="sep">:</td>
            <td class="val">{{ $submission->tanggal_ktn ? $submission->tanggal_ktn->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Nama Kegiatan</td>
            <td class="sep">:</td>
            <td class="val">{{ $submission->document_type }}</td>
        </tr>
        <tr>
            <td class="lbl">Kategori</td>
            <td class="sep">:</td>
            <td class="val">{{ \App\Models\Submission::CATEGORIES[$submission->category] ?? ucfirst($submission->category ?? '-') }}</td>
        </tr>
        <tr>
            <td class="lbl">Nominal</td>
            <td class="sep">:</td>
            <td class="val"><strong>Rp {{ number_format($submission->nominal ?? 0, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    @php
        $budgetDetails = $submission->budget_details ?? [];
        $isKonsumsi = ($submission->category === 'konsumsi');
        $grandTotal = collect($budgetDetails)->reduce(function ($carry, $row) {
            $harga  = (float) ($row['harga']  ?? 0);
            $jumlah = (int)   ($row['jumlah'] ?? 1);
            return $carry + ($harga * $jumlah);
        }, 0);
    @endphp

    {{-- ===== DETAIL ANGGARAN ===== --}}
    <div class="section-title">Detail Anggaran</div>
    <table class="anggaran-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th class="no-col">No</th>
                <th style="text-align: left;">Deskripsi</th>
                @if ($isKonsumsi)
                    <th style="width: 110px;">No KTN</th>
                @endif
                <th style="width: 115px;">Harga (Rp)</th>
                <th style="width: 60px;">Jumlah</th>
                <th style="width: 130px;">Subtotal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($budgetDetails as $idx => $row)
                @php
                    $harga   = (float) ($row['harga']  ?? 0);
                    $jumlah  = (int)   ($row['jumlah'] ?? 1);
                    $subtotal = $harga * $jumlah;
                @endphp
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $row['deskripsi'] ?? '-' }}</td>
                    @if ($isKonsumsi)
                        <td class="center">{{ $row['no_ktn'] ?? '-' }}</td>
                    @endif
                    <td class="right">{{ number_format($harga, 0, ',', '.') }}</td>
                    <td class="center">{{ $jumlah }}</td>
                    <td class="right">{{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isKonsumsi ? 6 : 5 }}" class="center empty-val">Tidak ada detail anggaran.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="{{ $isKonsumsi ? 5 : 4 }}" class="right" style="font-weight: bold; font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.3px;">
                    Total Anggaran
                </td>
                <td class="right" style="font-size: 11px; font-weight: bold;">
                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- ===== YANG MEMBUAT (bottom right) ===== --}}
    @php
        $applicantSigSrc = null;
        $sigPath = $submission->applicant_signature_path ?? null;
        if ($sigPath && extension_loaded('gd') && \Illuminate\Support\Facades\Storage::disk('private')->exists($sigPath)) {
            $fullSigPath = \Illuminate\Support\Facades\Storage::disk('private')->path($sigPath);
            $mime = @mime_content_type($fullSigPath) ?: 'image/png';
            $encoded = base64_encode(\Illuminate\Support\Facades\Storage::disk('private')->get($sigPath));
            $applicantSigSrc = "data:{$mime};base64,{$encoded}";
        }
    @endphp
    <div class="yang-membuat">
        <div class="signature-wrapper">
            <div class="label">Yang Membuat,</div>
            <div class="signature-area">
                @if ($applicantSigSrc)
                    <img src="{{ $applicantSigSrc }}" alt="TTD Pengaju">
                @endif
            </div>
            <div class="name-box">{{ $submission->user->name ?? '-' }}</div>
        </div>
    </div>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh Sistem FinDoc pada {{ now()->translatedFormat('d F Y H:i:s') }} WIB.
    </div>

</body>
</html>
