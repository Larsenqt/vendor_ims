<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Invitation - INKA MULTI SOLUSI</title>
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
            border-radius: 12px;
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
            font-weight: 700;
        }
        .content {
            padding: 30px;
        }
        .badge {
            display: inline-block;
            background: #fee2e2;
            color: #dc2626;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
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
            <h1>INKA MULTI SOLUSI</h1>
        </div>
        <div class="content">
            <div class="badge">
                NEW INVITATION
            </div>
            <h2>Hello {{ $invitation->vendor->nama_perusahaan }},</h2>
            <p>You have received a new invitation from our team:</p>
            
            <div style="background: #f9fafb; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #dc2626;">{{ $invitation->title }}</h3>
                <p style="white-space: pre-line;">{{ $invitation->message }}</p>
            </div>
            
            @if($invitation->document_name)
                <p>A document has been attached: <strong>{{ $invitation->document_name }}</strong></p>
            @endif
            
            <p>Please log in to your vendor dashboard to review and respond to this invitation.</p>
            
            <a href="{{ route('vendor.invitations.index') }}" class="button">
                View Invitation
            </a>
        </div>
        <div class="footer">
            <p>© {{ date('Y') }} INKA MULTI SOLUSI. All rights reserved.</p>
            <p>This is an automated message, please do not reply.</p>
        </div>
    </div>
</body>
</html>