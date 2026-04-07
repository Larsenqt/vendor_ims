<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration Rejected - INKA MULTI SOLUSI</title>
    <style>
        body { margin: 0; padding: 24px; background: #f4f4f5; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .email-container { max-width: 600px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15); border: 1px solid #e5e7eb; }
        .header { background: linear-gradient(135deg, #dc2626 0%, #991b1b 50%, #000000 100%); padding: 32px 28px; }
        .content { padding: 36px 32px; }
        .footer { background: linear-gradient(145deg, #111827, #000000); color: white; padding: 28px 24px; text-align: center; border-top: 3px solid #dc2626; }
        .button { display: inline-block; background: linear-gradient(145deg, #dc2626, #b91c1c); color: white; padding: 14px 32px; text-decoration: none; border-radius: 50px; font-weight: 700; }
        .status-badge { background: #dc2626; color: white; padding: 8px 20px; border-radius: 100px; font-size: 13px; font-weight: 700; display: inline-block; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td width="70">
                        <img src="{{ asset('images/iconims.png') }}" alt="Logo" width="56" style="display: block; background: white; border-radius: 12px; padding: 8px;">
                    </td>
                    <td style="padding-left: 16px;">
                        <span style="font-size: 24px; font-weight: 800; color: white;">INKA <span style="color: #fbbf24;">MULTI SOLUSI</span></span>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="content">
            <div style="margin-bottom: 24px;">
                <span class="status-badge">✕ REGISTRATION REJECTED</span>
            </div>
            
            <h1 style="font-size: 28px; font-weight: 800; margin: 0 0 8px;">Registration Status</h1>
            <p style="color: #dc2626; font-size: 18px; font-weight: 700; margin-bottom: 24px;">Your vendor registration has been rejected</p>
            
            <p>Dear <strong>{{ $vendor->nama_perusahaan }}</strong>,</p>
            <p>We have reviewed your vendor registration. Unfortunately, we cannot approve your registration at this time.</p>
            
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; padding: 20px; margin: 24px 0;">
                <h3 style="margin: 0 0 12px; color: #dc2626;">📋 Reason for Rejection:</h3>
                <p style="margin: 0; color: #374151;">{{ $vendor->rejection_reason }}</p>
            </div>
            
            <div style="background: #f0f9ff; border-radius: 12px; padding: 16px; margin: 24px 0;">
                <p style="margin: 0; color: #075985;">💡 <strong>What you can do:</strong> Please update your information based on the feedback above and resubmit your registration for verification.</p>
            </div>
            
            <div style="text-align: center; margin: 32px 0;">
                <a href="{{ route('vendor.profile.edit') }}" class="button">Edit Profile & Resubmit</a>
            </div>
            
            <p style="margin-top: 24px;">Best regards,<br><strong>Partnership Team</strong><br>INKA MULTI SOLUSI</p>
        </div>
        
        <div class="footer">
            <p style="margin: 0; font-size: 11px;">© {{ date('Y') }} INKA MULTI SOLUSI. All rights reserved.</p>
        </div>
    </div>
</body>
</html>