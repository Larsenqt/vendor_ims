<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration Expired</title>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #dc2626, #000000);
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: white;
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-box {
            background: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .button {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 20px;
        }
        .button:hover {
            background: #b91c1c;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Vendor Registration Expired</h1>
        </div>
        <div class="content">
            <p>Yth. <strong>{{ $vendor->nama_perusahaan }}</strong>,</p>
            
            <div class="info-box">
                <p style="margin: 0; font-size: 16px;">
                    <strong>Registrasi vendor Anda telah <span style="color: #dc2626;">KADALUARSA</span> pada tanggal {{ $vendor->expired_at->format('d F Y') }}.</strong>
                </p>
            </div>
            
            <p>Untuk tetap dapat menggunakan layanan kami, Anda perlu melakukan perpanjangan registrasi:</p>
            
            <ol style="margin-bottom: 30px;">
                <li style="margin-bottom: 10px;">Login ke dashboard vendor Anda</li>
                <li style="margin-bottom: 10px;">Status Anda saat ini adalah <strong>PENDING</strong> (menunggu verifikasi ulang)</li>
                <li style="margin-bottom: 10px;">Upload dokumen terbaru yang diperlukan</li>
                <li style="margin-bottom: 10px;">Tunggu konfirmasi dari tim kami</li>
            </ol>
            
            <p style="text-align: center;">
                <a href="{{ route('vendor.dashboard') }}" class="button">
                    KUNJUNGI DASHBOARD
                </a>
            </p>
            
            <p style="margin-top: 30px; font-size: 14px; color: #4b5563;">
                <strong>Catatan:</strong> Dokumen Anda tetap tersimpan di sistem kami dan akan diaktifkan kembali setelah verifikasi ulang selesai.
            </p>
        </div>
        <div class="footer">
            <p>© {{ date('Y') }} INKA MULTI SOLUSI. All rights reserved.</p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas.</p>
        </div>
    </div>
</body>
</html>