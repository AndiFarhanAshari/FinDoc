<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? config('app.name', 'FinDoc') }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f5f7;
            margin: 0;
            padding: 0;
            color: #1e293b;
            -webkit-text-size-adjust: none;
        }
        .wrapper {
            width: 100%;
            background-color: #f4f5f7;
            padding: 36px 0;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 28px 32px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #bfdbfe;
        }
        .content {
            padding: 32px;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-amber {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-red {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-green {
            background-color: #d1fae5;
            color: #065f46;
        }
        .card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
            margin: 20px 0;
        }
        .card-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 13px;
            border-bottom: 1px dashed #e2e8f0;
        }
        .card-row:last-child {
            border-bottom: none;
        }
        .card-label {
            color: #64748b;
            font-weight: 500;
        }
        .card-value {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
        }
        .reason-box {
            background-color: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 14px 16px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 13px;
            color: #78350f;
            line-height: 1.5;
        }
        .reason-box.danger {
            background-color: #fef2f2;
            border-left-color: #ef4444;
            color: #7f1d1d;
        }
        .btn-wrapper {
            text-align: center;
            margin: 28px 0 12px;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }
        .btn:hover {
            background-color: #1d4ed8;
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 32px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            {{-- Header --}}
            <div class="header">
                <h1>FinDoc</h1>
                <p>Sistem Pemantauan Dokumen Keuangan & SDM Fakultas</p>
            </div>

            {{-- Main Content --}}
            <div class="content">
                @yield('content')
            </div>

            {{-- Footer --}}
            <div class="footer">
                <p style="margin: 0;">
                    Email ini dikirimkan secara otomatis oleh sistem <strong>FinDoc</strong>.<br>
                    Harap tidak membalas email ini secara langsung.
                </p>
                <p style="margin: 8px 0 0; font-size: 11px; color: #94a3b8;">
                    &copy; {{ date('Y') }} Keuangan SDM Fakultas. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
