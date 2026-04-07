<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration Will Expire</title>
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
            background: linear-gradient(135deg, #f59e0b, #000000);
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
        .warning-box {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .button {
            display: inline-block;
            background: #f59e0b;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 20px;
        }
        .button:hover {
            background: #d97706;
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
            <h1>Registrasi Akan Kadaluarsa</h1>
        </div>
        <div class="content">
            <p>Yth. <strong>{{ $vendor->nama_perusahaan }}</strong>,</p>
            
            <div class="warning-box">
                <p style="margin: 0; font-size: 16px;">
                    <strong>⚠️ Peringatan:</strong> Registrasi vendor Anda akan kadaluarsa dalam 
                    <span style="color: #f59e0b; font-size: 20px;">{{ $daysLeft }} HARI</span> 
                    lagi pada tanggal <strong>{{ $vendor->expired_at->format('d F Y') }}</strong>.
                </p>
            </div>
            
            <p>Agar tidak kehilangan akses, segera lakukan perpanjangan registrasi:</p>
            
            <ul style="margin-bottom: 30px;">
                <li>Siapkan dokumen perusahaan terbaru</li>
                <li>Login ke dashboard dan ajukan perpanjangan</li>
                <li>Hubungi tim support jika ada pertanyaan</li>
            </ul>
            
            <p style="text-align: center;">
                <a href="{{ route('vendor.dashboard') }}" class="button">
                    PERPANJANG SEKARANG
                </a>
            </p>
        </div>
        <div class="footer">
            <p>© {{ date('Y') }} INKA MULTI SOLUSI. All rights reserved.</p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas.</p>
        </div>
    </div>
</body>
</html>